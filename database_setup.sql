<<<<<<< HEAD
-- RMMC Library Management System Database Setup
-- Run this in phpMyAdmin to create the database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS rmmc_library;
USE rmmc_library;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'librarian', 'student', 'faculty', 'staff') DEFAULT 'student',
    membership_type ENUM('basic', 'premium', 'vip') DEFAULT 'basic',
    membership_expiry DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Books table
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) UNIQUE,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    publisher VARCHAR(255),
    publication_year YEAR,
    category VARCHAR(100),
    description TEXT,
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    location VARCHAR(100),
    cover_image VARCHAR(255),
    qr_code VARCHAR(255) UNIQUE,
    barcode VARCHAR(50) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Borrowing records table
CREATE TABLE borrowing_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue', 'renewed') DEFAULT 'borrowed',
    renewal_count INT DEFAULT 0,
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Messages table
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    recipient_id INT NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    message_type ENUM('general', 'book_reminder', 'overdue_notice', 'system', 'chat') DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recipient_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Conversations table for chat functionality
CREATE TABLE conversations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user1_id INT NOT NULL,
    user2_id INT NOT NULL,
    last_message_id INT NULL,
    last_message_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user1_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user2_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (last_message_id) REFERENCES messages(id) ON DELETE SET NULL,
    UNIQUE KEY unique_conversation (user1_id, user2_id)
);

-- Video calls table
CREATE TABLE video_calls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    caller_id INT NOT NULL,
    receiver_id INT NOT NULL,
    call_status ENUM('initiated', 'ringing', 'answered', 'ended', 'missed') DEFAULT 'initiated',
    call_started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    call_ended_at TIMESTAMP NULL,
    duration_seconds INT DEFAULT 0,
    call_room_id VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (caller_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User online status table
CREATE TABLE user_status (
    user_id INT PRIMARY KEY,
    is_online BOOLEAN DEFAULT FALSE,
    last_seen TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status_message VARCHAR(255) DEFAULT 'Available',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Book reservations table
CREATE TABLE book_reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    reservation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'available', 'cancelled', 'expired') DEFAULT 'pending',
    expiry_date TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Fines table
CREATE TABLE fines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    borrowing_record_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    reason VARCHAR(255),
    status ENUM('pending', 'paid', 'waived') DEFAULT 'pending',
    paid_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (borrowing_record_id) REFERENCES borrowing_records(id) ON DELETE CASCADE
);

-- Insert sample admin user
INSERT INTO users (username, email, password, fullname, role, membership_type) VALUES
('admin', 'admin@rmmc.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', 'vip'),
('librarian1', 'librarian@rmmc.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Librarian', 'librarian', 'premium'),
('student1', 'student@rmmc.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Student', 'student', 'basic');

