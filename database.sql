CREATE DATABASE blogPHP;
CREATE USER 'blogPHP'@'localhost' IDENTIFIED BY 'blogPHP';
GRANT ALL PRIVILEGES ON blogPHP.* TO 'blogPHP'@'localhost';

CREATE TABLE `user` (`id` int(20) unsigned NOT NULL AUTO_INCREMENT,
                     `email` varchar(255) NOT NULL,
                     `password` varchar(255) NOT NULL,
                     `name` varchar(255) DEFAULT NULL,
                     `surname` varchar(255) DEFAULT NULL,
                     `about` TEXT DEFAULT NULL,
                     `phone` varchar(255) DEFAULT NULL,
                     PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE user add isAdmin tinyint default 0;
UPDATE user SET isAdmin = 1 WHERE id = 1;
ALTER TABLE user add avatar varchar(255) DEFAULT NULL;

CREATE TABLE `articles` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL COMMENT 'Заголовок статьи',
    `slug` VARCHAR(255) NOT NULL COMMENT 'URL-дружественный идентификатор',
    `category` VARCHAR(50) NOT NULL COMMENT 'Категория статьи',
    `content` TEXT NOT NULL COMMENT 'Полное содержание статьи',
    `excerpt` VARCHAR(500) DEFAULT NULL COMMENT 'Краткое описание (анонс)',
    `image` VARCHAR(255) DEFAULT NULL COMMENT 'Путь к изображению статьи',
    `author_id` INT(11) UNSIGNED NOT NULL COMMENT 'ID автора (связь с users)',
    `views` INT(11) UNSIGNED DEFAULT 0 COMMENT 'Количество просмотров',
    `status` ENUM('draft', 'published', 'archived') DEFAULT 'published' COMMENT 'Статус статьи',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Дата создания',
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Дата обновления',
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_slug` (`slug`),
    KEY `idx_category` (`category`),
    KEY `idx_author` (`author_id`),
    KEY `idx_status` (`status`),
    KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Таблица статей';





CREATE TABLE `article` (`id` int(20) unsigned NOT NULL AUTO_INCREMENT,
                     `userId` int(20) unsigned NOT NULL,
                     `title` varchar(255) NOT NULL,
                     `content` TEXT NOT NULL,
                     `img` varchar(255) DEFAULT NULL,
                     `createdAt` DATETIME DEFAULT NULL,
                     PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `comment` (`id` int(20) unsigned NOT NULL AUTO_INCREMENT,
                     `userId` int(20) unsigned DEFAULT NULL,
                     `articleId` int(20) unsigned NOT NULL,
                     `content` TEXT NOT NULL,
                     `isModerative` TINYINT unsigned DEFAULT 0,
                     `createdAt` DATETIME DEFAULT NULL,
                     PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `category` (`id` int(20) unsigned NOT NULL AUTO_INCREMENT,
                     `name` varchar(255) NOT NULL,
                     `createdAt` DATETIME DEFAULT NULL,
                     PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO category SET name = 'News', createdAt = NOW();

INSERT INTO category SET name = 'Articles', createdAt = NOW();

ALTER TABLE article ADD categoryId int(11) default null;

ALTER TABLE article ADD isPublished tinyint default 1;

ALTER TABLE article ADD views INT(11) DEFAULT 0;

ALTER TABLE article ADD likes int(11) default 0;

CREATE TABLE `likes` (`id` int(20) unsigned NOT NULL AUTO_INCREMENT,
                     `userId` int(20) unsigned NOT NULL,
                     `ip` varchar(255) NOT NULL,
                     PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

ALTER TABLE likes ADD articleId int(11) default null;

ALTER TABLE likes CHANGE userId userId INT(11) DEFAULT NULL;

ALTER TABLE likes ADD createdAt DATETIME DEFAULT NULL;

ALTER TABLE likes ADD updateAt DATETIME DEFAULT NULL;
