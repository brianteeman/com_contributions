<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Contributions\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;

class DashboardModel extends BaseDatabaseModel
{
    public function getStats(): object
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select('COUNT(*)')
            ->from($db->quoteName('#__contributions'));

        $db->setQuery($query);
        $total = (int) $db->loadResult();

        $query = $db->getQuery(true)
            ->select($db->quoteName('last_sync'))
            ->from($db->quoteName('#__contributions_sync'))
            ->where($db->quoteName('id') . ' = 1');

        $db->setQuery($query);
        $lastSync = $db->loadResult();

        return (object) [
            'total'     => $total,
            'last_sync' => $lastSync,
        ];
    }
}