-- Insert sample books
INSERT INTO books (isbn, title, author, publisher, publication_year, category, total_copies, available_copies, description) VALUES
('978-0-7432-7356-5', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Scribner', 1925, 'Fiction', 3, 3, 'A classic American novel about the Jazz Age'),
('978-0-06-112008-4', 'To Kill a Mockingbird', 'Harper Lee', 'J.B. Lippincott & Co.', 1960, 'Fiction', 2, 1, 'A story of racial injustice and childhood innocence'),
('978-0-553-10953-5', 'A Brief History of Time', 'Stephen Hawking', 'Bantam Books', 1988, 'Science', 2, 2, 'A popular science book about cosmology'),
('978-0-06-231609-7', 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Harper', 2014, 'History', 2, 2, 'An exploration of how Homo sapiens came to dominate the world'),
('978-0-321-75104-1', 'The Art of Computer Programming', 'Donald Knuth', 'Addison-Wesley', 1968, 'Technology', 1, 0, 'A comprehensive monograph on computer programming'),
('978-0-374-27563-1', 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Farrar, Straus and Giroux', 2011, 'Psychology', 2, 2, 'A book about the two systems of thinking'),
('978-0-13-468599-1', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 'Technology', 3, 3, 'A handbook of agile software craftsmanship'),
('978-0-13-235088-4', 'Clean Architecture', 'Robert C. Martin', 'Prentice Hall', 2017, 'Technology', 2, 2, 'A craftsman''s guide to software structure and design'),
('978-0-262-03384-8', 'Introduction to Algorithms', 'Thomas H. Cormen', 'MIT Press', 2009, 'Technology', 2, 2, 'A comprehensive textbook on computer algorithms'),
('978-0-201-89683-1', 'Structure and Interpretation of Computer Programs', 'Harold Abelson', 'MIT Press', 1996, 'Technology', 1, 1, 'A computer science textbook using Scheme');

-- Insert sample borrowing records
INSERT INTO borrowing_records (user_id, book_id, borrow_date, due_date, status) VALUES
(3, 2, '2023-10-01', '2023-10-15', 'borrowed'),
(3, 5, '2023-10-10', '2023-10-24', 'returned'),
(3, 1, '2023-10-18', '2023-11-01', 'borrowed');

-- Insert sample messages
INSERT INTO messages (sender_id, recipient_id, subject, message, message_type) VALUES
(1, 3, 'Welcome to RMMC Library', 'Welcome to our library management system! Feel free to explore our collection.', 'general'),
(2, 3, 'Book Return Reminder', 'Your book "To Kill a Mockingbird" is due tomorrow. Please return it on time.', 'book_reminder'),
(1, 3, 'New Arrivals', 'We have added new books to our collection. Check them out in the Books section!', 'system');

-- Create indexes for better performance
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_books_title ON books(title);
CREATE INDEX idx_books_author ON books(author);
CREATE INDEX idx_books_category ON books(category);
CREATE INDEX idx_borrowing_user ON borrowing_records(user_id);
CREATE INDEX idx_borrowing_book ON borrowing_records(book_id);
CREATE INDEX idx_borrowing_status ON borrowing_records(status);
CREATE INDEX idx_messages_recipient ON messages(recipient_id);
CREATE INDEX idx_messages_sender ON messages(sender_id);
CREATE INDEX idx_messages_conversation ON messages(sender_id, recipient_id);
CREATE INDEX idx_conversations_users ON conversations(user1_id, user2_id);
CREATE INDEX idx_conversations_last_message ON conversations(last_message_at);
CREATE INDEX idx_video_calls_users ON video_calls(caller_id, receiver_id);
CREATE INDEX idx_video_calls_room ON video_calls(call_room_id);
CREATE INDEX idx_user_status_online ON user_status(is_online);
=======
-- RMMC Library Management System Database Setup
-- Run this in phpMyAdmin to create the database and tables

-- Create database
CREATE DATABASE IF NOT EXISTS rmmc_library;
USE rmmc_library;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'librarian', 'student', 'faculty', 'staff') DEFAULT 'student',
    membership_type ENUM('basic', 'premium', 'vip') DEFAULT 'basic',
    membership_expiry DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Books table
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) UNIQUE,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    publisher VARCHAR(255),
    publication_year YEAR,
    category VARCHAR(100),
    description TEXT,
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    location VARCHAR(100),
    cover_image VARCHAR(255),
    qr_code VARCHAR(255) UNIQUE,
    barcode VARCHAR(50) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Borrowing records table
CREATE TABLE borrowing_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue', 'renewed') DEFAULT 'borrowed',
    renewal_count INT DEFAULT 0,
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Messages table
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    recipient_id INT NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    message_type ENUM('general', 'book_reminder', 'overdue_notice', 'system', 'chat') DEFAULT 'general',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recipient_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Conversations table for chat functionality
CREATE TABLE conversations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user1_id INT NOT NULL,
    user2_id INT NOT NULL,
    last_message_id INT NULL,
    last_message_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user1_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user2_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (last_message_id) REFERENCES messages(id) ON DELETE SET NULL,
    UNIQUE KEY unique_conversation (user1_id, user2_id)
);

