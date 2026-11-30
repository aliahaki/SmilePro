-- --------------------------------------
-- Insert into Medewerker
-- --------------------------------------

INSERT INTO Medewerker
(
    PraktijkmanagmentId,
    Naam,
    Functie,
    Email,
    Wachtwoord,
    Isactief
)
VALUES
(1, 'Jan Jansen', 'Tandarts', 'jan@smilepro.nl', 'test123', 1),
(1, 'Lisa de Vries', 'Mondhygiënist', 'lisa@smilepro.nl', 'test123', 1),
(1, 'Pieter Bakker', 'Tandartsassistent', 'pieter@smilepro.nl', 'test123', 1),
(2, 'Sophie Visser', 'Administratief medewerker', 'sophie@smilepro.nl', 'test123', 1),
(2, 'Mark Smit', 'Tandarts', 'mark@smilepro.nl', 'test123', 1);


INSERT INTO Praktijkmanagment
(Beschikbaarheid, IsActief, Opmerkingen)
VALUES
('Maandag t/m vrijdag 08:00-17:00', 1, 'SmilePro praktijk');

-- --------------------------------------
-- Insert into Factuur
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
(5, 1, 'FAC-2026-001', '2026-11-30', '2026-12-14', 28.50, 1),
(6, 2, 'FAC-2026-002', '2026-11-05', '2026-11-19', 95.00, 1),
(5, 3, 'FAC-2026-003', '2026-11-27', '2026-12-11', 125.00, 1),
(6, 4, 'FAC-2026-004', '2026-11-10', '2026-11-24', 350.00, 1),
(5, 5, 'FAC-2026-005', '2026-11-25', '2026-12-09', 85.00, 1);

INSERT INTO Afspraak
(
    PatientId,
    MedewerkerId,
    BehandelingId,
    StartDatumTijd,
    EindDatumTijd,
    Status,
    IsActief
)
VALUES
(5, 1, 1, '2026-11-30 09:00:00', '2026-11-30 09:15:00', 'Afgerond', 1),
(6, 2, 2, '2026-11-05 10:00:00', '2026-11-05 10:45:00', 'Afgerond', 1);