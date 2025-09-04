/*CREATE DATABASE school_db;*/

USE school_db;


CREATE TABLE Register (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(100) NOT NULL,
    section_class VARCHAR(50) NOT NULL
);
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    class VARCHAR(100),
    section VARCHAR(50),
    name_parent VARCHAR(100) NOT NULL,
    email_parent VARCHAR(100) NOT NULL UNIQUE,
    phone_parent VARCHAR(20)
);
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    class_name VARCHAR(100) NOT NULL
);
CREATE TABLE fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    class_name VARCHAR(100) NOT NULL,
    section_class VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('Paid', 'Not Paid') DEFAULT 'Not Paid',
    due_date DATE NOT NULL,
    payment_date DATE DEFAULT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id)
);


CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(100),
    class_assigned VARCHAR(100)
);

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    student_name VARCHAR(50),
    class VARCHAR(50),
    date DATE,
    status ENUM('Present', 'Absent'),
    FOREIGN KEY (student_id) REFERENCES students(id)
);



CREATE TABLE exam_marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    class_name VARCHAR(100),
    section_class VARCHAR(50),
    subject_name VARCHAR(100),
    marks INT,
    exam_date DATE,
    FOREIGN KEY (student_id) REFERENCES students(id)
);

CREATE TABLE exam_marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    class_name VARCHAR(100),
    section_name VARCHAR(100),
    subject_name VARCHAR(100),
    marks INT,
    exam_date DATE,
    FOREIGN KEY (student_id) REFERENCES students(id)
);