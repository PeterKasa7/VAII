-- Tabuľka kníh pre semestrálnu prácu (Knižnica).
-- Docker ju automaticky importuje pri prvom štarte databázy (priečinok docker/sql sa pripája do
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `books` (
    `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`     VARCHAR(150) NOT NULL,
    `author`    VARCHAR(100) NOT NULL,
    `genre`     VARCHAR(50)  DEFAULT NULL,
    `year`      SMALLINT     DEFAULT NULL,
    `available` TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- Ukážkové dáta
INSERT INTO `books` (`title`, `author`, `genre`, `year`, `available`) VALUES
    ('R.U.R.', 'Karel Čapek', 'Dráma', 1920, 1),
    ('Vojna s mlokmi', 'Karel Čapek', 'Sci-fi', 1936, 1),
    ('Ľavá ruka tmy', 'Ursula K. Le Guin', 'Sci-fi', 1969, 0),
    ('Hobit', 'J. R. R. Tolkien', 'Fantasy', 1937, 1),
    ('Duna', 'Frank Herbert', 'Sci-fi', 1965, 1),
    ('1984', 'George Orwell', 'Dystopia', 1949, 0),
    ('Malý princ', 'Antoine de Saint-Exupéry', 'Rozprávka', 1943, 1),
    ('Dobrý vojak Švejk', 'Jaroslav Hašek', 'Satira', 1923, 1);
