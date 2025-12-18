CREATE DATABASE hotelo;

USE hotelo;

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  roomType VARCHAR(50),
  checkin DATE,
  checkout DATE,
  paymentMethod VARCHAR(50),
  bookingDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
