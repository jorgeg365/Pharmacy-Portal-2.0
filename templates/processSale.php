
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Process Sale | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>Process Sale</h1>

        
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
        <h2>Process a Medication Sale</h2>

        <?php if (($_GET['success'] ?? '') === '1'): ?>

            <p style="color: green;">
                Sale processed successfully!
                Inventory has been updated.
            </p>

        <?php endif; ?>

        <?php if (!empty($error)): ?>

            <p style="color: red;">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php endif; ?>

        <form action="index.php?action=processSale" method="post">

            <p>
                <label for="prescriptionId">Prescription ID:</label>
                <input type="number" id="prescriptionId"
                       name="prescriptionId" min="1"
                       value="<?= htmlspecialchars((string) $prescriptionId) ?>"
                       required>
            </p>

            <p>
                <label for="quantitySold">Quantity Sold:</label>
                <input type="number" id="quantitySold"
                       name="quantitySold" min="1"
                       value="<?= htmlspecialchars((string) $quantitySold) ?>"
                       required>
            </p>

            <button type="submit">Process Sale</button>

        </form>

        <h3>Transaction Information</h3>

        <p>
            A successful sale records the transaction and
            automatically decreases medication inventory.
            If insufficient inventory is available,
            the transaction is rejected.
        </p>

        <p>
            <a href="index.php?action=viewInventory">
                View Current Inventory
            </a>
        </p>

    </main>
    <footer>
    <p>Pharmacy Portal 2.0 | CIS 344 | Lehman College | Fall 2026</p>
</footer>
</body>
</html>