-- Video calls table
CREATE TABLE video_calls (
    id INT AUTO_INCREMENT PRIMARY KEY,
    caller_id INT NOT NULL,
    receiver_id INT NOT NULL,
    call_status ENUM('initiated', 'ringing', 'answered', 'ended', 'missed') DEFAULT 'initiated',
    call_started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    call_ended_at TIMESTAMP NULL,
    duration_seconds INT DEFAULT 0,
    call_room_id VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (caller_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User online status table
CREATE TABLE user_status (
    user_id INT PRIMARY KEY,
    is_online BOOLEAN DEFAULT FALSE,
    last_seen TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status_message VARCHAR(255) DEFAULT 'Available',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Book reservations table
CREATE TABLE book_reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    reservation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'available', 'cancelled', 'expired') DEFAULT 'pending',
    expiry_date TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Fines table
CREATE TABLE fines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    borrowing_record_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    reason VARCHAR(255),
    status ENUM('pending', 'paid', 'waived') DEFAULT 'pending',
    paid_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (borrowing_record_id) REFERENCES borrowing_records(id) ON DELETE CASCADE
);

-- Insert sample admin user
INSERT INTO users (username, email, password, fullname, role, membership_type) VALUES
('admin', 'admin@rmmc.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', 'vip'),
('librarian1', 'librarian@rmmc.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Librarian', 'librarian', 'premium'),
('student1', 'student@rmmc.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Student', 'student', 'basic');

-- Insert sample books
INSERT INTO books (isbn, title, author, publisher, publication_year, category, total_copies, available_copies, description) VALUES
('978-0-7432-7356-5', 'The Great Gatsby', 'F. Scott Fitzgerald', 'Scribner', 1925, 'Fiction', 3, 3, 'A classic American novel about the Jazz Age'),
('978-0-06-112008-4', 'To Kill a Mockingbird', 'Harper Lee', 'J.B. Lippincott & Co.', 1960, 'Fiction', 2, 1, 'A story of racial injustice and childhood innocence'),
('978-0-553-10953-5', 'A Brief History of Time', 'Stephen Hawking', 'Bantam Books', 1988, 'Science', 2, 2, 'A popular science book about cosmology'),
('978-0-06-231609-7', 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'Harper', 2014, 'History', 2, 2, 'An exploration of how Homo sapiens came to dominate the world'),
('978-0-321-75104-1', 'The Art of Computer Programming', 'Donald Knuth', 'Addison-Wesley', 1968, 'Technology', 1, 0, 'A comprehensive monograph on computer programming'),
('978-0-374-27563-1', 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Farrar, Straus and Giroux', 2011, 'Psychology', 2, 2, 'A book about the two systems of thinking'),
('978-0-13-468599-1', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, 'Technology', 3, 3, 'A handbook of agile software craftsmanship'),
('978-0-13-235088-4', 'Clean Architecture', 'Robert C. Martin', 'Prentice Hall', 2017, 'Technology', 2, 2, 'A craftsman''s guide to software structure and design'),
('978-0-262-03384-8', 'Introduction to Algorithms', 'Thomas H. Cormen', 'MIT Press', 2009, 'Technology', 2, 2, 'A comprehensive textbook on computer algorithms'),
('978-0-201-89683-1', 'Structure and Interpretation of Computer Programs', 'Harold Abelson', 'MIT Press', 1996, 'Technology', 1, 1, 'A computer science textbook using Scheme');

-- Insert sample borrowing records
INSERT INTO borrowing_records (user_id, book_id, borrow_date, due_date, status) VALUES
(3, 2, '2023-10-01', '2023-10-15', 'borrowed'),
(3, 5, '2023-10-10', '2023-10-24', 'returned'),
(3, 1, '2023-10-18', '2023-11-01', 'borrowed');

-- Insert sample messages
INSERT INTO messages (sender_id, recipient_id, subject, message, message_type) VALUES
(1, 3, 'Welcome to RMMC Library', 'Welcome to our library management system! Feel free to explore our collection.', 'general'),
(2, 3, 'Book Return Reminder', 'Your book "To Kill a Mockingbird" is due tomorrow. Please return it on time.', 'book_reminder'),
(1, 3, 'New Arrivals', 'We have added new books to our collection. Check them out in the Books section!', 'system');

-- Create indexes for better performance
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_books_title ON books(title);
CREATE INDEX idx_books_author ON books(author);
CREATE INDEX idx_books_category ON books(category);
CREATE INDEX idx_borrowing_user ON borrowing_records(user_id);
CREATE INDEX idx_borrowing_book ON borrowing_records(book_id);
CREATE INDEX idx_borrowing_status ON borrowing_records(status);
CREATE INDEX idx_messages_recipient ON messages(recipient_id);
CREATE INDEX idx_messages_sender ON messages(sender_id);
CREATE INDEX idx_messages_conversation ON messages(sender_id, recipient_id);
CREATE INDEX idx_conversations_users ON conversations(user1_id, user2_id);
CREATE INDEX idx_conversations_last_message ON conversations(last_message_at);
CREATE INDEX idx_video_calls_users ON video_calls(caller_id, receiver_id);
CREATE INDEX idx_video_calls_room ON video_calls(call_room_id);
CREATE INDEX idx_user_status_online ON user_status(is_online);
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
