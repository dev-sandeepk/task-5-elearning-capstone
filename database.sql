CREATE DATABASE IF NOT EXISTS task5_elearning;
USE task5_elearning;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    otp_code VARCHAR(6) DEFAULT NULL,
    is_verified TINYINT(1) DEFAULT 0,
    role ENUM('student','admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    duration_hrs INT NOT NULL
);

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_enroll (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

INSERT INTO users (full_name, email, password, is_verified, role)
VALUES ('Sandeep Kumar', 'sandeepk572y@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'admin');

INSERT INTO courses (title, category, instructor, duration_hrs) VALUES
('Full Stack PHP & MySQL', 'Web Dev', 'Sandeep Kumar', 24),
('Bootstrap 5 Responsive UI', 'Frontend', 'Sandeep Kumar', 10),
('JavaScript & AJAX Mastery', 'Frontend', 'Sandeep Kumar', 14),
('SQL & Database Normalization', 'Database', 'Sandeep Kumar', 12),
('Git, GitHub & Deployment', 'DevOps', 'Sandeep Kumar', 6);
