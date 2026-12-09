<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

?>
<div class="com-contributions">
    <div class="card">
        <div class="card-body">
            <h2><?php echo Text::_('COM_CONTRIBUTIONS_DASHBOARD_TITLE'); ?></h2>
            <p><?php echo Text::_('COM_CONTRIBUTIONS_DASHBOARD_DESC'); ?></p>
            <p>
                <strong><?php echo Text::_('COM_CONTRIBUTIONS_OPEN_PULL_REQUESTS'); ?>:</strong>
                <?php echo (int) $this->stats->total; ?>
            </p>
            <p>
                <strong><?php echo Text::_('COM_CONTRIBUTIONS_LAST_SYNC'); ?>:</strong>
                <?php echo $this->stats->last_sync ? HTMLHelper::_('date', $this->stats->last_sync, Text::_('DATE_FORMAT_LC2')) : Text::_('COM_CONTRIBUTIONS_NEVER'); ?>
            </p>
            <form id="com-contributions-sync" action="<?php echo Route::_('index.php?option=com_contributions&task=sync.sync'); ?>" method="post">
                <button type="submit" class="btn btn-primary" data-sync-button>
                    <span class="icon-refresh" aria-hidden="true" data-sync-icon></span>
                    <span data-sync-label><?php echo Text::_('COM_CONTRIBUTIONS_SYNC_NOW'); ?></span>
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" data-sync-spinner hidden></span>
                </button>
                <span class="ms-2" role="status" aria-live="polite" data-sync-status></span>
                <?php echo HTMLHelper::_('form.token'); ?>
            </form>
            <p class="form-text mt-3"><?php echo Text::_('COM_CONTRIBUTIONS_TOKEN_HINT'); ?></p>
        </div>
    </div>
</div>
