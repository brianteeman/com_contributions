CREATE TABLE IF NOT EXISTS `#__contributions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `number` int unsigned NOT NULL,
  `title` varchar(512) NOT NULL,
  `url` varchar(512) NOT NULL,
  `draft` tinyint(1) NOT NULL DEFAULT 0,
  `state` varchar(10) NOT NULL DEFAULT 'open',
  `labels` text NOT NULL,
  `base_branch` varchar(255) NOT NULL DEFAULT '',
  `milestone` varchar(255) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `merged_at` datetime DEFAULT NULL,
  `closed_at` datetime DEFAULT NULL,
  `synced_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_number` (`number`),
  KEY `idx_updated_at` (`updated_at`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_merged_at` (`merged_at`),
  KEY `idx_closed_at` (`closed_at`),
  KEY `idx_base_branch` (`base_branch`),
  KEY `idx_milestone` (`milestone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__contributions_sync` (
  `id` tinyint unsigned NOT NULL,
  `last_sync` datetime DEFAULT NULL,
  `total` int unsigned NOT NULL DEFAULT 0,
  `merged_commits` int unsigned NOT NULL DEFAULT 0,
  `open_prs` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `#__contributions_sync` (`id`, `total`) VALUES (1, 0);
