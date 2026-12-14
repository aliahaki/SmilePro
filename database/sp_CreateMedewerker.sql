DROP PROCEDURE IF EXISTS sp_CreateMedewerker;

DELIMITER $$

CREATE PROCEDURE sp_CreateMedewerker(
    IN p_Naam VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    IN p_Functie VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    IN p_Email VARCHAR(254) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    IN p_Beschikbaarheid VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    IN p_Isactief BOOLEAN,
    IN p_Wachtwoord VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
)
BEGIN
    DECLARE v_PraktijkmanagmentId INT UNSIGNED;
    DECLARE v_MedewerkerId INT UNSIGNED;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    IF EXISTS (SELECT 1 FROM Medewerker WHERE Email = p_Email) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Er bestaat al een medewerker met dit e-mailadres.';
    END IF;

    INSERT INTO Praktijkmanagment (Beschikbaarheid, IsActief)
    VALUES (p_Beschikbaarheid, p_Isactief);

    SET v_PraktijkmanagmentId = LAST_INSERT_ID();

    INSERT INTO Medewerker (PraktijkmanagmentId, Naam, Functie, Email, Wachtwoord, Isactief)
    VALUES (v_PraktijkmanagmentId, p_Naam, p_Functie, p_Email, p_Wachtwoord, p_Isactief);

    SET v_MedewerkerId = LAST_INSERT_ID();

    COMMIT;

    SELECT v_MedewerkerId AS MedewerkerId;
END$$

DELIMITER ;

