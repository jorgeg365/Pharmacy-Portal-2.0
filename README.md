# Pharmacy Portal 2.0

**CIS 344 – Database Design and Programming | Lehman College | Fall 2026**  
Jorge Grullon | Prof. Yanilda Peralta Ramos

A PHP and MySQL/MariaDB classroom application for managing fictional patients, pharmacists, prescriptions, medication inventory and sales. The supplied starter methods and controller routes have been completed. The site uses basic HTML and a shared teal-and-white CSS stylesheet.

![Pharmacy Portal homepage](screenshots/33_Final_Homepage.png)

## Features

- Register patients and pharmacists; reject duplicate usernames.
- Add prescriptions with patient, medication and quantity validation; view all prescriptions.
- Search patient prescription history, newest first.
- Display medication inventory using `MedicationInventoryView`.
- Filter low-stock medications using an inclusive, nonnegative threshold.
- Process sales through `ProcessSale` with atomic inventory updates and rollback on insufficient stock.
- Protect inventory with BEFORE INSERT and BEFORE UPDATE triggers.

## Requirements and local environment

- Windows with XAMPP (Apache, PHP 8.0+ with `mysqli`/mysqlnd, and a MySQL-compatible database server that enforces CHECK constraints; e.g., MariaDB 10.4+ or MySQL 8.0.16+).
- phpMyAdmin, a browser, and optionally VS Code and Git.
- Default local configuration: Apache HTTP port 80, database port 3306, database `pharmacy_portal_db`.


## Development Environment

- Operating System: Windows
- XAMPP: 8.2.12
- XAMPP Control Panel: 3.3.0
- PHP: 8.2.12
- MariaDB: 10.4.32
- Database Management: phpMyAdmin
- Code Editor: Visual Studio Code
- Web Server: Apache (Port 80)
- Database Server Port: 3306

## Installation (XAMPP)

1. Download or clone this repository (or extract the project ZIP). Place the project folder at `C:\xampp\htdocs\PharmacyPortal2\`. Ensure `index.php`, `PharmacyDatabase.php`, `PharmacyServer.php`, `style.css`, `sql/`, and `templates/` are directly inside that folder.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open <http://localhost/phpmyadmin/>. For a new installation, use an empty database. The first script creates `pharmacy_portal_db` if needed.
4. Import or execute the following files **one at a time in this order** using phpMyAdmin (SQL tab or Import). Run the complete contents, including any `DELIMITER` statements. Select `pharmacy_portal_db` after running the first file.

   | Order | SQL file | Purpose |
   |---|---|---|
   | 1 | [schema.sql](sql/schema.sql) | Create database and five tables with keys and constraints |
   | 2 | [seed.sql](sql/seed.sql) | Insert fictional demonstration records |
   | 3 | [procedures.sql](sql/procedures.sql) | Create ProcessSale and AddOrUpdateUser |
   | 4 | [views.sql](sql/views.sql) | Create both reporting views |
   | 5 | [triggers.sql](sql/triggers.sql) | Prevent negative inventory on insert/update |

   **Important:** schema and seed scripts are intended for a fresh database. Do not rerun them against your existing working database. Back up existing data before resetting anything. Seed sales are historical records; the seeded inventory values represent the starting stock for new tests.

5. Confirm the connection settings below match your local XAMPP installation.
6. Open <http://localhost/PharmacyPortal2/>. If Apache uses a different HTTP port, include it in the URL. Do not open PHP files using `file://`.
7. Click each navigation link and test the application using the examples below.

## Database connection

`PharmacyDatabase.php` uses environment variables with these local-development defaults:

| Variable | Default |
|---|---|
| `PHARMACY_DB_HOST` | localhost |
| `PHARMACY_DB_PORT` | 3306 |
| `PHARMACY_DB_NAME` | pharmacy_portal_db |
| `PHARMACY_DB_USER` | root |
| `PHARMACY_DB_PASSWORD` | empty string |

Use your actual local database configuration. Set environment variables in the Apache/PHP environment or adjust the defaults only in your local copy. Never commit real credentials. The root/blank-password default is for local XAMPP only, not public deployment. This project does not implement authentication, authorization, or full production security; use fictional data only.

## Database design

![Database ER diagram](docs/ER_Diagram.png)

