CREATE DATABASE IF NOT EXISTS taste_of_home;
USE taste_of_home;

-- Users table for Register and Login
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Feedback table for Customer Feedback section
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table structure for table `blogs`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    snippet TEXT NOT NULL,
    content TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample blog posts
INSERT INTO blogs (title, snippet, content, image_url) VALUES
('Why Cooking at Home Boosts Daily Wellness', 
 'Discover how meal prepping simple recipes improves daily energy and promotes healthy living.',
 'Cooking at home does far more than just satisfy hunger—it puts you in complete control of your physical and mental well-being. When you meal prep simple, wholesome recipes using fresh ingredients, you eliminate the hidden sugars, excessive sodium, and processed oils often packed into takeout. Taking a couple of hours each week to plan and prep your meals creates a seamless routine that stabilizes your daily energy levels, reduces stress during busy weeknights, and fosters a deeper, healthier relationship with the food on your plate.',
 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=600&q=80'),

('5 Secrets to Perfect Fluffy Pancakes', 
 'Learn the exact ratio and griddle temperature needed for restaurant-quality pancakes at home.',
 'Achieving stack-worthy, restaurant-quality fluffy pancakes at home comes down to precise science and a bit of patience. The ultimate secret lies in maintaining the ideal 1:1 liquid-to-dry ratio and using a gentle hand—overmixing the batter activates gluten and results in flat, rubbery cakes instead of light, airy ones. Cook them on a griddle preheated to exactly 375°F (190°C), let the batter rest for 10 minutes before pouring, and wait until the surface bubbles pop before flipping to guarantee a pillowy texture and golden-brown finish every single time.',
 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=600&q=80');

-- Insert Sample Blog Posts
-- INSERT INTO blogs (title, snippet, image_url) VALUES
--('5 Secrets to Perfect Fluffy Pancakes', 'Learn the exact ratio and griddle temperature needed for restaurant-quality pancakes at home.', 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=600&q=80'),
--('Why Cooking at Home Boosts Daily Wellness', 'Discover how meal prepping simple recipes improves daily energy and promotes healthy living.', 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=600&q=80');