-- Datenbank und Tabelle für die Reparatur-Liste
CREATE DATABASE IF NOT EXISTS reparaturen
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE reparaturen;

CREATE TABLE IF NOT EXISTS repairs (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    repair_id    INT UNSIGNED NOT NULL,
    board        VARCHAR(64)  NOT NULL DEFAULT '',
    serial       VARCHAR(64)  NOT NULL DEFAULT '',
    pcb          VARCHAR(64)  NOT NULL DEFAULT '',
    component    VARCHAR(64)  NOT NULL DEFAULT '',
    part_value   VARCHAR(64)  NOT NULL DEFAULT '',
    repair_date  VARCHAR(32)  NOT NULL DEFAULT '',
    location     VARCHAR(32)  NOT NULL DEFAULT '',
    description  VARCHAR(255) NOT NULL DEFAULT '',
    guid         CHAR(36)     NOT NULL DEFAULT '',
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_repair_id (repair_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Beispieldaten (Ausschnitt aus dem Beispiel)
INSERT INTO repairs (repair_id, board, serial, pcb, component, part_value, repair_date, location, description, guid) VALUES
(266107,'LA-2707','C20060287924','PCB_MBCAUP_3','R100','RCM47',      '15-10-2026','ROM','47 OHM       MINIATUR-CHI','acffd3a1-3b1d-4b18-b83c-a97612502559'),
(266107,'LA-2707','C20060287924','PCB_MBCAUP_3','R103','RCM47',      '15-10-2026','ROM','47 OHM       MINIATUR-CHI','acffd3a1-3b1d-4b18-b83c-a97612502559'),
(266107,'LA-2707','C20060287924','PCB_MBCAUP_3','R105','RCM47',      '15-10-2026','ROM','47 OHM       MINIATUR-CHI','acffd3a1-3b1d-4b18-b83c-a97612502559'),
(266107,'LA-2707','C20060287924','PCB_MBCAUP_3','R106','RCM47',      '15-10-2026','ROM','47 OHM       MINIATUR-CHI','acffd3a1-3b1d-4b18-b83c-a97612502559'),
(266107,'LA-2707','C20060287924','PCB_MBCAUP_3','B139','LVC1T45SC',  '15-10-2026','ROM','74LVC1T45    Dual supply',  'acffd3a1-3b1d-4b18-b83c-a97612502559'),
(266107,'LA-2707','C20060287924','PCB_MBCAUP_3','B142','LVC1T45SC',  '15-10-2026','ROM','74LVC1T45    Dual supply',  'acffd3a1-3b1d-4b18-b83c-a97612502559'),
(266107,'LA-2707','C20060287924','PCB_MBCAUP_3','B116','LTC6752-4',  '15-10-2026','ROM','LTC6752-4    Comparator 2', 'acffd3a1-3b1d-4b18-b83c-a97612502559'),
(266107,'LA-2707','C20060287924','PCB_MBCAUP_3','B125','NC7SB3157',  '15-10-2026','ROM','NC7SB3157    Single Gate',  'acffd3a1-3b1d-4b18-b83c-a97612502559'),
(266108,'LA-2707','C20060287925','PCB_MBCAUP_3','R200','RCM47',      '15-10-2026','ROM','47 OHM       MINIATUR-CHI','acffd3a1-3b1d-4b18-b83c-a97612502560'),
(266108,'LA-2707','C20060287925','PCB_MBCAUP_3','B201','LTC6752-4',  '15-10-2026','ROM','LTC6752-4    Comparator 2', 'acffd3a1-3b1d-4b18-b83c-a97612502560');

-- CSV-Import (Pfad anpassen, Spaltenreihenfolge wie in der CSV-Datei):
-- LOAD DATA LOCAL INFILE '/pfad/zu/export.csv'
-- INTO TABLE repairs
-- FIELDS TERMINATED BY ',' OPTIONALLY ENCLOSED BY '"'
-- LINES TERMINATED BY '\n'
-- (dummy, board, serial, pcb, component, part_value, dummy_qty, repair_date,
--  location, created_at, dummy_batch, dummy_status, dummy_c1, dummy_f1, dummy_f2,
--  dummy_f3, dummy_f4, description, guid, dummy_x1, dummy_x2, dummy_x3, dummy_x4, dummy_x5);
