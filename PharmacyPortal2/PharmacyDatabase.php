<?php
/**
 * CIS 344 — Pharmacy Portal 2.0 (Completed classroom project)
 * Database access layer for the pharmacy portal.
 * Expected tables: Users, Medications, Prescriptions, Inventory, Sales.
 * Expected view: MedicationInventoryView.
 * Uses the schema from the project handout; no real patient information.
 */
class PharmacyDatabase
{
    private mysqli $connection;

    public function __construct()
    {
        // Set these environment variables, or replace the defaults locally.
        // Never commit real credentials to a public repository.
        $host = getenv('PHARMACY_DB_HOST') ?: 'localhost';
        $port = (int) (getenv('PHARMACY_DB_PORT') ?: 3306);
        $name = getenv('PHARMACY_DB_NAME') ?: 'pharmacy_portal_db';
        $user = getenv('PHARMACY_DB_USER') ?: 'root';
        $password = getenv('PHARMACY_DB_PASSWORD') ?: '';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->connection = new mysqli($host, $user, $password, $name, $port);
        $this->connection->set_charset('utf8mb4');
    }

    /** retrieve prescriptions and medication names with a JOIN. */
    public function getAllPrescriptions(): array
    {
        $sql = 'SELECT p.prescriptionId, p.userId, p.medicationId,
                       m.medicationName, p.prescribedDate,
                       p.dosageInstructions, p.quantity, p.refillCount
                FROM Prescriptions AS p
                INNER JOIN Medications AS m ON m.medicationId = p.medicationId
                ORDER BY p.prescribedDate DESC';
        return $this->connection->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** look up a patient safely using a prepared statement. */
    public function findPatientByUsername(string $userName): ?array
    {
        $stmt = $this->connection->prepare(
            "SELECT userId, userName, contactInfo, userType
             FROM Users WHERE userName = ? AND userType = 'patient'"
        );
        $stmt->bind_param('s', $userName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /** complete prescription creation. */

    public function addPrescription(
        string $patientUserName,
        int $medicationId,
        string $dosageInstructions,
        int $quantity
    ): int {

        $patientUserName = trim($patientUserName);
        $dosageInstructions = trim($dosageInstructions);

        // Validate input
        if ($quantity <= 0 || $medicationId <= 0) {
            throw new InvalidArgumentException(
                'Medication ID and quantity must be positive.'
            );
        }

        if ($patientUserName === '' || $dosageInstructions === '') {
            throw new InvalidArgumentException(
                'Patient username and dosage instructions are required.'
            );
        }

        // Find an existing patient
        $patient = $this->findPatientByUsername($patientUserName);

        if ($patient === null) {
            throw new InvalidArgumentException('Patient not found.');
        }

        $userId = (int) $patient['userId'];

        // Check that the medication exists
        $stmt = $this->connection->prepare(
            'SELECT medicationId FROM Medications
             WHERE medicationId = ?'
        );

        $stmt->bind_param('i', $medicationId);
        $stmt->execute();

        $medication = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$medication) {
            throw new InvalidArgumentException('Medication not found.');
        }

        // Insert the prescription safely
        $stmt = $this->connection->prepare(
            'INSERT INTO Prescriptions
            (userId, medicationId, prescribedDate,
             dosageInstructions, quantity, refillCount)
            VALUES (?, ?, CURDATE(), ?, ?, 0)'
        );

        $stmt->bind_param(
            'iisi',
            $userId,
            $medicationId,
            $dosageInstructions,
            $quantity
        );

        $stmt->execute();

        $prescriptionId = (int) $stmt->insert_id;

        $stmt->close();

        return $prescriptionId;
    }

    /** add a user, validating the user type and duplicates. */
    public function addUser(string $userName, string $contactInfo, string $userType): int
    {
        $userName = trim($userName);
        $contactInfo = trim($contactInfo);
        $userType = trim($userType);

        // Validate user type
        if (!in_array($userType, ['patient', 'pharmacist'], true)) {
            throw new InvalidArgumentException('Invalid user type.');
        }

        // Validate username
        if ($userName === '') {
            throw new InvalidArgumentException('Username is required.');
        }

        // Validate contact information
        if ($contactInfo === '') {
            throw new InvalidArgumentException('Contact information is required.');
        }

        // Check for duplicate usernames
        $stmt = $this->connection->prepare(
            'SELECT userId FROM Users WHERE userName = ?'
        );

        $stmt->bind_param('s', $userName);
        $stmt->execute();

        $existingUser = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($existingUser) {
            throw new InvalidArgumentException('Username already exists.');
        }

        // Insert the new user using a prepared statement
        $stmt = $this->connection->prepare(
            'INSERT INTO Users (userName, contactInfo, userType)
             VALUES (?, ?, ?)'
        );

        $stmt->bind_param('sss', $userName, $contactInfo, $userType);

        try {
            $stmt->execute();

            return (int) $stmt->insert_id;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                throw new InvalidArgumentException('Username already exists.');
            }

            throw $e;
        } finally {
            $stmt->close();
        }
    }

    /** query the required database view. */
    public function medicationInventory(): array
    {
        // Retrieve medication inventory from the database view
        $sql = 'SELECT * FROM MedicationInventoryView
                ORDER BY medicationId ASC';

        // Execute the query and return associative rows
        return $this->connection->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    /** patient-specific prescription history using JOINs. */
    public function getPatientPrescriptionHistory(int $patientId): array
    {
        // Validate patient ID
        if ($patientId <= 0) {
            throw new InvalidArgumentException('Invalid patient ID.');
        }

        // Retrieve prescription history with medication details
        $sql = "SELECT
                    p.prescriptionId,
                    p.userId,
                    u.userName,
                    p.medicationId,
                    m.medicationName,
                    m.dosage,
                    m.manufacturer,
                    p.prescribedDate,
                    p.dosageInstructions,
                    p.quantity,
                    p.refillCount
                FROM Prescriptions p
                INNER JOIN Users u
                    ON p.userId = u.userId
                INNER JOIN Medications m
                    ON p.medicationId = m.medicationId
                WHERE p.userId = ?
                    AND u.userType = 'patient'
                ORDER BY p.prescribedDate DESC,
                         p.prescriptionId DESC";

        // Execute using a prepared statement
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param('i', $patientId);
        $stmt->execute();

        // Return associative rows
        $history = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $history;
    }

    /** low-stock report with a configurable threshold. */
    public function getLowStockMedications(int $threshold): array
    {
        // Validate the threshold
        if ($threshold < 0) {
            throw new InvalidArgumentException(
                'Threshold cannot be negative.'
            );
        }

        // Retrieve medications with low inventory
        $sql = 'SELECT
                    m.medicationId,
                    m.medicationName,
                    m.dosage,
                    m.manufacturer,
                    i.quantityAvailable
                FROM Medications m
                INNER JOIN Inventory i
                    ON m.medicationId = i.medicationId
                WHERE i.quantityAvailable <= ?
                ORDER BY i.quantityAvailable ASC,
                         m.medicationId ASC';

        // Execute using a prepared statement
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param('i', $threshold);
        $stmt->execute();

        // Return associative rows
        $medications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $medications;
    }

    
    /** call a transactional MySQL ProcessSale procedure. */
    public function processSale(int $prescriptionId, int $quantitySold): void
    {
        // Validate prescription ID
        if ($prescriptionId <= 0) {
            throw new InvalidArgumentException(
                'Prescription ID must be positive.'
            );
        }

        // Validate quantity sold
        if ($quantitySold <= 0) {
            throw new InvalidArgumentException(
                'Quantity sold must be positive.'
            );
        }

        // Call the transactional stored procedure
        $stmt = $this->connection->prepare(
            'CALL ProcessSale(?, ?)'
        );

        $stmt->bind_param('ii', $prescriptionId, $quantitySold);

        try {
            $stmt->execute();

        } catch (mysqli_sql_exception $e) {

            // Handle expected stored procedure errors
            if ($e->getCode() === 1644) {
                throw new InvalidArgumentException(
                    $e->getMessage()
                );
            }

            // Handle unexpected database errors safely
            error_log($e->getMessage());

            throw new RuntimeException(
                'Unable to process the sale. Please try again.'
            );

        } finally {
            $stmt->close();
        }
    }

}
