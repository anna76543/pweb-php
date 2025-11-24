-- File SQL untuk membuat database dan tabel untuk aplikasi To-Do List

-- Membuat database
CREATE DATABASE IF NOT EXISTS todo_list_db;
USE todo_list_db;

-- Membuat tabel todos
CREATE TABLE IF NOT EXISTS todos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task VARCHAR(255) NOT NULL,
    is_completed TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh data awal (opsional)
INSERT INTO todos (task, is_completed) VALUES
('Belajar PHP', 0),
('Buat aplikasi CRUD', 0),
('Latihan MySQL', 0);