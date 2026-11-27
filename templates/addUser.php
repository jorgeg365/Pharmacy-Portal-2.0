
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add User | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>Add User</h1>

        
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
        <h2>Register a New User</h2>

        <?php if (($_GET['success'] ?? '') === '1'): ?>
            <p style="color: green;">
                User registered successfully!
            </p>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <p style="color: red;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form action="index.php?action=addUser" method="post">

            <p>
                <label for="userName">Username:</label>
                <input type="text" id="userName"
                       name="userName" maxlength="100" required>
            </p>

            <p>
                <label for="contactInfo">Contact Information:</label>
                <input type="text" id="contactInfo"
                       name="contactInfo" maxlength="255" required>
            </p>

            <p>
                <label for="userType">User Type:</label>
                <select id="userType" name="userType" required>
                    <option value="patient">Patient</option>
                    <option value="pharmacist">Pharmacist</option>
                </select>
            </p>

            <button type="submit">Add User</button>

        </form>
    </main>
    <footer>
    <p>Pharmacy Portal 2.0 | CIS 344 | Lehman College | Fall 2026</p>
</footer>
</body>
</html>
