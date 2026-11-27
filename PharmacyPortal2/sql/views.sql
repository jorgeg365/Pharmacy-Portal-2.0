
USE pharmacy_portal_db;

-- View 1: Medication Inventory
CREATE OR REPLACE VIEW MedicationInventoryView AS
SELECT
    m.medicationId,
    m.medicationName,
    m.dosage,
    m.manufacturer,
    i.quantityAvailable
FROM Medications m
INNER JOIN Inventory i
    ON m.medicationId = i.medicationId;


-- View 2: Patient Prescription Summary
CREATE OR REPLACE VIEW PatientPrescriptionSummaryView AS
SELECT
    u.userName,
    m.medicationName,
    p.prescribedDate,
    p.quantity,
    p.refillCount
FROM Prescriptions p
INNER JOIN Users u
    ON p.userId = u.userId
INNER JOIN Medications m
    ON p.medicationId = m.medicationId
WHERE u.userType = 'patient';
