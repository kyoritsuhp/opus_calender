-- データベース作成
CREATE DATABASE IF NOT EXISTS calendar_app CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE calendar_app;

-- 管理者テーブル
CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- デフォルト管理者アカウント（パスワード: admin123）
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$YourHashedPasswordHere');

-- イベントテーブル
CREATE TABLE IF NOT EXISTS events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    color VARCHAR(7) DEFAULT '#4285f4',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE SET NULL,
    INDEX idx_dates (start_date, end_date)
);