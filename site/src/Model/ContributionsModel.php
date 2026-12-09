<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Contributions\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;

class ContributionsModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();

        return $db->getQuery(true)
            ->select([
                $db->quoteName('number'),
                $db->quoteName('title'),
                $db->quoteName('url'),
                $db->quoteName('labels'),
                $db->quoteName('base_branch'),
                $db->quoteName('created_at'),
                $db->quoteName('updated_at'),
            ])
            ->from($db->quoteName('#__contributions'))
            ->order($db->quoteName('updated_at') . ' DESC');
    }

    public function getStats(): object
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select([
                $db->quoteName('merged_commits'),
                $db->quoteName('open_prs'),
            ])
            ->from($db->quoteName('#__contributions_sync'))
            ->where($db->quoteName('id') . ' = 1');

        $db->setQuery($query);
        $stats = $db->loadObject();

        return $stats ?: (object) [
            'merged_commits' => 0,
            'open_prs'       => 0,
        ];
    }
}
