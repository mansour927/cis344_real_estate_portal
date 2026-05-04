-- =========================================================
-- Real Estate Agency Portal
-- Professor Yanilda Peralta Ramos — Spring 2026
-- =========================================================

CREATE DATABASE IF NOT EXISTS real_estate_portal_db;
USE real_estate_portal_db;

-- =========================================================
-- TABLES
-- =========================================================

-- A. Users Table
DROP TABLE IF EXISTS Favorites;
DROP TABLE IF EXISTS Inquiries;
DROP TABLE IF EXISTS Transactions;
DROP TABLE IF EXISTS Properties;
DROP TABLE IF EXISTS Users;

CREATE TABLE Users (
    userId       INT          NOT NULL UNIQUE AUTO_INCREMENT,
    userName     VARCHAR(50)  NOT NULL UNIQUE,
    contactInfo  VARCHAR(200),
    passwordHash VARCHAR(255) NOT NULL,
    userType     ENUM('agent', 'buyer', 'renter') NOT NULL,
    PRIMARY KEY (userId)
);

-- B. Properties Table
CREATE TABLE Properties (
    propertyId   INT           NOT NULL UNIQUE AUTO_INCREMENT,
    title        VARCHAR(100)  NOT NULL,
    propertyType VARCHAR(50)   NOT NULL,
    address      VARCHAR(200)  NOT NULL,
    city         VARCHAR(100)  NOT NULL,
    price        DECIMAL(12,2) NOT NULL,
    status       ENUM('available', 'sold', 'rented') NOT NULL DEFAULT 'available',
    agentId      INT           NOT NULL,
    image        VARCHAR(255)  DEFAULT '',
    PRIMARY KEY (propertyId),
    FOREIGN KEY (agentId) REFERENCES Users(userId)
);

-- C. Inquiries Table
CREATE TABLE Inquiries (
    inquiryId   INT          NOT NULL UNIQUE AUTO_INCREMENT,
    userId      INT          NOT NULL,
    propertyId  INT          NOT NULL,
    message     VARCHAR(255) NOT NULL,
    inquiryDate DATETIME     NOT NULL,
    PRIMARY KEY (inquiryId),
    FOREIGN KEY (userId)     REFERENCES Users(userId),
    FOREIGN KEY (propertyId) REFERENCES Properties(propertyId)
);

-- D. Transactions Table
CREATE TABLE Transactions (
    transactionId   INT           NOT NULL UNIQUE AUTO_INCREMENT,
    propertyId      INT           NOT NULL,
    userId          INT           NOT NULL,
    transactionType ENUM('sale', 'rental') NOT NULL,
    transactionDate DATETIME      NOT NULL,
    amount          DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (transactionId),
    FOREIGN KEY (propertyId) REFERENCES Properties(propertyId),
    FOREIGN KEY (userId)     REFERENCES Users(userId)
);

-- E. Favorites Table
CREATE TABLE Favorites (
    favoriteId  INT      NOT NULL UNIQUE AUTO_INCREMENT,
    userId      INT      NOT NULL,
    propertyId  INT      NOT NULL,
    savedDate   DATETIME NOT NULL,
    PRIMARY KEY (favoriteId),
    FOREIGN KEY (userId)     REFERENCES Users(userId),
    FOREIGN KEY (propertyId) REFERENCES Properties(propertyId)
);

-- =========================================================
-- VIEW: PropertyListingView
-- Purpose: Display combined property information
-- Shows: property title, type, city, price, status, agent name
-- =========================================================

CREATE OR REPLACE VIEW PropertyListingView AS
SELECT
    p.propertyId,
    p.title,
    p.propertyType,
    p.address,
    p.city,
    p.price,
    p.status,
    p.agentId,
    p.image,
    u.userName AS agentName
FROM Properties p
JOIN Users u ON p.agentId = u.userId;

-- =========================================================
-- STORED PROCEDURE: AddOrUpdateUser
-- Purpose: Add a new user or update an existing one
-- =========================================================

