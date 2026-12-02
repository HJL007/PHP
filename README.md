# Reparatur-Liste (PHP + MySQL)

Zeigt Datenbankeinträge gruppiert nach `repair_id` als Reparaturen mit abwechselnden Zeilenfarben an.

## Setup

1. Datenbank anlegen:

   ```bash
   mysql -u root -p < db_schema.sql
   ```

2. Zugangsdaten und ggf. Tabellen-/Spaltennamen oben in `index.php` anpassen
   (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_TABLE`, `COL_*`).

3. Lokal starten:

   ```bash
   php -S localhost:8000
   ```

4. Im Browser öffnen: http://localhost:8000

## CSV-Import

In `db_schema.sql` steht eine `LOAD DATA INFILE`-Vorlage zum Import der Export-CSV.
