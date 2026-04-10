CREATE DATABASE IF NOT EXISTS event_management;
USE event_management;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('user', 'manager') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS event_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_path VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_type_id INT NOT NULL,
    event_date DATE NOT NULL,
    venue TEXT NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_type_id) REFERENCES event_types(id) ON DELETE CASCADE
);

-- Insert 10 Event Types with Prices
INSERT INTO event_types (name, description, price, image_path) VALUES
('Birthday Event', 'Celebrate another year of life with a spectacular party tailored to your style.', 500.00, 'birthday.jpg'),
('Wedding Event', 'Turning your dream wedding into a beautiful reality with seamless planning.', 5000.00, 'wedding.jpg'),
('Baby Shower', 'Welcoming the new arrival with a charming and memorable celebration.', 800.00, 'babyshower.jpg'),
('Ear Ceremony', 'Traditional ear piercing ceremony managed with care and cultural respect.', 300.00, 'ear_ceremony.jpg'),
('Home Ceremony', 'Celebrate your new home with a warm and inviting housewarming event.', 450.00, 'housewarming.jpg'),
('Engagement Party', 'Toast to your future together with an elegant engagement celebration.', 2500.00, 'engagement.jpg'),
('Corporate Event', 'Professional planning for conferences, seminars, and corporate galas.', 3500.00, 'corporate.jpg'),
('Anniversary', 'Celebrate years of love and partnership with a romantic anniversary event.', 1200.00, 'anniversary.jpg'),
('Graduation Party', 'Honor the achievement with a fun and rewarding graduation bash.', 1000.00, 'graduation.jpg'),
('Retirement Party', 'Celebrate a lifetime of work with a grand farewell and new beginning.', 1500.00, 'retirement.jpg');
