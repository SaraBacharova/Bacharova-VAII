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