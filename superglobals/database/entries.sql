-- To CREATE a table with its fields:--
CREATE TABLE posts(
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
--
--To ENTER:
--enter 1 row:--
INSERT INTO posts (title, body) 
VALUES ('Post One', 'This is post one');

-- enter multiple rows:--
INSERT INTO posts (title, body)
VALUES
('Post One', 'This is post one'),
('Post Two', 'This is post two'),
('Post Three', 'This is post three');
--

-- To CHECK:
--Just one field (title):
SELECT title FROM post;

-- all rows:--
SELECT * FROM posts; 
/* Outcome:
    id | title      | body               | created_at
    ---+------------+----------------------------------
    1  | Post One   | This is post one   |
    2  | Post Two   | This is post two   |
    3  | Post Three | This is post three |
*/

--SELECT:--
SELECT * FROM post WHERE id = 2;

--UPDATE:--
UPDATE post SET body = 'This is an update post' WHERE id = 2;

--DELETE some ROWS:--
DELETE FROM post WHERE id = 2;

--DELETE DB:
DROP post;