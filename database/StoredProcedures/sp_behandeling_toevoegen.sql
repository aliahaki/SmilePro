DELIMITER $$

DROP PROCEDURE IF EXISTS sp_behandeling_toevoegen$$

CREATE PROCEDURE sp_behandeling_toevoegen(
    IN p_Naam VARCHAR(100),
    IN p_Beschrijving TEXT,
    IN p_DuurInminuten SMALLINT UNSIGNED,
    IN p_Tarief DECIMAL(8,2)
)
BEGIN
    INSERT INTO behandeling
    (
        Naam,
        Beschrijving,
        DuurInminuten,
        Tarief
    )
    VALUES
    (
        p_Naam,
        p_Beschrijving,
        p_DuurInminuten,
        p_Tarief
    );
END$$

DELIMITER ;