DROP PROCEDURE IF EXISTS AddOrUpdateUser;
DELIMITER //
CREATE PROCEDURE AddOrUpdateUser(
    IN p_userId      INT,
    IN p_userName    VARCHAR(50),
    IN p_contactInfo VARCHAR(200),
    IN p_passwordHash VARCHAR(255),
    IN p_userType    ENUM('agent', 'buyer', 'renter')
)
BEGIN
    IF p_userId IS NULL OR p_userId = 0 THEN
        -- Insert new user
        INSERT INTO Users (userName, contactInfo, passwordHash, userType)
        VALUES (p_userName, p_contactInfo, p_passwordHash, p_userType);
    ELSE
        -- Update existing user
        UPDATE Users SET
            userName     = p_userName,
            contactInfo  = p_contactInfo,
            passwordHash = p_passwordHash,
            userType     = p_userType
        WHERE userId = p_userId;
    END IF;
END //
DELIMITER ;

-- =========================================================
-- STORED PROCEDURE: ProcessTransaction
-- Purpose: Record a sale or rental and update property status
-- =========================================================

DROP PROCEDURE IF EXISTS ProcessTransaction;
DELIMITER //
CREATE PROCEDURE ProcessTransaction(
    IN p_propertyId      INT,
    IN p_userId          INT,
    IN p_transactionType ENUM('sale', 'rental'),
    IN p_amount          DECIMAL(12,2)
)
BEGIN
    -- Insert the transaction record
    INSERT INTO Transactions (propertyId, userId, transactionType, transactionDate, amount)
    VALUES (p_propertyId, p_userId, p_transactionType, NOW(), p_amount);

    -- Update property status
    IF p_transactionType = 'sale' THEN
        UPDATE Properties SET status = 'sold'   WHERE propertyId = p_propertyId;
    ELSE
        UPDATE Properties SET status = 'rented' WHERE propertyId = p_propertyId;
    END IF;
END //
DELIMITER ;

-- =========================================================
-- TRIGGER: AfterTransactionInsert
-- Purpose: Automatically update property status after insert
-- =========================================================

DROP TRIGGER IF EXISTS AfterTransactionInsert;
DELIMITER //
CREATE TRIGGER AfterTransactionInsert
AFTER INSERT ON Transactions
FOR EACH ROW
BEGIN
    IF NEW.transactionType = 'sale' THEN
        UPDATE Properties SET status = 'sold'   WHERE propertyId = NEW.propertyId;
    ELSEIF NEW.transactionType = 'rental' THEN
        UPDATE Properties SET status = 'rented' WHERE propertyId = NEW.propertyId;
    END IF;
END //
DELIMITER ;

-- =========================================================
-- DATA POPULATION (3+ entries per table)
-- Passwords are hashed with password_hash('password', PASSWORD_DEFAULT)
-- Demo login password for all accounts: password
-- =========================================================

INSERT INTO Users (userName, contactInfo, passwordHash, userType) VALUES
('agent_maria',  'maria@agency.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent'),
('buyer_james',  'james@email.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer'),
('renter_lisa',  'lisa@email.com',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'renter');

INSERT INTO Properties (title, propertyType, address, city, price, status, agentId) VALUES
('Sunny Villa',      'House',     '123 Maple St',   'Hartford',   350000.00, 'available', 1),
('Downtown Loft',    'Apartment', '456 Main Ave',   'New Haven',    1800.00, 'available', 1),
('Cozy Cottage',     'House',     '789 Oak Rd',     'Bridgeport', 220000.00, 'available', 1);

INSERT INTO Inquiries (userId, propertyId, message, inquiryDate) VALUES
(2, 1, 'Is this property still available for viewing?', NOW()),
(3, 2, 'Can I schedule a tour this weekend?',           NOW()),
(2, 3, 'What are the HOA fees for this property?',      NOW());

INSERT INTO Transactions (propertyId, userId, transactionType, transactionDate, amount) VALUES
(1, 2, 'sale',   NOW(), 350000.00),
(2, 3, 'rental', NOW(),   1800.00),
(3, 2, 'sale',   NOW(), 220000.00);

INSERT INTO Favorites (userId, propertyId, savedDate) VALUES
(2, 1, NOW()),
(3, 2, NOW()),
(2, 3, NOW());
