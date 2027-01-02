-- Vytvorené s pomocou AI
CREATE TABLE `authors`
(
    `id`   INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `bio`  TEXT         NULL
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `users`
(
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `name`         VARCHAR(100)                          NOT NULL,
    `email`        VARCHAR(190)                          NOT NULL UNIQUE,
    `passwordHash` VARCHAR(255)                          NOT NULL,
    `role`         ENUM ('reader', 'moderator', 'admin') NOT NULL DEFAULT 'reader',
    `avatarPath`   VARCHAR(255)                          NULL,
    `isBlocked`    TINYINT(1)                            NOT NULL DEFAULT 0,
    `createdAt`    DATETIME                              NOT NULL
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `books`
(
    `id`                INT AUTO_INCREMENT PRIMARY KEY,
    `title`             VARCHAR(200)                  NOT NULL,
    `authorId`          INT                           NULL,
    `suggestedAuthor`   VARCHAR(150)                  NULL,
    `year`              INT                           NOT NULL,
    `pages`             INT                           NOT NULL,
    `description`       TEXT                          NOT NULL,
    `coverPath`         VARCHAR(255)                  NULL,
    `status`            ENUM ('pending', 'approved')  NOT NULL DEFAULT 'approved',
    `createdBy`         INT                           NULL,
    CONSTRAINT `fk_books_author` FOREIGN KEY (`authorId`)
        REFERENCES `authors` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_books_creator` FOREIGN KEY (`createdBy`)
        REFERENCES `users` (`id`) ON DELETE SET NULL
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `genres`
(
    `id`   INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `bookGenres`
(
    `bookId`  INT NOT NULL,
    `genreId` INT NOT NULL,
    PRIMARY KEY (`bookId`, `genreId`),
    CONSTRAINT `fk_bookgenres_book` FOREIGN KEY (`bookId`)
        REFERENCES `books` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookgenres_genre` FOREIGN KEY (`genreId`)
        REFERENCES `genres` (`id`) ON DELETE CASCADE
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `diaryEntries`
(
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `userId`      INT                                  NOT NULL,
    `bookId`      INT                                  NOT NULL,
    `status`      ENUM ('want', 'reading', 'read')     NOT NULL DEFAULT 'want',
    `rating`      TINYINT                              NULL,
    `privateNote` TEXT                                 NULL,
    `startedAt`   DATE                                 NULL,
    `finishedAt`  DATE                                 NULL,
    CONSTRAINT `uq_diary_user_book` UNIQUE (`userId`, `bookId`),
    CONSTRAINT `chk_diary_rating` CHECK (`rating` BETWEEN 1 AND 5),
    CONSTRAINT `fk_diary_user` FOREIGN KEY (`userId`)
        REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_diary_book` FOREIGN KEY (`bookId`)
        REFERENCES `books` (`id`) ON DELETE CASCADE
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE `comments`
(
    `id`        INT AUTO_INCREMENT PRIMARY KEY,
    `bookId`    INT      NOT NULL,
    `userId`    INT      NOT NULL,
    `text`      TEXT     NOT NULL,
    `createdAt` DATETIME NOT NULL,
    CONSTRAINT `fk_comments_book` FOREIGN KEY (`bookId`)
        REFERENCES `books` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_comments_user` FOREIGN KEY (`userId`)
        REFERENCES `users` (`id`) ON DELETE CASCADE
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;