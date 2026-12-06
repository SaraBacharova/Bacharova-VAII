CREATE TABLE `authors`
(
    `id`   INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `bio`  TEXT         NULL
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `books`
(
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `title`       VARCHAR(200) NOT NULL,
    `authorId`    INT          NOT NULL,
    `year`        INT          NOT NULL,
    `pages`       INT          NOT NULL,
    `description` TEXT         NOT NULL,
    CONSTRAINT `fk_books_author` FOREIGN KEY (`authorId`)
        REFERENCES `authors` (`id`) ON DELETE RESTRICT
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `users`
(
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `name`         VARCHAR(100)                          NOT NULL,
    `email`        VARCHAR(190)                          NOT NULL UNIQUE,
    `passwordHash` VARCHAR(255)                          NOT NULL,
    `role`         ENUM ('reader', 'moderator', 'admin') NOT NULL DEFAULT 'reader',
    `avatarPath`   VARCHAR(255)                          NULL,
    `createdAt`    DATETIME                              NOT NULL
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;