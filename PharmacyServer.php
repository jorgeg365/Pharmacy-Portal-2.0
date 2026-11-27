<?php
/**
 * CIS 344 — Pharmacy Portal 2.0 (Completed classroom project)
 * Controller and request routing layer.
 * Templates are located in the templates directory.
 */
require_once __DIR__ . '/PharmacyDatabase.php';

class PharmacyPortal
{
    private PharmacyDatabase $db;

    public function __construct()
    {
        $this->db = new PharmacyDatabase();
    }

    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'home';
        try {
            switch ($action) {
                case 'addPrescription':
                    $this->addPrescription();
                    break;
                case 'viewPrescription':
                    $this->viewPrescriptions();
                    break;
                case 'viewInventory':
                    $this->viewInventory();
                    break;
                case 'addUser':
                    $this->addUser();
                    break;
                case 'patientHistory':
                    $this->patientHistory();
                    break;
                case 'lowStock':
                    $this->lowStock();
                    break;
                case 'processSale':
                    $this->processSale();
                    break;
                default:
                    $this->home();
            }
        } catch (Throwable $error) {
            // Log unexpected errors without exposing database details.
            http_response_code(500);
            error_log($error->getMessage());
            echo 'Unable to complete the request. Check the application log.';
        }
    }

    /** include the homepage template. */
    private function home(): void
    {
        include __DIR__ . '/templates/home.php';
    }

    /** call a DB method and pass rows to a template. */
    private function viewPrescriptions(): void
    {
        $prescriptions = $this->db->getAllPrescriptions();
        include __DIR__ . '/templates/viewPrescription.php';
    }

    /** Handle prescription creation. */
    private function addPrescription(): void
    {
        $error = '';
        $patientUserName = '';
        $medicationId = '';
        $instructions = '';
        $quantity = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $patientUserName = trim((string) filter_input(
                INPUT_POST, 'patient_username'
            ));

            $medicationId = filter_input(
                INPUT_POST, 'medication_id', FILTER_VALIDATE_INT
            );

            $quantity = filter_input(
                INPUT_POST, 'quantity', FILTER_VALIDATE_INT
            );

            $instructions = trim((string) filter_input(
                INPUT_POST, 'dosage_instructions'
            ));

            try {
                // Validate patient username
                if ($patientUserName === '') {
                    throw new InvalidArgumentException(
                        'Patient username is required.'
                    );
                }

                // Validate medication ID
                if ($medicationId === false ||
                    $medicationId === null ||
                    $medicationId <= 0) {

                    throw new InvalidArgumentException(
                        'Please enter a valid medication ID.'
                    );
                }

                // Validate quantity
                if ($quantity === false ||
                    $quantity === null ||
                    $quantity <= 0) {

                    throw new InvalidArgumentException(
                        'Quantity must be positive.'
                    );
                }

                // Validate dosage instructions
                if ($instructions === '') {
                    throw new InvalidArgumentException(
                        'Dosage instructions are required.'
                    );
                }

                // Create prescription
                $this->db->addPrescription(
                    $patientUserName,
                    $medicationId,
                    $instructions,
                    $quantity
                );

                // Redirect after successful insertion
                header('Location: index.php?action=viewPrescription');
                exit;

            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();

            } catch (Throwable $e) {
                error_log($e->getMessage());
                $error = 'Unable to add prescription. Please try again.';
            }
        }

        include __DIR__ . '/templates/addPrescription.php';
    }

    /** Display medication inventory. */
    private function viewInventory(): void
    {
        $inventory = $this->db->medicationInventory();

        include __DIR__ . '/templates/viewInventory.php';
    }

    /** Handle user registration. */
    private function addUser(): void
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $userName = trim((string) filter_input(INPUT_POST, 'userName'));
            $contactInfo = trim((string) filter_input(INPUT_POST, 'contactInfo'));
            $userType = trim((string) filter_input(INPUT_POST, 'userType'));

            try {
                // Register the new user
                $this->db->addUser(
                    $userName,
                    $contactInfo,
                    $userType
                );

                // Redirect after successful registration
                header('Location: index.php?action=addUser&success=1');
                exit;

            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();

            } catch (Throwable $e) {
                error_log($e->getMessage());
                $error = 'Unable to add user. Please try again.';
            }
        }

        include __DIR__ . '/templates/addUser.php';
    }

    /** Display a patient's prescription history. */
    private function patientHistory(): void
    {
        $error = '';
        $history = [];
        $searched = false;
        $patientId = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $searched = true;
            $patientId = filter_input(
                INPUT_POST,
                'patientId',
                FILTER_VALIDATE_INT
            );

            try {
                // Validate patient ID
                if ($patientId === false ||
                    $patientId === null ||
                    $patientId <= 0) {

                    throw new InvalidArgumentException(
                        'Please enter a valid patient ID.'
                    );
                }

                // Retrieve patient prescription history
                $history = $this->db
                    ->getPatientPrescriptionHistory($patientId);

            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();

            } catch (Throwable $e) {
                error_log($e->getMessage());
                $error = 'Unable to retrieve patient history.';
            }
        }

        include __DIR__ . '/templates/patientHistory.php';
    }

    /** Display medications with low inventory. */
    private function lowStock(): void
    {
        $error = '';
        $medications = [];
        $searched = false;
        $threshold = 10;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $searched = true;

            $threshold = filter_input(
                INPUT_POST,
                'threshold',
                FILTER_VALIDATE_INT
            );

            try {
                // Validate the inventory threshold
                if ($threshold === false ||
                    $threshold === null ||
                    $threshold < 0) {

                    throw new InvalidArgumentException(
                        'Please enter a nonnegative threshold.'
                    );
                }

                // Retrieve low-stock medications
                $medications = $this->db
                    ->getLowStockMedications($threshold);

            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();

            } catch (Throwable $e) {
                error_log($e->getMessage());
                $error = 'Unable to retrieve low-stock medications.';
            }
        }

        include __DIR__ . '/templates/lowStock.php';
    }

    /** Handle medication sales using a database transaction. */
    private function processSale(): void
    {
        $error = '';
        $prescriptionId = '';
        $quantitySold = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $prescriptionId = filter_input(
                INPUT_POST,
                'prescriptionId',
                FILTER_VALIDATE_INT
            );

            $quantitySold = filter_input(
                INPUT_POST,
                'quantitySold',
                FILTER_VALIDATE_INT
            );

            try {
                // Validate prescription ID
                if ($prescriptionId === false ||
                    $prescriptionId === null ||
                    $prescriptionId <= 0) {

                    throw new InvalidArgumentException(
                        'Please enter a valid prescription ID.'
                    );
                }

                // Validate quantity sold
                if ($quantitySold === false ||
                    $quantitySold === null ||
                    $quantitySold <= 0) {

                    throw new InvalidArgumentException(
                        'Quantity sold must be positive.'
                    );
                }

                // Process the sale using the stored procedure
                $this->db->processSale(
                    $prescriptionId,
                    $quantitySold
                );

                // Redirect after a successful sale
                header('Location: index.php?action=processSale&success=1');
                exit;

            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();

            } catch (Throwable $e) {
                error_log($e->getMessage());
                $error = 'Unable to process the sale. Please try again.';
            }
        }

        include __DIR__ . '/templates/processSale.php';
    }

}

// Handle connection failures as well as routing errors.
try {
    $portal = new PharmacyPortal();
    $portal->handleRequest();
} catch (Throwable $error) {
    http_response_code(500);
    error_log($error->getMessage());
    echo 'Unable to connect to the pharmacy database. Check your local setup.';
}
