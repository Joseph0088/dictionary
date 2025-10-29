create database zamLingo;
use zamLingo;
CREATE TABLE EnglishWords (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word VARCHAR(100) NOT NULL,
    pos VARCHAR(20),         -- e.g., noun, verb
    definition TEXT           -- for the 'def' column
);

LOAD DATA LOCAL INFILE '/home/joseph/lang-project/english/English-Dictionary-Database-main/english.csv'
INTO TABLE EnglishWords
FIELDS TERMINATED BY ',' 
OPTIONALLY ENCLOSED BY '"'
LINES TERMINATED BY '\n'
IGNORE 1 ROWS
(word, pos, definition);


CREATE TABLE BembaTranslations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    english_word VARCHAR(100) NOT NULL,
    bemba_word VARCHAR(100),
    alternative_bemba VARCHAR(100)
);


LOAD DATA LOCAL INFILE '/home/joseph/lang-project/bemba/bemba.csv'
INTO TABLE BembaTranslations
FIELDS TERMINATED BY ',' 
OPTIONALLY ENCLOSED BY '"'
LINES TERMINATED BY '\n'
IGNORE 1 ROWS
(english_word, bemba_word, alternative_bemba);

