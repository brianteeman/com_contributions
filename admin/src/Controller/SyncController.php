<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Contributions\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Session\Session;
use Joomla\Component\Contributions\Administrator\Service\GitHubSynchronizer;
use RuntimeException;

class SyncController extends BaseController
{
    public function sync(): void
    {
        if (!$this->app->getIdentity()->authorise('core.manage', 'com_contributions')) {
            throw new RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        if (!Session::checkToken('post')) {
            throw new RuntimeException(Text::_('JINVALID_TOKEN'), 403);
        }

        try {
            $total = (new GitHubSynchronizer())->sync();
            $this->app->enqueueMessage(Text::sprintf('COM_CONTRIBUTIONS_SYNC_SUCCESS', $total), 'message');
        } catch (\Throwable $exception) {
            $this->app->enqueueMessage(
                Text::sprintf('COM_CONTRIBUTIONS_SYNC_ERROR', $exception->getMessage()),
                'error'
            );
        }

        $this->setRedirect(Route::_('index.php?option=com_contributions', false));
    }
}
