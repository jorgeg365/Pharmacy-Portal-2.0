
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add Prescription | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>Add Prescription</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="index.php?action=addUser">Add User</a>
            <a href="index.php?action=addPrescription">Add Prescription</a>
            <a href="index.php?action=viewPrescription">View Prescriptions</a>
            <a href="index.php?action=viewInventory">Inventory</a>
            <a href="index.php?action=patientHistory">Patient History</a>
            <a href="index.php?action=lowStock">Low Stock</a>
            <a href="index.php?action=processSale">Process Sale</a>
        </nav>
    </header>

    <main>
        <h2>Create a New Prescription</h2>

        <?php if (!empty($error)): ?>
            <p style="color: red;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="post" action="index.php?action=addPrescription">

            <p>
                <label for="patient_username">Patient Username:</label>
                <input type="text" id="patient_username"
                       name="patient_username" maxlength="100"
                       value="<?= htmlspecialchars($patientUserName) ?>"
                       required>
            </p>

            <p>
                <label for="medication_id">Medication ID:</label>
                <input type="number" id="medication_id"
                       name="medication_id" min="1"
                       value="<?= htmlspecialchars((string) $medicationId) ?>"
                       required>
            </p>

            <p>
                <label for="dosage_instructions">Dosage Instructions:</label>
                <textarea id="dosage_instructions"
                          name="dosage_instructions"
                          maxlength="255"
                          required><?= htmlspecialchars($instructions) ?></textarea>
            </p>

            <p>
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity"
                       name="quantity" min="1"
                       value="<?= htmlspecialchars((string) $quantity) ?>"
                       required>
            </p>

            <button type="submit">Add Prescription</button>

        </form>
    </main>

    <footer>
        <p>Pharmacy Portal 2.0 | CIS 344 | Lehman College | Fall 2026</p>
    </footer>
</body>

</html>
