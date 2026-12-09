/**
 * @package     Joomla.Administrator
 * @subpackage  com_contributions
 *
 * @copyright   (C) 2026 Brian Teeman
 * @license     GNU General Public License version 2 or later
 */

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('com-contributions-sync');

    if (!form) {
        return;
    }

    form.addEventListener('submit', () => {
        const button = form.querySelector('[data-sync-button]');
        const icon = form.querySelector('[data-sync-icon]');
        const label = form.querySelector('[data-sync-label]');
        const spinner = form.querySelector('[data-sync-spinner]');
        const status = form.querySelector('[data-sync-status]');

        if (!button || button.disabled) {
            return;
        }

        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        icon.hidden = true;
        spinner.hidden = false;
        label.textContent = Joomla.Text._('COM_CONTRIBUTIONS_SYNC_PROGRESS');
        status.textContent = Joomla.Text._('COM_CONTRIBUTIONS_SYNC_PROGRESS_DESC');
    });
});
