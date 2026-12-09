<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Contributions\Administrator\View\Dashboard;

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;

class HtmlView extends BaseHtmlView
{
    protected $stats;

    public function display($tpl = null): void
    {
        ToolbarHelper::title(Text::_('COM_CONTRIBUTIONS'));

        // Expose component options so an administrator can configure the GitHub token.
        ToolbarHelper::preferences('com_contributions');

        Text::script('COM_CONTRIBUTIONS_SYNC_PROGRESS');
        Text::script('COM_CONTRIBUTIONS_SYNC_PROGRESS_DESC');

        $this->getDocument()->getWebAssetManager()->registerAndUseScript(
            'com_contributions.admin',
            'com_contributions/admin.js'
        );

        $this->stats = $this->getModel()->getStats();

        parent::display($tpl);
    }
}
