# Fixture for ExecuteSqlTrait (MySQL/MariaDB): backslash escapes, '#' comments, executable comments
# hash comment line;
--no space after the dashes at the start of a line;
DROP TABLE IF EXISTS tx_t3extensiontools_fixture; # hash comment after a statement; with semicolon
CREATE TABLE tx_t3extensiontools_fixture (
	uid INT PRIMARY KEY, -- dash comment; followed by a space
	title VARCHAR(255)
);
INSERT INTO tx_t3extensiontools_fixture VALUES (1, 'it\'s; escaped with a backslash');
INSERT INTO tx_t3extensiontools_fixture VALUES (2, 'ends with a backslash\\'); INSERT INTO tx_t3extensiontools_fixture VALUES (3, '# no comment');
INSERT INTO tx_t3extensiontools_fixture VALUES (5--1, 'minus minus; no comment');
INSERT INTO tx_t3extensiontools_fixture VALUES (7 /*!10000 , 'executable; comment' */)
