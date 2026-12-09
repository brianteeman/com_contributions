<?php

/**
 * @package     Joomla.Site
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
    <header class="com-contributions__intro">
        <h1><?php echo Text::_('COM_CONTRIBUTIONS_PAGE_TITLE'); ?></h1>
        <p><?php echo Text::_('COM_CONTRIBUTIONS_PAGE_INTRO'); ?></p>
    </header>

    <div class="com-contributions__stats" aria-label="<?php echo Text::_('COM_CONTRIBUTIONS_STATS'); ?>">
        <div class="com-contributions__stat">
            <span class="com-contributions__stat-icon" aria-hidden="true">⑂</span>
            <span class="com-contributions__stat-content">
                <span class="com-contributions__stat-value"><?php echo number_format((int) $this->stats->merged_commits); ?></span>
                <span class="com-contributions__stat-label"><?php echo Text::_('COM_CONTRIBUTIONS_MERGED_COMMITS'); ?></span>
            </span>
        </div>
        <div class="com-contributions__stat">
            <span class="com-contributions__stat-icon" aria-hidden="true">⑃</span>
            <span class="com-contributions__stat-content">
                <span class="com-contributions__stat-value"><?php echo number_format((int) $this->stats->open_prs); ?></span>
                <span class="com-contributions__stat-label"><?php echo Text::_('COM_CONTRIBUTIONS_OPEN_PULL_REQUESTS'); ?></span>
            </span>
        </div>
    </div>

    <?php if (!$this->items) : ?>
        <p><?php echo Text::_('COM_CONTRIBUTIONS_NO_PULL_REQUESTS'); ?></p>
    <?php else : ?>
        <div class="com-contributions__list" aria-label="<?php echo Text::_('COM_CONTRIBUTIONS_PULL_REQUEST_LIST'); ?>">
            <?php foreach ($this->items as $item) :
                $labels = json_decode($item->labels, true) ?: [];
                $statuses = [];

                foreach ($labels as $label) {
                    $name = strtoupper(trim((string) ($label['name'] ?? '')));

                    if ($name === 'RTC') {
                        $statuses[] = [
                            'class'       => 'rtc',
                            'icon'        => '✓',
                            'label'       => Text::_('COM_CONTRIBUTIONS_STATUS_RTC_SHORT'),
                            'description' => Text::_('COM_CONTRIBUTIONS_STATUS_RTC_LONG'),
                        ];
                    } elseif ($name === 'RMDQ') {
                        $statuses[] = [
                            'class'       => 'rmdq',
                            'icon'        => '?',
                            'label'       => Text::_('COM_CONTRIBUTIONS_STATUS_RMDQ_SHORT'),
                            'description' => Text::_('COM_CONTRIBUTIONS_STATUS_RMDQ_LONG'),
                        ];
                    } elseif ($name === 'CHANGES REQUESTED') {
                        $statuses[] = [
                            'class'       => 'changes',
                            'icon'        => '✎',
                            'label'       => Text::_('COM_CONTRIBUTIONS_STATUS_CHANGES_REQUESTED_SHORT'),
                            'description' => Text::_('COM_CONTRIBUTIONS_STATUS_CHANGES_REQUESTED_LONG'),
                        ];
                    }
                }
                ?>
                <article class="com-contributions__item">
                    <div class="com-contributions__number">
                        <span>#<?php echo (int) $item->number; ?></span>
                        <?php if (!empty($item->base_branch)) : ?>
                            <small class="com-contributions__branch"><?php echo htmlspecialchars($item->base_branch, ENT_QUOTES, 'UTF-8'); ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="com-contributions__details">
                        <h2>
                            <a class="com-contributions__github-link" href="<?php echo htmlspecialchars($item->url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                <?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h2>
                        <p class="com-contributions__dates">
                            <?php echo Text::_('COM_CONTRIBUTIONS_COLUMN_OPENED'); ?>:
                            <?php echo HTMLHelper::_('date', $item->created_at, 'd M y'); ?>
                            <span aria-hidden="true">·</span>
                            <?php echo Text::_('COM_CONTRIBUTIONS_COLUMN_UPDATED'); ?>:
                            <?php echo HTMLHelper::_('date', $item->updated_at, 'd M y'); ?>
                        </p>
                    </div>
                    <div class="com-contributions__statuses">
                        <?php foreach ($statuses as $status) : ?>
                            <span class="com-contributions__status com-contributions__status--<?php echo $status['class']; ?>"
                                  title="<?php echo htmlspecialchars($status['description'], ENT_QUOTES, 'UTF-8'); ?>"
                                  aria-label="<?php echo htmlspecialchars($status['description'], ENT_QUOTES, 'UTF-8'); ?>">
                                <span aria-hidden="true"><?php echo $status['icon']; ?></span>
                                <?php echo htmlspecialchars($status['label'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                    <div class="com-contributions__action">
                        <a class="com-contributions__github-link" href="<?php echo htmlspecialchars($item->url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                            GitHub <span class="com-contributions__action-icon" aria-hidden="true">↗</span>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($this->pagination->pagesTotal > 1) : ?>
            <div class="com-contributions__pagination">
                <?php echo $this->pagination->getPagesLinks(); ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
