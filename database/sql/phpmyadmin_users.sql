-- SQL file to import users into `users` table (passwords are bcrypt hashed)
INSERT INTO
    `users` (
        `name`,
        `email`,
        `password`,
        `role`,
        `created_at`,
        `updated_at`
    )
VALUES (
        'Admin',
        'admin',
        '$2y$10$RFP0MF9/tP/ljEPyv6pOjex.TiUyHgUlzgYNgzSeQQaSka73h/FBq',
        NOW(),
        NOW()
    ),
    (
        'Kasir',
        'kasir',
        '$2y$10$RFP0MF9/tP/ljEPyv6pOjex.TiUyHgUlzgYNgzSeQQaSka73h/FBq',
        NOW(),
        NOW()
    );