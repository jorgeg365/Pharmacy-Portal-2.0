
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Patient History | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>Patient Prescription History</h1>

        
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
        <h2>Search Patient History</h2>

        <form action="index.php?action=patientHistory" method="post">

            <p>
                <label for="patientId">Patient ID:</label>
                <input type="number" id="patientId"
                       name="patientId" min="1"
                       value="<?= htmlspecialchars((string) $patientId) ?>"
                       required>
            </p>

            <button type="submit">Search History</button>

        </form>

        <?php if (!empty($error)): ?>

            <p style="color: red;">
                <?= htmlspecialchars($error) ?>
            </p>

        <?php elseif ($searched): ?>

            <h2>Prescription History Results</h2>

            <?php if (empty($history)): ?>

                <p>No prescription history found for this patient.</p>

            <?php else: ?>

                <table border="1" cellpadding="8" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Prescription ID</th>
                            <th>Patient Username</th>
                            <th>Medication</th>
                            <th>Dosage</th>
                            <th>Prescribed Date</th>
                            <th>Instructions</th>
                            <th>Quantity</th>
                            <th>Refills</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($history as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $row['prescriptionId']) ?></td>
                                <td><?= htmlspecialchars($row['userName']) ?></td>
                                <td><?= htmlspecialchars($row['medicationName']) ?></td>
                                <td><?= htmlspecialchars($row['dosage']) ?></td>
                                <td><?= htmlspecialchars($row['prescribedDate']) ?></td>
                                <td><?= htmlspecialchars($row['dosageInstructions']) ?></td>
                                <td><?= htmlspecialchars((string) $row['quantity']) ?></td>
                                <td><?= htmlspecialchars((string) $row['refillCount']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>

        <?php endif; ?>
    </main>
    <footer>
    <p>Pharmacy Portal 2.0 | CIS 344 | Lehman College | Fall 2026</p>
</footer>
</body>
</html>
