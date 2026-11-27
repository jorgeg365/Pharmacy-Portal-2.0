
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Medication Inventory | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>Medication Inventory</h1>

        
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
        <h2>Current Medication Stock</h2>

        <?php if (empty($inventory)): ?>

            <p>No inventory records found.</p>

        <?php else: ?>

            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>Medication ID</th>
                        <th>Medication Name</th>
                        <th>Dosage</th>
                        <th>Manufacturer</th>
                        <th>Quantity Available</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($inventory as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $row['medicationId']) ?></td>
                            <td><?= htmlspecialchars($row['medicationName']) ?></td>
                            <td><?= htmlspecialchars($row['dosage']) ?></td>
                            <td><?= htmlspecialchars($row['manufacturer']) ?></td>
                            <td><?= htmlspecialchars((string) $row['quantityAvailable']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </main>
    <footer>
    <p>Pharmacy Portal 2.0 | CIS 344 | Lehman College | Fall 2026</p>
</footer>
</body>
</html>
