INSERT INTO users (login, password_hash) VALUES
('demo_user', '$2y$10$CmxZ3GkWXo1Bkc/9gJw1m.KvpYXyPoeUMv2UGW1eDhmvYCz3aNHSa'), -- password: "DemoPass123"
('reader', '$2y$10$CmxZ3GkWXo1Bkc/9gJw1m.KvpYXyPoeUMv2UGW1eDhmvYCz3aNHSa');    -- password: "DemoPass123"

INSERT INTO books (owner_id, title, url, external_id) VALUES
(1, 'Sample Book 1', 'https://localhost', NULL),
(1, 'Sample Book 2', 'https://localhost', NULL),
(2, 'Reader Book', 'https://localhost', NULL);

INSERT INTO access_grants (owner_id, grantee_id) VALUES
    (1, 2);
