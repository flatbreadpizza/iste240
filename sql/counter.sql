-- Ricky Bills - ISTE240 Exercise 05
-- hit counter table, run in Adminer under SQL command

CREATE TABLE counter (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    page VARCHAR(100) NOT NULL,
    hits INT UNSIGNED NOT NULL DEFAULT 0,
    last_visit TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY page (page)
);

-- starting row
INSERT INTO counter (page, hits) VALUES ('ass5.php', 0);
