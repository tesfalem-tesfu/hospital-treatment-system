CREATE DATABASE hospital_db;
USE hospital_db;

-- Users table (for authentication: patients, doctors, admins)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,  -- Hashed password
    role ENUM('patient', 'doctor', 'admin') NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Patients table
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,  -- Link to users table
    full_name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Treatments table
CREATE TABLE treatments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,  -- Link to users (doctors)
    diagnosis TEXT NOT NULL,
    prescription TEXT,
    treatment_date DATE NOT NULL,
    notes TEXT,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample data (for testing)
INSERT INTO users (username, password, role, email) VALUES 
('admin', '$2y$10$K.0n2fD8z4wZf0wZf0wZf0wZf0wZf0wZf0wZf0wZf0wZf0w', 'admin', 'admin@example.com'),  -- Password: admin123
('doctor1', '$2y$10$K.0n2fD8z4wZf0wZf0wZf0wZf0wZf0wZf0wZf0wZf0wZf0w', 'doctor', 'doctor@example.com'),  -- Password: doc123
('patient1', '$2y$10$K.0n2fD8z4wZf0wZf0wZf0wZf0wZf0wZf0wZf0wZf0wZf0w', 'patient', 'patient@example.com');  -- Password: pat123

INSERT INTO patients (user_id, full_name, age, gender, address, phone) VALUES 
(3, 'John Doe', 30, 'male', '123 Main St', '123-456-7890');