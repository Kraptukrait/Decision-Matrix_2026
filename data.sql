DROP DATABASE IF EXISTS data_physik;
CREATE DATABASE data_physik;
USE data_physik;

CREATE TABLE tbl_entscheidungstabelle (
    pk_id_entscheidungstabelle INT AUTO_INCREMENT PRIMARY KEY,
    entscheidungstabelle_thema VARCHAR(50) NOT NULL,
    entscheidungstabelle_preis INT(3) NOT NULL,
    entscheidungstabelle_aha_moment INT(3) NOT NULL,
    entscheidungstabelle_umsetzbarkeit INT(3) NOT NULL,
    entscheidungstabelle_rueckbaubarkeit INT(3) NOT NULL,
    entscheidungstabelle_zeitaufwand INT(3) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE tbl_prioritaeten (
    pk_id_prioritaeten INT AUTO_INCREMENT PRIMARY KEY,
    prioritaeten_preis INT(3) NOT NULL,
    prioritaeten_aha_moment INT(3) NOT NULL,
    prioritaeten_umsetzbarkeit INT(3) NOT NULL,
    prioritaeten_rueckbaubarkeit INT(3) NOT NULL,
    prioritaeten_zeitaufwand INT(3) NOT NULL
) ENGINE=InnoDB;

INSERT INTO tbl_entscheidungstabelle
(entscheidungstabelle_thema,
 entscheidungstabelle_preis,
 entscheidungstabelle_aha_moment,
 entscheidungstabelle_umsetzbarkeit,
 entscheidungstabelle_rueckbaubarkeit,
 entscheidungstabelle_zeitaufwand)
VALUES
('Optische Täuschung', 8, 9, 9, 10, 8),
('Temperaturbilder', 4, 8, 4, 6, 3),
('Bewegte Bilder', 7, 8, 8, 9, 7),
('Prisma', 6, 7, 6, 8, 6),
('Verschwommene Sicht', 9, 6, 9, 10, 9);

INSERT INTO tbl_prioritaeten
(prioritaeten_preis,
 prioritaeten_aha_moment,
 prioritaeten_umsetzbarkeit,
 prioritaeten_rueckbaubarkeit,
 prioritaeten_zeitaufwand)
VALUES (8, 10, 7, 9, 5);

CREATE VIEW qry_auswertung AS
SELECT
tbl_entscheidungstabelle.pk_id_entscheidungstabelle AS 'ID',
tbl_entscheidungstabelle.entscheidungstabelle_thema AS 'Thema',
tbl_entscheidungstabelle.entscheidungstabelle_preis AS 'Preis',
tbl_entscheidungstabelle.entscheidungstabelle_aha_moment AS 'AhA Moment',
tbl_entscheidungstabelle.entscheidungstabelle_umsetzbarkeit AS 'Umsetzbarkeit',
tbl_entscheidungstabelle.entscheidungstabelle_rueckbaubarkeit AS 'Rückbaubarkeit',
tbl_entscheidungstabelle.entscheidungstabelle_zeitaufwand AS 'Zeitaufwand',
(
tbl_entscheidungstabelle.entscheidungstabelle_preis * tbl_prioritaeten.prioritaeten_preis +
tbl_entscheidungstabelle.entscheidungstabelle_aha_moment * tbl_prioritaeten.prioritaeten_aha_moment +
tbl_entscheidungstabelle.entscheidungstabelle_umsetzbarkeit * tbl_prioritaeten.prioritaeten_umsetzbarkeit +
tbl_entscheidungstabelle.entscheidungstabelle_rueckbaubarkeit * tbl_prioritaeten.prioritaeten_rueckbaubarkeit +
tbl_entscheidungstabelle.entscheidungstabelle_zeitaufwand * tbl_prioritaeten.prioritaeten_zeitaufwand
) AS 'Gesamtpunkte'
FROM tbl_entscheidungstabelle
CROSS JOIN tbl_prioritaeten;