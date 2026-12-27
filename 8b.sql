CREATE DATABASE students;
USE students;
CREATE TABLE students (
  id INT PRIMARY KEY, name VARCHAR(60), usn VARCHAR(20),
  branch VARCHAR(20), email VARCHAR(100), address VARCHAR(120)
);
INSERT INTO students VALUES
  (1,'Ravi','U01','CSE','r@example.org','Mysuru'),
  (2,'zoya','U02','ECE','z@example.org','Delhi'),
  (3,'Asha','U03','ISE','a@example.org','Pune');
