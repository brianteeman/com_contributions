<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Contributions\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\Http\HttpFactory;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use RuntimeException;

final class GitHubSynchronizer
{
    private const API_URL = 'https://api.github.com/search/issues';

    public function sync(): int
    {
        $params = ComponentHelper::getParams('com_contributions');

        // Component parameters are normally exposed at the root of the registry.
        // Also support the nested form used by some existing installations.
        $token = trim((string) $params->get('github_token', ''));

        if ($token === '') {
            $token = trim((string) $params->get('params.github_token', ''));
        }

        $username = trim((string) $params->get('github_username', ''));

        if ($username === '') {
            $username = trim((string) $params->get('params.github_username', 'brianteeman'));
        }

        $repository = trim((string) $params->get('github_repository', ''));

        if ($repository === '') {
            $repository = trim((string) $params->get('params.github_repository', 'joomla/joomla-cms'));
        }

        $repository = trim($repository, '/');

        if ($username === '' || !preg_match('#^[^/]+/[^/]+$#', $repository)) {
            throw new RuntimeException('A GitHub username and repository in owner/repository format must be configured.');
        }

        $repositoryPath = implode('/', array_map('rawurlencode', explode('/', $repository)));
        $queryString = 'repo:' . $repository . ' author:' . $username . ' is:pr is:open';
        $commitsApiUrl = 'https://api.github.com/repos/' . $repositoryPath . '/commits';

        $http = (new HttpFactory())->getHttp();
        $headers = [
            'Accept'               => 'application/vnd.github+json',
            'X-GitHub-Api-Version' => '2022-11-28',
            'User-Agent'           => 'Joomla-com_contributions',
        ];

        if ($token !== '') {
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        $items = [];
        $page = 1;

        // Only open pull requests are relevant to this component.
        do {
            $url = self::API_URL . '?' . http_build_query([
                'q'        => $queryString,
                'sort'     => 'updated',
                'order'    => 'desc',
                'per_page' => 100,
                'page'     => $page,
            ]);

            $response = $http->get($url, $headers, 30);

            if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
                throw new RuntimeException('GitHub returned HTTP ' . $response->getStatusCode() . ': ' . strip_tags((string) $response->getBody()));
            }

            $data = json_decode($response->getBody());

            if (!is_object($data) || !isset($data->items) || !is_array($data->items)) {
                throw new RuntimeException('GitHub returned an unexpected response.');
            }

            foreach ($data->items as $item) {
                if (empty($item->pull_request) || strtolower((string) ($item->user->login ?? '')) !== strtolower($username)) {
                    continue;
                }

                $items[(int) $item->number] = $item;
            }

            $page++;
        } while (count($data->items) === 100 && $page <= 10);

        // Count every commit authored by the configured GitHub user in the repository's default branch history.
        // Unlike commit search, this endpoint can be fully paginated and includes commits
        // that were merged as part of pull requests opened by other contributors.
        $mergedCommits = 0;
        $commitPage = 1;

        do {
            $commitsUrl = $commitsApiUrl . '?' . http_build_query([
                'author'   => $username,
                'per_page' => 100,
                'page'     => $commitPage,
            ]);

            // GitHub occasionally returns transient server errors while listing commits.
            // Retry those responses before failing the entire synchronisation.
            $attempt = 0;

            do {
                $commitsResponse = $http->get($commitsUrl, $headers, 30);
                $statusCode = $commitsResponse->getStatusCode();

                if ($statusCode < 500 || $statusCode >= 600 || $attempt >= 3) {
                    break;
                }

                $attempt++;
                sleep($attempt);
            } while (true);

            if ($statusCode < 200 || $statusCode >= 300) {
                throw new RuntimeException(
                    'GitHub could not load authored commits on page ' . $commitPage
                    . ' (HTTP ' . $statusCode . '): ' . strip_tags((string) $commitsResponse->getBody())
                );
            }

            $commitsData = json_decode($commitsResponse->getBody());

            if (!is_array($commitsData)) {
                throw new RuntimeException('GitHub returned an unexpected response for the authored commit count.');
            }

            $mergedCommits += count($commitsData);
            $commitPage++;
        } while (count($commitsData) === 100);

        $openCount = count($items);

        $db       = Factory::getContainer()->get(DatabaseInterface::class);
        $syncedAt = Factory::getDate()->toSql();

        foreach ($items as $number => $item) {
            $pullUrl = 'https://api.github.com/repos/' . $repositoryPath . '/pulls/' . $number;
            $pullResponse = $http->get($pullUrl, $headers, 30);

            if ($pullResponse->getStatusCode() < 200 || $pullResponse->getStatusCode() >= 300) {
                throw new RuntimeException(
                    'GitHub could not load pull request #' . $number
                    . ' (HTTP ' . $pullResponse->getStatusCode() . '): '
                    . strip_tags((string) $pullResponse->getBody())
                );
            }

            $pull = json_decode($pullResponse->getBody());

            if (!is_object($pull)) {
                throw new RuntimeException('GitHub returned invalid metadata for pull request #' . $number . '.');
            }

            $labels = array_map(
                static fn ($label) => [
                    'name'  => (string) ($label->name ?? ''),
                    'color' => (string) ($label->color ?? ''),
                ],
                $item->labels ?? []
            );

            $record = (object) [
                'number'      => $number,
                'title'       => (string) $item->title,
                'url'         => (string) ($item->html_url ?? $item->url),
                'draft'       => (int) ($pull->draft ?? false),
                'state'       => (string) ($item->state ?? 'open'),
                'labels'      => json_encode($labels, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'base_branch' => (string) ($pull->base->ref ?? ''),
                'milestone'   => (string) ($item->milestone->title ?? ''),
                'created_at'  => Factory::getDate($item->created_at)->toSql(),
                'updated_at'  => Factory::getDate($item->updated_at)->toSql(),
                'merged_at'   => !empty($pull->merged_at) ? Factory::getDate($pull->merged_at)->toSql() : null,
                'closed_at'   => !empty($item->closed_at) ? Factory::getDate($item->closed_at)->toSql() : null,
                'synced_at'   => $syncedAt,
            ];

            $query = $db->getQuery(true)
                ->select($db->quoteName('id'))
                ->from($db->quoteName('#__contributions'))
                ->where($db->quoteName('number') . ' = :number')
                ->bind(':number', $number, ParameterType::INTEGER);

            $db->setQuery($query);
            $id = $db->loadResult();

            if ($id) {
                $record->id = (int) $id;
                $db->updateObject('#__contributions', $record, 'id');
            } else {
                $db->insertObject('#__contributions', $record);
            }
        }

        $numbers = array_keys($items);

        if ($numbers) {
            $query = $db->getQuery(true)
                ->delete($db->quoteName('#__contributions'))
                ->whereNotIn($db->quoteName('number'), array_map('intval', $numbers));
        } else {
            $query = $db->getQuery(true)->delete($db->quoteName('#__contributions'));
        }

        $db->setQuery($query)->execute();

        $query = $db->getQuery(true)
            ->update($db->quoteName('#__contributions_sync'))
            ->set($db->quoteName('last_sync') . ' = :last_sync')
            ->set($db->quoteName('total') . ' = :total')
            ->set($db->quoteName('merged_commits') . ' = :merged_commits')
            ->set($db->quoteName('open_prs') . ' = :open_prs')
            ->where($db->quoteName('id') . ' = 1')
            ->bind(':last_sync', $syncedAt)
            ->bind(':total', $openCount, ParameterType::INTEGER)
            ->bind(':merged_commits', $mergedCommits, ParameterType::INTEGER)
            ->bind(':open_prs', $openCount, ParameterType::INTEGER);

        $db->setQuery($query)->execute();

        return $openCount;
    }
}
