CREATE DATABASE IF NOT EXISTS edusource
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE edusource;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','admin')
    NOT NULL DEFAULT 'customer'
);

CREATE TABLE IF NOT EXISTS resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    file_name VARCHAR(150) NOT NULL
);

CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plan VARCHAR(30) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    expires_at DATETIME NOT NULL,
    FOREIGN KEY(user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    message TEXT NOT NULL
);

INSERT INTO resources
(title, category, description, file_name)
VALUES

('Fractions practice',
 'Mathematics',
 'Review equivalent fractions.',
 'mathematics.txt'),

('States of matter',
 'Science',
 'Learn about solids, liquids and gases.',
 'science.txt'),

('Parts of speech',
 'English Language',
 'Practice nouns, verbs and adjectives.',
 'english.txt'),

('Jamaican communities',
 'Social Studies',
 'Explore community roles.',
 'social.txt'),

('Computer basics',
 'Information Technology',
 'Identify computer hardware and software.',
 'it.txt'),

('Healthy habits',
 'Integrated Studies',
 'Discuss daily healthy habits.',
 'integrated.txt');
