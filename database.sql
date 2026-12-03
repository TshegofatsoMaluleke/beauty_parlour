CREATE DATABASE IF NOT EXISTS beauty_parlour;

USE beauty_parlour;

DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    service VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Booked',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_appointment_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

-- Test user
-- Password will be set using setup_user.php

INSERT INTO users (name, email, password, phone)
VALUES (
    'Jane Doe',
    'jane@example.com',
    'TEMPORARY_PASSWORD',
    '0712345678'
);

-- Test appointments

INSERT INTO appointments
(user_id, appointment_date, appointment_time, service, status)
VALUES
(1, '2026-09-15', '10:00:00', 'Hair Styling', 'Booked'),
(1, '2026-09-20', '14:00:00', 'Manicure', 'Booked'),
(1, '2026-09-25', '11:30:00', 'Facial', 'Booked');
