
CREATE DATABASE IF NOT EXISTS pharmacy_portal_db;

USE pharmacy_portal_db;

-- Users Table
CREATE TABLE Users (
    userId INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(100) NOT NULL UNIQUE,
    contactInfo VARCHAR(255) NOT NULL,
    userType ENUM('patient', 'pharmacist') NOT NULL
) ENGINE=InnoDB;

-- Medications Table
CREATE TABLE Medications (
    medicationId INT AUTO_INCREMENT PRIMARY KEY,
    medicationName VARCHAR(100) NOT NULL,
    dosage VARCHAR(50) NOT NULL,
    manufacturer VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    CHECK (price >= 0)
) ENGINE=InnoDB;

-- Prescriptions Table
CREATE TABLE Prescriptions (
    prescriptionId INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL,
    medicationId INT NOT NULL,
    prescribedDate DATE NOT NULL,
    dosageInstructions VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    refillCount INT NOT NULL DEFAULT 0,
    FOREIGN KEY (userId) REFERENCES Users(userId),
    FOREIGN KEY (medicationId)
        REFERENCES Medications(medicationId),
    CHECK (quantity > 0),
    CHECK (refillCount >= 0)
) ENGINE=InnoDB;

-- Inventory Table
CREATE TABLE Inventory (
    inventoryId INT AUTO_INCREMENT PRIMARY KEY,
    medicationId INT NOT NULL UNIQUE,
    quantityAvailable INT NOT NULL DEFAULT 0,
    lastUpdated TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (medicationId)
        REFERENCES Medications(medicationId),
    CHECK (quantityAvailable >= 0)
) ENGINE=InnoDB;

-- Sales Table
CREATE TABLE Sales (
    saleId INT AUTO_INCREMENT PRIMARY KEY,
    prescriptionId INT NOT NULL,
    saleDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    quantitySold INT NOT NULL,
    saleAmount DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (prescriptionId)
        REFERENCES Prescriptions(prescriptionId),
    CHECK (quantitySold > 0),
    CHECK (saleAmount >= 0)
) ENGINE=InnoDB;
