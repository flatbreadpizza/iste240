-- Ricky Bills - ISTE240 Exercise 05
-- Hit counter table for MariaDB on web01.
-- Paste into Adminer > SQL command and press Execute.

CREATE TABLE counter (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    page VARCHAR(100) NOT NULL,
    hits INT UNSIGNED NOT NULL DEFAULT 0,
    last_visit TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY page (page)
);

-- starting row for the Exercise 05 page
INSERT INTO counter (page, hits) VALUES ('ass5.php', 0);
