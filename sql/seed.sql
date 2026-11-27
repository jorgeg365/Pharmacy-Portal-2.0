
USE pharmacy_portal_db;

-- Fictional Users
INSERT INTO Users (userName, contactInfo, userType)
VALUES
    ('alex_patient', 'alex@example.com', 'patient'),
    ('sarah_patient', 'sarah@example.com', 'patient'),
    ('james_patient', 'james@example.com', 'patient'),
    ('morgan_pharmacist', 'morgan@example.com', 'pharmacist');

-- Medications
INSERT INTO Medications
    (medicationName, dosage, manufacturer, price)
VALUES
    ('Amoxicillin', '500 mg', 'Demo Pharma', 2.50),
    ('Ibuprofen', '200 mg', 'Sample Health', 1.25),
    ('Metformin', '500 mg', 'Example Pharmaceuticals', 3.00);

-- Prescriptions
INSERT INTO Prescriptions
    (userId, medicationId, prescribedDate,
     dosageInstructions, quantity, refillCount)
VALUES
    (1, 1, '2026-11-20', 'Demo instructions A', 30, 0),
    (2, 2, '2026-11-21', 'Demo instructions B', 20, 1),
    (3, 3, '2026-11-22', 'Demo instructions C', 60, 2);

-- Inventory
INSERT INTO Inventory
    (medicationId, quantityAvailable)
VALUES
    (1, 100),
    (2, 50),
    (3, 5);

-- Historical Sales
INSERT INTO Sales
    (prescriptionId, saleDate, quantitySold, saleAmount)
VALUES
    (1, '2026-11-20 10:00:00', 10, 25.00),
    (2, '2026-11-21 11:00:00', 5, 6.25),
    (3, '2026-11-22 12:00:00', 5, 15.00);
