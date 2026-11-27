
USE pharmacy_portal_db;

DROP PROCEDURE IF EXISTS ProcessSale;
DROP PROCEDURE IF EXISTS AddOrUpdateUser;

DELIMITER $$

-- Process a sale using a transaction
CREATE PROCEDURE ProcessSale(
    IN p_prescriptionId INT,
    IN p_quantitySold INT
)
BEGIN
    DECLARE v_medicationId INT DEFAULT NULL;
    DECLARE v_available INT DEFAULT NULL;
    DECLARE v_price DECIMAL(10,2);
    DECLARE v_saleAmount DECIMAL(10,2);

    -- Roll back if an error occurs
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    -- Validate quantity
    IF p_quantitySold IS NULL OR p_quantitySold <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Quantity sold must be positive.';
    END IF;

    -- Find prescription and medication price
    SELECT p.medicationId, m.price
    INTO v_medicationId, v_price
    FROM Prescriptions p
    INNER JOIN Medications m
        ON p.medicationId = m.medicationId
    WHERE p.prescriptionId = p_prescriptionId;

    -- Validate prescription
    IF v_medicationId IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Prescription not found.';
    END IF;

    -- Lock the inventory row
    SELECT quantityAvailable
    INTO v_available
    FROM Inventory
    WHERE medicationId = v_medicationId
    FOR UPDATE;

    -- Validate inventory
    IF v_available IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Inventory record not found.';
    END IF;

    IF v_available < p_quantitySold THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Insufficient inventory.';
    END IF;

    -- Calculate sale amount
    SET v_saleAmount = v_price * p_quantitySold;

    -- Record the sale
    INSERT INTO Sales
        (prescriptionId, saleDate, quantitySold, saleAmount)
    VALUES
        (p_prescriptionId, NOW(),
         p_quantitySold, v_saleAmount);

    -- Deduct inventory exactly once
    UPDATE Inventory
    SET quantityAvailable =
        quantityAvailable - p_quantitySold
    WHERE medicationId = v_medicationId;

    COMMIT;
END$$


-- Insert or update a user
CREATE PROCEDURE AddOrUpdateUser(
    IN p_userId INT,
    IN p_userName VARCHAR(100),
    IN p_contactInfo VARCHAR(255),
    IN p_userType VARCHAR(20)
)
BEGIN
    -- Validate username
    IF p_userName IS NULL OR TRIM(p_userName) = '' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Username is required.';
    END IF;

    -- Validate contact information
    IF p_contactInfo IS NULL OR TRIM(p_contactInfo) = '' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Contact information is required.';
    END IF;

    -- Validate user role
    IF p_userType IS NULL OR
       p_userType NOT IN ('patient', 'pharmacist') THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Invalid user type.';
    END IF;

    -- Check for duplicate username
    IF EXISTS (
        SELECT 1
        FROM Users
        WHERE userName = TRIM(p_userName)
        AND (p_userId IS NULL OR userId <> p_userId)
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Username already exists.';
    END IF;

    -- Insert a new user
    IF p_userId IS NULL THEN

        INSERT INTO Users
            (userName, contactInfo, userType)
        VALUES
            (TRIM(p_userName), p_contactInfo, p_userType);

    ELSE

        -- Validate existing user
        IF NOT EXISTS (
            SELECT 1 FROM Users
            WHERE userId = p_userId
        ) THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'User not found.';
        END IF;

        -- Update an existing user
        UPDATE Users
        SET userName = TRIM(p_userName),
            contactInfo = p_contactInfo,
            userType = p_userType
        WHERE userId = p_userId;

    END IF;
END$$

DELIMITER ;
