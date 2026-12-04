CREATE TABLE IF NOT EXISTS chat_users (
    username VARCHAR(50) PRIMARY KEY,
    user_password VARCHAR(255) NOT NULL,
    chat_message TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO chat_users (username,user_password,chat_message) VALUES ('joe','$2y$12$SFXLXYmRgLDlnBnemwDj7OvCoVYuMm65aLhy1a2M/ntaPUhIXiNQW','');
INSERT IGNORE INTO chat_users (username,user_password,chat_message) VALUES ('moe','$2y$12$e4EOO5AtVDgflu2fTs1A8ulIE46o4xu8lXxrcFGyv/dF7qT5PYfzi','');
INSERT IGNORE INTO chat_users (username,user_password,chat_message) VALUES ('sam','$2y$12$GMDTnytq.InczOOZ./EZCuaUwZnB1x/0.2QJEOvAtM97Hw9SUYBAS','');
