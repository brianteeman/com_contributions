<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Task.Contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Plugin\Task\Contributions\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Component\Contributions\Administrator\Service\GitHubSynchronizer;
use Joomla\Component\Scheduler\Administrator\Event\ExecuteTaskEvent;
use Joomla\Component\Scheduler\Administrator\Task\Status as TaskStatus;
use Joomla\Component\Scheduler\Administrator\Traits\TaskPluginTrait;
use Joomla\Event\SubscriberInterface;

final class Contributions extends CMSPlugin implements SubscriberInterface
{
    use TaskPluginTrait;

    protected const TASKS_MAP = [
        'plg_task_contributions_task_sync' => [
            'langConstPrefix' => 'PLG_TASK_CONTRIBUTIONS_TASK_SYNC',
            'form'            => 'sync',
            'method'          => 'syncPullRequests',
        ],
    ];

    protected $autoloadLanguage = true;

    public static function getSubscribedEvents(): array
    {
        return [
            'onTaskOptionsList'    => 'advertiseRoutines',
            'onExecuteTask'        => 'standardRoutineHandler',
            'onContentPrepareForm' => 'enhanceTaskItemForm',
        ];
    }

    protected function syncPullRequests(ExecuteTaskEvent $event): int
    {
        try {
            $total = (new GitHubSynchronizer())->sync();
            $this->logTask(sprintf('Synchronised %d open Joomla pull requests.', $total));

            return TaskStatus::OK;
        } catch (\Throwable $exception) {
            $this->logTask('GitHub synchronisation failed: ' . $exception->getMessage(), 'error');

            return TaskStatus::KNOCKOUT;
        }
    }
}
