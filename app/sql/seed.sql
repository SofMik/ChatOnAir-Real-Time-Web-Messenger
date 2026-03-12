-- ============================
-- TEST USERS
-- ============================

INSERT INTO users (email, password_hash, nickname, avatar, email_hidden)
VALUES
('alice@example.com',  '$2y$10$YZXfFxaMLxGBrG/RRV6mieJ8HdY95titWz9KU610vqpSmkU.navla', 'Alice', NULL, 0),
('john@example.com',   '$2y$10$7OmZ/a/15DwWOjyvd8mJ4e8wH6tsI7/Ctbz26xrLr6Vcwtr8Re/RC', 'John',  NULL, 0),
('emma@example.com',   '$2y$10$vaWZQJOiakTOowDW0gPf4eZNtqZhVMELWPo0YPaAMfZdLdOLae1WS', 'Emma',  NULL, 0);

-- Пароли:
-- Alice → Alicepass
-- John  → Johnpass
-- Emma  → Emmapass

