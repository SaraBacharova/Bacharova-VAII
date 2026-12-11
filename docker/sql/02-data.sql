-- Ukážkové dáta: autori
INSERT INTO `authors` (`name`, `bio`)
VALUES ('Holly Jackson', 'Britská autorka young adult detektívok.'),
       ('Agatha Christie', 'Britská spisovateľka, kráľovná detektívneho žánru.'),
       ('George Orwell', 'Britský spisovateľ a esejista, autor dystopických románov.'),
       ('J. K. Rowling', 'Britská autorka fantasy série o Harrym Potterovi.'),
       ('J. R. R. Tolkien', 'Anglický spisovateľ a profesor, zakladateľ moderného fantasy žánru.'),
       ('Andy Weir', 'Americký autor vedeckej fantastiky.');

-- Ukážkové dáta: používatelia (musia byť pred denníkom a komentármi)
INSERT INTO `users` (`name`, `email`, `passwordHash`, `role`, `createdAt`)
VALUES ('Testovací čitateľ', 'citatel@test.sk', '$2y$10$Pr4m1ueAYtrjhjHBIT/BgugCQNS.7keB8HuvVOrHbUVmVidun.oVS', 'reader', NOW()),
       ('Testovací moderátor', 'moderator@test.sk', '$2y$10$kUecKSl6do9d92Poj/eh2uSrcbwuZbCC.bxiSK2m0HGk3EY1CS4pW', 'moderator', NOW()),
       ('Testovací admin', 'admin@test.sk', '$2y$10$K2JHl/K6bMlyXId7xRjZ..KQ0StK56FxlUK8AXzm3xd9xrREwE7u.', 'admin', NOW());

-- Ukážkové dáta: žánre
INSERT INTO `genres` (`name`)
VALUES ('Detektívka'),
       ('Young adult'),
       ('Dystopia'),
       ('Fantasy'),
       ('Sci-fi'),
       ('Dobrodružstvo'),
       ('Klasika');

-- Ukážkové dáta: knihy (autor sa hľadá podľa mena, status a createdBy majú predvolené hodnoty)
INSERT INTO `books` (`title`, `authorId`, `year`, `pages`, `description`)
VALUES ('A Good Girl''s Guide to Murder', (SELECT `id` FROM `authors` WHERE `name` = 'Holly Jackson'), 2019, 432, 'Pip sa rozhodne znovu otvoriť uzavretý prípad vraždy v jej mestečku.'),
       ('Good Girl, Bad Blood', (SELECT `id` FROM `authors` WHERE `name` = 'Holly Jackson'), 2020, 448, 'Pokračovanie príbehu o Pip, ktorá rieši prípad nezvestného chlapca.'),
       ('As Good As Dead', (SELECT `id` FROM `authors` WHERE `name` = 'Holly Jackson'), 2021, 400, 'Záver trilógie, v ktorej sa Pip stáva terčom neznámeho prenasledovateľa.'),
       ('Murder on the Orient Express', (SELECT `id` FROM `authors` WHERE `name` = 'Agatha Christie'), 1934, 256, 'Hercule Poirot vyšetruje vraždu v zasneženom vlaku uviaznutom uprostred Balkánu.'),
       ('And Then There Were None', (SELECT `id` FROM `authors` WHERE `name` = 'Agatha Christie'), 1939, 272, 'Desať ľudí na opustenom ostrove a jeden po druhom miznú podľa starej riekanky.'),
       ('1984', (SELECT `id` FROM `authors` WHERE `name` = 'George Orwell'), 1949, 328, 'Dystopický príbeh o totalitnom štáte, v ktorom Veľký brat sleduje každý krok občanov.'),
       ('Animal Farm', (SELECT `id` FROM `authors` WHERE `name` = 'George Orwell'), 1945, 112, 'Alegória o zvieratách, ktoré prevezmú farmu, no ich ideály sa postupne menia na tyraniu.'),
       ('Harry Potter and the Philosopher''s Stone', (SELECT `id` FROM `authors` WHERE `name` = 'J. K. Rowling'), 1997, 223, 'Chlapec sirota sa dozvie, že je čarodejník, a nastúpi do školy čarovania v Rokforte.'),
       ('Harry Potter and the Chamber of Secrets', (SELECT `id` FROM `authors` WHERE `name` = 'J. K. Rowling'), 1998, 251, 'Harryho druhý rok v Rokforte, kde sa otvorí dávno zapečatená Tajomná komnata.'),
       ('The Hobbit', (SELECT `id` FROM `authors` WHERE `name` = 'J. R. R. Tolkien'), 1937, 310, 'Hobit Bilbo Bublík sa vydá s trpaslíkmi a čarodejom na výpravu za pokladom stráženým drakom.'),
       ('The Martian', (SELECT `id` FROM `authors` WHERE `name` = 'Andy Weir'), 2011, 369, 'Astronaut uviaznutý na Marse sa pomocou vedy a vynaliezavosti snaží prežiť do príchodu záchrany.');

