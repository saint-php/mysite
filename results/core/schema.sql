-- STUDENTS
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) UNIQUE,
    fullname VARCHAR(100),
    email VARCHAR(100)
);

-- PAYMENTS
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    amount DECIMAL(10,2),
    reference VARCHAR(100) UNIQUE,
    status ENUM('PENDING','CONFIRMED') DEFAULT 'PENDING',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SCRATCH CARDS
CREATE TABLE scratch_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pin_code VARCHAR(50) UNIQUE,
    status ENUM('UNUSED','USED') DEFAULT 'UNUSED',
    assigned_to INT NULL,
    used_count INT DEFAULT 0
);

-- RESULTS
CREATE TABLE results (
    student_id VARCHAR(50),
    subject VARCHAR(50),
    score INT
);
