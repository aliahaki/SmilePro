DELIMITER $$

DROP PROCEDURE IF EXISTS sp_afspraak_maken$$

CREATE PROCEDURE sp_afspraak_maken(
    IN p_PatientId INT UNSIGNED,
    IN p_MedewerkerId INT UNSIGNED,
    IN p_BehandelingId INT UNSIGNED,
    IN p_StartDatumTijd DATETIME
)
BEGIN
    DECLARE v_Duur INT;
    DECLARE v_EindDatumTijd DATETIME;
    DECLARE v_MedewerkerId INT UNSIGNED;

    -- Medewerker vergrendelen tijdens het inplannen.
    SELECT Id
    INTO v_MedewerkerId
    FROM Medewerker
    WHERE Id = p_MedewerkerId
    AND Isactief = 1
    FOR UPDATE;

    IF v_MedewerkerId IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'MEDEWERKER_ONGELDIG';
    END IF;

    -- Duur van de geselecteerde behandeling ophalen.
    SELECT DuurInminuten
    INTO v_Duur
    FROM behandeling
    WHERE Id = p_BehandelingId
    AND Isactief = 1;

    IF v_Duur IS NULL OR v_Duur < 1 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'BEHANDELING_ONGELDIG';
    END IF;

    -- Eindtijd automatisch berekenen.
    SET v_EindDatumTijd = DATE_ADD(
        p_StartDatumTijd,
        INTERVAL v_Duur MINUTE
    );

    -- Controleren of de medewerker al een afspraak heeft.
    IF EXISTS (
        SELECT 1
        FROM Afspraak
        WHERE MedewerkerId = p_MedewerkerId
        AND isActief = 1
        AND Status <> 'Geannuleerd'
        AND StartDatumTijd < v_EindDatumTijd
        AND EindDatumTijd > p_StartDatumTijd
    ) THEN

        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'MEDEWERKER_BEZET';

    ELSE

        -- Nieuwe afspraak opslaan.
        INSERT INTO Afspraak
        (
            PatientId,
            MedewerkerId,
            BehandelingId,
            StartDatumTijd,
            EindDatumTijd,
            Status
        )
        VALUES
        (
            p_PatientId,
            p_MedewerkerId,
            p_BehandelingId,
            p_StartDatumTijd,
            v_EindDatumTijd,
            'Gepland'
        );

    END IF;
END$$

DELIMITER ;