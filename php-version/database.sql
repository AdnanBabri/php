-- Create the database
CREATE DATABASE IF NOT EXISTS student_connect_portal;
USE student_connect_portal;

-- Users table (for login)
CREATE TABLE IF NOT EXISTS users (
  id VARCHAR(36) PRIMARY KEY DEFAULT (UUID()),
  username VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Students table (profile information)
CREATE TABLE IF NOT EXISTS students (
  id VARCHAR(36) PRIMARY KEY DEFAULT (UUID()),
  user_id VARCHAR(36) NOT NULL UNIQUE,
  registration_number VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL,
  father_name VARCHAR(255),
  mother_name VARCHAR(255),
  date_of_birth DATE,
  gender VARCHAR(20),
  category VARCHAR(20),
  blood_group VARCHAR(10),
  phone VARCHAR(20),
  address TEXT,
  photo LONGBLOB,
  programme VARCHAR(255),
  department VARCHAR(255),
  semester VARCHAR(20),
  batch VARCHAR(50),
  enrollment_year INT,
  roll_number VARCHAR(50),
  cgpa DECIMAL(3,2),
  attendance VARCHAR(10),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Student subjects table
CREATE TABLE IF NOT EXISTS student_subjects (
  id VARCHAR(36) PRIMARY KEY DEFAULT (UUID()),
  student_id VARCHAR(36) NOT NULL,
  subject_name VARCHAR(255) NOT NULL,
  subject_code VARCHAR(50),
  credits INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT INTO users (username, password, email) VALUES 
('ishfaq.wani', SHA2('password123', 256), 'ishfaq.wani@student.cusrinagar.edu.in');

INSERT INTO students (user_id, registration_number, name, father_name, mother_name, date_of_birth, gender, category, blood_group, phone, address, programme, department, semester, batch, enrollment_year, roll_number, cgpa, attendance)
SELECT id, 'cus-23-aaa-10508', 'Ishfaq Ahmed Wani', 'Ghulam Nabi Wani', 'Dilshada Bano', '2006-03-01', 'Male', 'RBA', 'O+', '+91 7006123456', 'Bemina Housing Colony, Sector 1, Srinagar, J&K - 190018', 'Bachelor of Science (General)', 'Department of Botany', '1st Semester', '2023-2027', 2023, 'BEM-BOT-23-012', 7.82, '92%'
FROM users WHERE username = 'ishfaq.wani';

INSERT INTO student_subjects (student_id, subject_name, subject_code, credits)
SELECT id, 'Botany (Major)', 'BOT-101', 6 FROM students WHERE registration_number = 'cus-23-aaa-10508'
UNION ALL
SELECT id, 'Chemistry (Minor)', 'CHM-101', 4 FROM students WHERE registration_number = 'cus-23-aaa-10508'
UNION ALL
SELECT id, 'Zoology (Multidisciplinary)', 'ZOO-101', 4 FROM students WHERE registration_number = 'cus-23-aaa-10508'
UNION ALL
SELECT id, 'Environmental Science', 'EVS-101', 2 FROM students WHERE registration_number = 'cus-23-aaa-10508'
UNION ALL
SELECT id, 'Value Education', 'VAL-101', 2 FROM students WHERE registration_number = 'cus-23-aaa-10508';