-- Ukážkové dáta: žánre kníh (kniha aj žáner sa hľadajú podľa názvu)
INSERT INTO `bookGenres` (`bookId`, `genreId`)
VALUES ((SELECT `id` FROM `books` WHERE `title` = 'A Good Girl''s Guide to Murder'), (SELECT `id` FROM `genres` WHERE `name` = 'Detektívka')),
       ((SELECT `id` FROM `books` WHERE `title` = 'A Good Girl''s Guide to Murder'), (SELECT `id` FROM `genres` WHERE `name` = 'Young adult')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Good Girl, Bad Blood'), (SELECT `id` FROM `genres` WHERE `name` = 'Detektívka')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Good Girl, Bad Blood'), (SELECT `id` FROM `genres` WHERE `name` = 'Young adult')),
       ((SELECT `id` FROM `books` WHERE `title` = 'As Good As Dead'), (SELECT `id` FROM `genres` WHERE `name` = 'Detektívka')),
       ((SELECT `id` FROM `books` WHERE `title` = 'As Good As Dead'), (SELECT `id` FROM `genres` WHERE `name` = 'Young adult')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Murder on the Orient Express'), (SELECT `id` FROM `genres` WHERE `name` = 'Detektívka')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Murder on the Orient Express'), (SELECT `id` FROM `genres` WHERE `name` = 'Klasika')),
       ((SELECT `id` FROM `books` WHERE `title` = 'And Then There Were None'), (SELECT `id` FROM `genres` WHERE `name` = 'Detektívka')),
       ((SELECT `id` FROM `books` WHERE `title` = 'And Then There Were None'), (SELECT `id` FROM `genres` WHERE `name` = 'Klasika')),
       ((SELECT `id` FROM `books` WHERE `title` = '1984'), (SELECT `id` FROM `genres` WHERE `name` = 'Dystopia')),
       ((SELECT `id` FROM `books` WHERE `title` = '1984'), (SELECT `id` FROM `genres` WHERE `name` = 'Klasika')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Animal Farm'), (SELECT `id` FROM `genres` WHERE `name` = 'Dystopia')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Animal Farm'), (SELECT `id` FROM `genres` WHERE `name` = 'Klasika')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Harry Potter and the Philosopher''s Stone'), (SELECT `id` FROM `genres` WHERE `name` = 'Fantasy')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Harry Potter and the Philosopher''s Stone'), (SELECT `id` FROM `genres` WHERE `name` = 'Young adult')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Harry Potter and the Chamber of Secrets'), (SELECT `id` FROM `genres` WHERE `name` = 'Fantasy')),
       ((SELECT `id` FROM `books` WHERE `title` = 'Harry Potter and the Chamber of Secrets'), (SELECT `id` FROM `genres` WHERE `name` = 'Young adult')),
       ((SELECT `id` FROM `books` WHERE `title` = 'The Hobbit'), (SELECT `id` FROM `genres` WHERE `name` = 'Fantasy')),
       ((SELECT `id` FROM `books` WHERE `title` = 'The Hobbit'), (SELECT `id` FROM `genres` WHERE `name` = 'Dobrodružstvo')),
       ((SELECT `id` FROM `books` WHERE `title` = 'The Hobbit'), (SELECT `id` FROM `genres` WHERE `name` = 'Klasika')),
       ((SELECT `id` FROM `books` WHERE `title` = 'The Martian'), (SELECT `id` FROM `genres` WHERE `name` = 'Sci-fi')),
       ((SELECT `id` FROM `books` WHERE `title` = 'The Martian'), (SELECT `id` FROM `genres` WHERE `name` = 'Dobrodružstvo'));

-- Ukážkové dáta: denník testovacieho čitateľa
INSERT INTO `diaryEntries` (`userId`, `bookId`, `status`, `rating`, `privateNote`, `startedAt`, `finishedAt`)
VALUES ((SELECT `id` FROM `users` WHERE `email` = 'citatel@test.sk'), (SELECT `id` FROM `books` WHERE `title` = '1984'), 'read', 5, 'Silný záver, na dlho mi zostal v hlave.', '2026-09-01', '2026-09-12'),
       ((SELECT `id` FROM `users` WHERE `email` = 'citatel@test.sk'), (SELECT `id` FROM `books` WHERE `title` = 'Harry Potter and the Philosopher''s Stone'), 'read', 4, NULL, '2026-10-02', '2026-10-09'),
       ((SELECT `id` FROM `users` WHERE `email` = 'citatel@test.sk'), (SELECT `id` FROM `books` WHERE `title` = 'The Hobbit'), 'reading', NULL, 'Zatiaľ som na kapitole o trolloch.', '2026-11-20', NULL),
       ((SELECT `id` FROM `users` WHERE `email` = 'citatel@test.sk'), (SELECT `id` FROM `books` WHERE `title` = 'The Martian'), 'want', NULL, NULL, NULL, NULL);

-- Ukážkové dáta: verejné komentáre
INSERT INTO `comments` (`bookId`, `userId`, `text`, `createdAt`)
VALUES ((SELECT `id` FROM `books` WHERE `title` = '1984'), (SELECT `id` FROM `users` WHERE `email` = 'citatel@test.sk'), 'Odporúčam každému, kto ešte nečítal. Aktuálne aj dnes.', NOW()),
       ((SELECT `id` FROM `books` WHERE `title` = '1984'), (SELECT `id` FROM `users` WHERE `email` = 'moderator@test.sk'), 'Súhlasím, klasika, ktorá sa dá čítať opakovane.', NOW()),
       ((SELECT `id` FROM `books` WHERE `title` = 'The Hobbit'), (SELECT `id` FROM `users` WHERE `email` = 'citatel@test.sk'), 'Skvelý úvod do sveta Tolkiena.', NOW());