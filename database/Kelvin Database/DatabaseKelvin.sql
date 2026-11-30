USE smilepro;

-- Unhappyscenario gebruiken

-- DELETE FROM Factuur;
-- DELETE FROM Afspraak;
-- DELETE FROM Behandeling;
-- DELETE FROM Medewerker;
-- DELETE FROM Praktijkmanagment;

START TRANSACTION;

-- --------------------------------------
-- Praktijkmanagment
-- --------------------------------------

INSERT INTO Praktijkmanagment
(Beschikbaarheid, IsActief, Opmerkingen)
SELECT 'Maandag t/m vrijdag 08:00-17:00', 1, 'SmilePro praktijk 1'
WHERE NOT EXISTS (
    SELECT 1 FROM Praktijkmanagment
    WHERE Opmerkingen = 'SmilePro praktijk 1'
);

INSERT INTO Praktijkmanagment
(Beschikbaarheid, IsActief, Opmerkingen)
SELECT 'Maandag t/m vrijdag 08:00-17:00', 1, 'SmilePro praktijk 2'
WHERE NOT EXISTS (
    SELECT 1 FROM Praktijkmanagment
    WHERE Opmerkingen = 'SmilePro praktijk 2'
);

SET @praktijk1 = (
    SELECT MIN(Id) FROM Praktijkmanagment
    WHERE Opmerkingen = 'SmilePro praktijk 1'
);

SET @praktijk2 = (
    SELECT MIN(Id) FROM Praktijkmanagment
    WHERE Opmerkingen = 'SmilePro praktijk 2'
);


-- --------------------------------------
-- Medewerker
-- --------------------------------------

INSERT INTO Medewerker
(PraktijkmanagmentId, Naam, Functie, Email, Wachtwoord, Isactief)
SELECT @praktijk1, 'Jan Jansen', 'Tandarts',
       'jan@smilepro.nl', 'test123', 1
WHERE NOT EXISTS (
    SELECT 1 FROM Medewerker WHERE Email = 'jan@smilepro.nl'
);

INSERT INTO Medewerker
(PraktijkmanagmentId, Naam, Functie, Email, Wachtwoord, Isactief)
SELECT @praktijk1, 'Lisa de Vries', 'Mondhygiënist',
       'lisa@smilepro.nl', 'test123', 1
WHERE NOT EXISTS (
    SELECT 1 FROM Medewerker WHERE Email = 'lisa@smilepro.nl'
);

INSERT INTO Medewerker
(PraktijkmanagmentId, Naam, Functie, Email, Wachtwoord, Isactief)
SELECT @praktijk1, 'Pieter Bakker', 'Tandartsassistent',
       'pieter@smilepro.nl', 'test123', 1
WHERE NOT EXISTS (
    SELECT 1 FROM Medewerker WHERE Email = 'pieter@smilepro.nl'
);

INSERT INTO Medewerker
(PraktijkmanagmentId, Naam, Functie, Email, Wachtwoord, Isactief)
SELECT @praktijk2, 'Sophie Visser', 'Administratief medewerker',
       'sophie@smilepro.nl', 'test123', 1
WHERE NOT EXISTS (
    SELECT 1 FROM Medewerker WHERE Email = 'sophie@smilepro.nl'
);

INSERT INTO Medewerker
(PraktijkmanagmentId, Naam, Functie, Email, Wachtwoord, Isactief)
SELECT @praktijk2, 'Mark Smit', 'Tandarts',
       'mark@smilepro.nl', 'test123', 1
WHERE NOT EXISTS (
    SELECT 1 FROM Medewerker WHERE Email = 'mark@smilepro.nl'
);


-- Werkelijke medewerker-ID's ophalen

SET @jan = (
    SELECT MIN(Id) FROM Medewerker
    WHERE Email = 'jan@smilepro.nl'
);

SET @lisa = (
    SELECT MIN(Id) FROM Medewerker
    WHERE Email = 'lisa@smilepro.nl'
);

SET @mark = (
    SELECT MIN(Id) FROM Medewerker
    WHERE Email = 'mark@smilepro.nl'
);


-- --------------------------------------
-- Patient
-- --------------------------------------

SET @patient1 = 5;
SET @patient2 = 6;


-- --------------------------------------
-- Behandeling
-- --------------------------------------

INSERT INTO behandeling
(MedewerkerId, PatientId, Naam, Beschrijving,
 DuurInminuten, Tarief, Isactief)
