-- =====================================================================
-- Database Schema
-- Web-Based Student Records and Result Management System
-- Federal Polytechnic Kabo, Department of Computer Science and Technology
-- Matches Chapter Four, Sections 4.8 - 4.9 of the project document.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS sms_kabo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sms_kabo;

-- ---------------------------------------------------------------------
-- Admins table
-- (Administrator login credentials; supports the Admin role referenced
--  throughout Chapter Four and the Authentication Module in 4.4.)
-- ---------------------------------------------------------------------
CREATE TABLE admins (
    admin_id      VARCHAR(15)  PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,   -- hashed, per Section 4.18
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------
-- Table 4.2: Lecturer
-- ---------------------------------------------------------------------
CREATE TABLE lecturers (
    lecturer_id   VARCHAR(15)  PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,   -- hashed, per Section 4.18
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------
-- Table 4.1: Student
-- ---------------------------------------------------------------------
CREATE TABLE students (
    student_id    VARCHAR(15)  PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    department    VARCHAR(50)  NOT NULL,
    level         VARCHAR(10)  NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,   -- hashed, per Section 4.18
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------
-- Table 4.3: Course
-- ---------------------------------------------------------------------
CREATE TABLE courses (
    course_code   VARCHAR(10)  PRIMARY KEY,
    course_title  VARCHAR(100) NOT NULL,
    credit_unit   INT          NOT NULL,
    lecturer_id   VARCHAR(15),
    FOREIGN KEY (lecturer_id) REFERENCES lecturers(lecturer_id)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- ---------------------------------------------------------------------
-- Table 4.4: Registration
-- ---------------------------------------------------------------------
CREATE TABLE registrations (
    reg_id        INT AUTO_INCREMENT PRIMARY KEY,
    student_id    VARCHAR(15) NOT NULL,
    course_code   VARCHAR(10) NOT NULL,
    semester      VARCHAR(20) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (course_code) REFERENCES courses(course_code)
        ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY unique_registration (student_id, course_code, semester)
);

-- ---------------------------------------------------------------------
-- Table 4.5: Result
-- ---------------------------------------------------------------------
CREATE TABLE results (
    result_id     INT AUTO_INCREMENT PRIMARY KEY,
    reg_id        INT NOT NULL,
    score         DECIMAL(5,2) NOT NULL,
    grade         CHAR(2),
    grade_point   DECIMAL(3,2),
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (reg_id) REFERENCES registrations(reg_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY unique_result (reg_id)
);

-- ---------------------------------------------------------------------
-- Sample seed data (for testing only -- Section 4.17 test cases)
-- Default password for ALL seeded accounts below is: Password123
-- This is a genuine bcrypt hash of that password (cost 12), compatible
-- with PHP's password_hash()/password_verify(). CHANGE before real use.
-- ---------------------------------------------------------------------
INSERT INTO admins (admin_id, full_name, email, password) VALUES
('ADM001', 'System Administrator', 'hussainisarigirin.auta.edu.ng', '$2b$12$/o8tgan/FKq.fVfJWcqWC.JBsPO.LhrpFXetrMvDTh/bsErMsTEi.');

INSERT INTO lecturers (lecturer_id, full_name, email, password) VALUES
('LEC001', 'Engr. Yusif Alkhasim', 'yusif.alkhasim@kabopoly.edu.ng', '$2b$12$/o8tgan/FKq.fVfJWcqWC.JBsPO.LhrpFXetrMvDTh/bsErMsTEi.');

INSERT INTO students (student_id, full_name, department, level, email, password) VALUES
('CST/24/001', 'Aminu Nura Aminu', 'Computer Science and Technology', 'ND2', 'aminu nura.aminu@student.kabopoly.edu.ng', '$2b$12$/o8tgan/FKq.fVfJWcqWC.JBsPO.LhrpFXetrMvDTh/bsErMsTEi.');

INSERT INTO courses (course_code, course_title, credit_unit, lecturer_id) VALUES
('COM211', 'Web Programming I', 3, 'LEC001'),
('COM212', 'Database Design', 3, 'LEC001');

INSERT INTO registrations (student_id, course_code, semester) VALUES
('CST/24/001', 'COM211', 'First Semester 2025/2026'),
('CST/24/001', 'COM212', 'First Semester 2025/2026');
