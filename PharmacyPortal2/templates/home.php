
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>Pharmacy Portal 2.0</h1>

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
        <h2>Welcome to Pharmacy Portal 2.0</h2>

        <p>
            Manage pharmacy users, prescriptions, medication
            inventory, and sales in one convenient platform.
        </p>

        <h2>Pharmacy Services</h2>

        <ul class="services">
            <li><a href="index.php?action=addUser">Add User</a></li>
            <li><a href="index.php?action=addPrescription">Add Prescription</a></li>
            <li><a href="index.php?action=viewPrescription">View Prescriptions</a></li>
            <li><a href="index.php?action=viewInventory">View Inventory</a></li>
            <li><a href="index.php?action=patientHistory">Patient History</a></li>
            <li><a href="index.php?action=lowStock">Low Stock Report</a></li>
            <li><a href="index.php?action=processSale">Process Sale</a></li>
        </ul>

        <p class="notice">
            This application is an educational project using
            fictional patient and pharmacy data.
        </p>
    </main>

    <footer>
        <p>Pharmacy Portal 2.0 | CIS 344 | Lehman College | Fall 2026</p>
    </footer>
</body>

</html>