VALUES
(@jan, @patient1, 'Controle',
 'Periodieke gebitscontrole', 15, 28.50, 1);

SET @behandeling1 = LAST_INSERT_ID();


INSERT INTO behandeling
(MedewerkerId, PatientId, Naam, Beschrijving,
 DuurInminuten, Tarief, Isactief)
VALUES
(@lisa, @patient2, 'Gebitsreiniging',
 'Reinigen van het gebit', 45, 95.00, 1);

SET @behandeling2 = LAST_INSERT_ID();


INSERT INTO behandeling
(MedewerkerId, PatientId, Naam, Beschrijving,
 DuurInminuten, Tarief, Isactief)
VALUES
(@jan, @patient1, 'Vulling',
 'Vullen van een gaatje', 30, 125.00, 1);

SET @behandeling3 = LAST_INSERT_ID();


INSERT INTO behandeling
(MedewerkerId, PatientId, Naam, Beschrijving,
 DuurInminuten, Tarief, Isactief)
VALUES
(@mark, @patient2, 'Wortelkanaalbehandeling',
 'Behandeling wortelkanaal', 60, 350.00, 1);

SET @behandeling4 = LAST_INSERT_ID();


INSERT INTO behandeling
(MedewerkerId, PatientId, Naam, Beschrijving,
 DuurInminuten, Tarief, Isactief)
VALUES
(@lisa, @patient1, 'Tandsteen verwijderen',
 'Verwijderen van tandsteen', 30, 85.00, 1);

SET @behandeling5 = LAST_INSERT_ID();


-- --------------------------------------
-- Afspraak
-- --------------------------------------

INSERT INTO Afspraak
(PatientId, MedewerkerId, BehandelingId,
 StartDatumTijd, EindDatumTijd, Status, IsActief)
VALUES
(@patient1, @jan, @behandeling1,
 '2026-11-30 09:00:00', '2026-11-30 09:15:00',
 'Afgerond', 1);

SET @afspraak1 = LAST_INSERT_ID();


INSERT INTO Afspraak
(PatientId, MedewerkerId, BehandelingId,
 StartDatumTijd, EindDatumTijd, Status, IsActief)
VALUES
(@patient2, @lisa, @behandeling2,
 '2026-11-05 10:00:00', '2026-11-05 10:45:00',
 'Afgerond', 1);

SET @afspraak2 = LAST_INSERT_ID();


INSERT INTO Afspraak
(PatientId, MedewerkerId, BehandelingId,
 StartDatumTijd, EindDatumTijd, Status, IsActief)
VALUES
(@patient1, @jan, @behandeling3,
 '2026-11-27 11:00:00', '2026-11-27 11:30:00',
 'Afgerond', 1);

SET @afspraak3 = LAST_INSERT_ID();


INSERT INTO Afspraak
(PatientId, MedewerkerId, BehandelingId,
 StartDatumTijd, EindDatumTijd, Status, IsActief)
VALUES
(@patient2, @mark, @behandeling4,
 '2026-11-10 13:00:00', '2026-11-10 14:00:00',
 'Afgerond', 1);

SET @afspraak4 = LAST_INSERT_ID();


INSERT INTO Afspraak
(PatientId, MedewerkerId, BehandelingId,
 StartDatumTijd, EindDatumTijd, Status, IsActief)
VALUES
(@patient1, @lisa, @behandeling5,
 '2026-11-25 14:00:00', '2026-11-25 14:30:00',
 'Afgerond', 1);

SET @afspraak5 = LAST_INSERT_ID();


-- --------------------------------------
-- Factuur
-- --------------------------------------

INSERT INTO Factuur
(
    PatientId,
    AfspraakId,
    Factuurnummer,
    Factuurdatum,
    Vervaldatum,
    totaalbedrag,
    Isactief
)
VALUES
(@patient1, @afspraak1, 'FAC-2026-001',
 '2026-11-30', '2026-12-14', 28.50, 1),

(@patient2, @afspraak2, 'FAC-2026-002',
 '2026-11-05', '2026-11-19', 95.00, 1),

(@patient1, @afspraak3, 'FAC-2026-003',
 '2026-11-27', '2026-12-11', 125.00, 1),

(@patient2, @afspraak4, 'FAC-2026-004',
 '2026-11-10', '2026-11-24', 350.00, 1),

(@patient1, @afspraak5, 'FAC-2026-005',
 '2026-11-25', '2026-12-09', 85.00, 1);


COMMIT;


