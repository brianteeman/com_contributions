<?php

/**
 * @package     Joomla.Site
 * @subpackage  com_contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Component\Contributions\Site\View\Contributions;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $pagination;
    protected $stats;

    public function display($tpl = null): void
    {
        $this->items      = $this->get('Items');
        $this->pagination = $this->get('Pagination');
        $this->stats      = $this->get('Stats');

        $wa = $this->getDocument()->getWebAssetManager();

        $wa->registerAndUseStyle(
            'com_contributions.site',
            'com_contributions/site.css'
        );

        parent::display($tpl);
    }
}