The five tables are Users, Medications, Prescriptions, Inventory and Sales. Each uses a primary key; foreign keys link prescriptions to users and medications, inventory to medications, and sales to prescriptions. Unique usernames and unique inventory medication IDs prevent duplicates. CHECK constraints enforce positive quantities and nonnegative prices and inventory. All tables use InnoDB.

- `ProcessSale(p_prescriptionId, p_quantitySold)` locks the inventory row with `SELECT ... FOR UPDATE`, inserts the sale, decreases stock exactly once, and commits. The exception handler rolls back and rethrows errors. Sale amount = medication price × quantity sold.
- `AddOrUpdateUser(p_userId, p_userName, p_contactInfo, p_userType)` inserts if ID is NULL; otherwise updates an existing user, validating fields and uniqueness.
- `MedicationInventoryView` joins medications and inventory; `PatientPrescriptionSummaryView` joins prescriptions, users and medications and filters to patients.
- `PreventNegativeInventoryInsert` and `PreventNegativeInventoryUpdate` reject negative inventory. Creating a prescription does not deduct stock.

## Example tests (fresh seed data)

These examples use the initial database from `seed.sql`: four users, three medications, three prescriptions, three inventory rows and three historical sales. Stock is 100/50/5 units. Run successful write tests once; results change after each write.

| Feature | Example input | Expected outcome |
|---|---|---|
| Add user | daniel_patient, daniel@example.com, patient | New user; repeating the same username is rejected |
| Add prescription | alex_patient, medication 2, Demo instructions D, quantity 15 | New prescription; inventory unchanged |
| Invalid prescription | nonexistent_patient or medication 999 | Helpful error; no prescription inserted |
| View prescriptions | Open listing | All prescriptions displayed |
| Patient history | Patient ID 1 | Only Alex's prescriptions, newest first |
| Inventory | Open Inventory | Three medication records |
| Low stock | Threshold 10 | Metformin (5 units) |
| Successful sale | Prescription 1, quantity 10 | Amoxicillin 100 → 90; Sales 3 → 4; $25.00 |
| Failed sale | Prescription 3, quantity 10 | Insufficient inventory; both tables unchanged |
| Trigger | Negative inventory update | Custom error; no change |

For sale verification, run these queries before and after both tests in phpMyAdmin:

```sql
SELECT * FROM Inventory ORDER BY medicationId;
SELECT * FROM Sales ORDER BY saleId;
```

To verify the two views and the inventory trigger:

```sql
SELECT * FROM MedicationInventoryView;
SELECT * FROM PatientPrescriptionSummaryView ORDER BY prescribedDate DESC;
UPDATE Inventory SET quantityAvailable = -10 WHERE medicationId = 1;
```

The last statement is intentionally invalid and should be rejected. Verify inventory remains unchanged. Existing development screenshots reflect later test data, including the successful sale from stock 90 to 80 and five total sales after that transaction.

## Project files

```text
PharmacyPortal2/
├── index.php
├── PharmacyDatabase.php
├── PharmacyServer.php
├── style.css
├── README.md
├── sql/          # Schema, seed, procedures, views and triggers
├── templates/    # Eight PHP page templates
├── docs/         # PDF report and ER diagram
└── screenshots/  # Original development and testing evidence
```

## Report and evidence

- [Final PDF report](docs/Pharmacy_Portal_2.0_Final.pdf)
- [ER diagram](docs/ER_Diagram.png)
- [Testing evidence index](screenshots/README.md)
- [Successful sale confirmation](screenshots/29_Process_Sale_Success.png) and [database verification](screenshots/30_Successful_Sale_Database_Verification.png)
- [Insufficient stock error](screenshots/31_Process_Sale_Failed.png) and [unchanged database after failure](screenshots/32_Failed_Sale_Rollback_Verification.png)

## Troubleshooting

- **404:** Confirm the folder name and location under `htdocs`.
- **Apache/MySQL will not start:** Check the XAMPP logs for port conflicts and use the configured ports.
- **Database connection error:** Confirm the service, database name, credentials and port; check the PHP/Apache error log locally.
- **Missing table/view/procedure:** Confirm all five scripts were executed successfully in order in the same database.
- **Duplicate rows during import:** Use a fresh empty database for initial setup; avoid rerunning seed data on a populated database.

## Educational use only

This is a CIS 344 classroom prototype using fictional records. It is not suitable for real healthcare use or public deployment.
