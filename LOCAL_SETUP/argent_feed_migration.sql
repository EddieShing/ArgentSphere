-- ArgentSphere v39 Home feed additive migration.
-- Safe for existing installations: creates new tables only.

START TRANSACTION;

CREATE TABLE IF NOT EXISTS `feed_posts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `audience` enum('company','department','branch') NOT NULL DEFAULT 'company',
  `author_role` varchar(30) NOT NULL DEFAULT '',
  `author_branch` varchar(100) NOT NULL DEFAULT '',
  `author_department` varchar(100) NOT NULL DEFAULT '',
  `image_token` varchar(255) DEFAULT NULL,
  `image_mime` varchar(100) DEFAULT NULL,
  `shared_post_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_feed_posts_created` (`is_pinned`,`created_at`,`id`),
  KEY `idx_feed_posts_author` (`user_id`,`created_at`),
  KEY `idx_feed_posts_audience` (`audience`,`author_branch`,`author_department`,`created_at`),
  KEY `idx_feed_posts_shared` (`shared_post_id`),
  CONSTRAINT `fk_feed_posts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_feed_posts_shared` FOREIGN KEY (`shared_post_id`) REFERENCES `feed_posts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `feed_post_likes` (
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`post_id`,`user_id`),
  KEY `idx_feed_likes_user` (`user_id`,`created_at`),
  CONSTRAINT `fk_feed_likes_post` FOREIGN KEY (`post_id`) REFERENCES `feed_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_feed_likes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `feed_comments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_text` varchar(1500) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_feed_comments_post` (`post_id`,`created_at`,`id`),
  KEY `idx_feed_comments_user` (`user_id`,`created_at`),
  CONSTRAINT `fk_feed_comments_post` FOREIGN KEY (`post_id`) REFERENCES `feed_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_feed_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
