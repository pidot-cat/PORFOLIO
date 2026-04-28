-- Create the posts table
--
--    id          INT, Primary Key, Auto Increment
--                → Automatically assigns a unique number to each row.
--
--    title       VARCHAR(255)
--                → Stores short text up to 255 characters.
--
--    description TEXT
--                → Stores longer text (no length limit defined).
--
--    image_path  VARCHAR(255)
--                → Stores only the FILENAME (e.g. proj_abc123.jpg),
--                  NOT the full path. The full path is built in PHP.
--
--    date        DATE
--                → Stores dates in YYYY-MM-DD format.
--
CREATE TABLE IF NOT EXISTS posts (
    id          INT          NOT NULL AUTO_INCREMENT,
    title       VARCHAR(255) NOT NULL,
    description TEXT         NOT NULL,
    image_path  VARCHAR(255) NOT NULL,
    date        DATE         NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (Optional) Insert sample data so the gallery isn't empty on first load
INSERT INTO posts (title, description, image_path, date) VALUES
    ('System Design Project',   'A complete system design created for a school requirement.',          'sample_placeholder.jpg', '2024-11-15'),
    ('UCU Logo Redesign',        'Logo redesign project for Urdaneta City University branding.',         'sample_placeholder.jpg', '2024-10-20'),
    ('Smart SIM Concept',        'UI/UX concept design for a smart SIM card management application.',   'sample_placeholder.jpg', '2024-09-05');

-- NOTE: The sample rows above use 'sample_placeholder.jpg' as image_path.
-- You should replace these rows with real posts using the Admin Panel,
-- or delete these sample rows and upload real images via admin.php.
-- ============================================================
--  VERIFY: Run this to check the table was created correctly.
-- ============================================================
DESCRIBE posts;
SELECT * FROM posts;
