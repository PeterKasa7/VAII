SET NAMES utf8mb4;

-- Tabuľka autorov (strana "1" vzťahu 1:N)
CREATE TABLE IF NOT EXISTS authors (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(100) NOT NULL,
    country VARCHAR(60),
    born    SMALLINT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- Tabuľka kníh (strana "N"): author_id je cudzí kľúč na authors.id.
-- ON DELETE RESTRICT: autora, ktorý má knihy, databáza nedovolí zmazať.
CREATE TABLE IF NOT EXISTS books (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title     VARCHAR(150) NOT NULL,
    author_id INT UNSIGNED NOT NULL,
    genre     VARCHAR(50),
    year      SMALLINT,
    available TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_books_author FOREIGN KEY (author_id) REFERENCES authors (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

INSERT INTO authors (id, name, country, born) VALUES
    (1, 'Karel Čapek', 'Česko', 1890),
    (2, 'Ursula K. Le Guinová', 'USA', 1929),
    (3, 'J. R. R. Tolkien', 'Veľká Británia', 1892),
    (4, 'Frank Herbert', 'USA', 1920),
    (5, 'George Orwell', 'Veľká Británia', 1903),
    (6, 'Antoine de Saint-Exupéry', 'Francúzsko', 1900),
    (7, 'Jaroslav Hašek', 'Česko', 1883);

INSERT INTO books (title, author_id, genre, year, available) VALUES
    ('R.U.R.', 1, 'Dráma', 1920, 1),
    ('Vojna s mlokmi', 1, 'Sci-fi', 1936, 1),
    ('Ľavá ruka tmy', 2, 'Sci-fi', 1969, 0),
    ('Hobit', 3, 'Fantasy', 1937, 1),
    ('Duna', 4, 'Sci-fi', 1965, 1),
    ('1984', 5, 'Dystópia', 1949, 0),
    ('Malý princ', 6, 'Novela', 1943, 1),
    ('Dobrý vojak Švejk', 7, 'Satira', 1923, 1);
