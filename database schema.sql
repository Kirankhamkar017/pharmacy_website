CREATE DATABASE user_registration;

USE user_registration;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
select * from users;

CREATE TABLE medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,     -- Unique ID for each medicine
    name VARCHAR(255) NOT NULL,             -- Name of the medicine
    price DECIMAL(10, 2) NOT NULL,          -- Price of the medicine
    quantity INT NOT NULL,                 -- Available quantity in stock
    description TEXT,                       -- Optional description of the medicine
    image VARCHAR(255)                      -- Image path for the medicine
);

CREATE TABLE purchased_medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,     -- Unique ID for each purchase record
    user_id INT NOT NULL,                  -- User ID (foreign key, you should have a users table)
    medicine_id INT NOT NULL,              -- Foreign key linking to the medicines table
    quantity INT NOT NULL,                 -- Quantity of medicine purchased
    total_price DECIMAL(10, 2) NOT NULL,   -- Total price for the purchase (quantity * price)
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Timestamp for when the purchase was made
    FOREIGN KEY (medicine_id) REFERENCES medicines(id),  -- Foreign key constraint
    FOREIGN KEY (user_id) REFERENCES users(id)           -- Foreign key constraint (assuming you have a users table)
);

select * from medicines;
select * from purchased_medicines;

-- Insert data into medicines table
INSERT INTO medicines (name, price, quantity) VALUES
('Aspirin', 300.00, 100),
('Ibuprofen', 450.00, 50),
('Acetaminophen', 240.50, 120),
('Amoxicillin', 600.00, 80),
('Lisinopril', 480.00, 75),
('Metformin', 360.00, 150),
('Simvastatin', 300.00, 60),
('Omeprazole', 480.00, 110),
('Levothyroxine', 300.00, 90),
('Atorvastatin', 546.00, 130);
