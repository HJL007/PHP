<?php
declare(strict_types=1);

/* ================= Konfiguration ================= */
const DB_HOST = 'localhost';
const DB_NAME = 'reparaturen';
const DB_USER = 'dbuser';
const DB_PASS = 'dbpass';

const DB_TABLE       = 'repairs';
const COL_REPAIR_ID  = 'repair_id';    // gruppiert die Zeilen zu einer Reparatur
const COL_BOARD      = 'board';        // z. B. "LA-2707"
const COL_SERIAL     = 'serial';       // z. B. "C20060287924"
const COL_PCB        = 'pcb';          // z. B. "PCB_MBCAUP_3"
const COL_COMPONENT  = 'component';    // z. B. "R100"
const COL_VALUE      = 'part_value';   // z. B. "RCM47"
const COL_DESC       = 'description';  // z. B. "47 OHM  MINIATUR-CHI"
const COL_DATE       = 'repair_date';  // z. B. "15-10-2026"

/* ================= DB-Verbindung ================= */
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Datenbankfehler: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

$table = '`' . str_replace('`', '', DB_TABLE) . '`';
$c = static function (string $col): string {
    return '`' . str_replace('`', '', $col) . '`';
};

$sql = 'SELECT * FROM ' . $table
     . ' ORDER BY ' . $c(COL_REPAIR_ID) . ' ASC, ' . $c(COL_COMPONENT) . ' ASC';

try {
    $rows = $pdo->query($sql)->fetchAll();
} catch (PDOException $e) {
    http_response_code(500);
    exit('Abfrage fehlgeschlagen: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

/* Zeilen nach repair_id zu Reparaturen zusammenfassen */
$repairs = [];
foreach ($rows as $row) {
    $repairs[(string)($row[COL_REPAIR_ID] ?? '?')][] = $row;
}

function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reparatur-Liste</title>
<style>
    * { box-sizing: border-box; }
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        margin: 0;
        padding: 24px;
        background: #f4f6f8;
        color: #222;
    }
    h1 { font-size: 1.4rem; margin: 0 0 18px; }
    .meta { color: #666; font-size: 0.85rem; margin-bottom: 16px; }
    .repair {
        border: 1px solid #d0d5da;
        border-radius: 6px;
        margin-bottom: 14px;
        overflow: hidden;
        background: #fff;
    }
    .repair.even { background: #eef4fb; }
    .repair.odd  { background: #ffffff; }
    .repair-head {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 28px;
        padding: 10px 14px;
        font-weight: 600;
        border-bottom: 1px solid #d0d5da;
    }
    .repair.even .repair-head { background: #d8e6f5; }
    .repair.odd  .repair-head { background: #e9edf1; }
    .repair-head .label { color: #555; font-weight: 400; margin-right: 4px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 6px 14px; text-align: left; font-size: 0.9rem; }
    thead th {
        background: rgba(0, 0, 0, 0.05);
        border-bottom: 1px solid #d0d5da;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #444;
    }
    tbody tr:nth-child(even) td { background: rgba(255, 255, 255, 0.55); }
    .empty { padding: 20px; color: #666; }
</style>
</head>
<body>
<h1>Reparatur-Liste</h1>
<p class="meta">
    <?= count($repairs) ?> Reparatur(en), <?= count($rows) ?> Datenbankeintrag(e)
</p>

<?php if ($repairs === []): ?>
    <div class="repair"><div class="empty">Keine Einträge in der Datenbank gefunden.</div></div>
<?php else: ?>
    <?php $i = 0; ?>
    <?php foreach ($repairs as $repairId => $items): ?>
        <?php $first = $items[0]; $shade = ($i++ % 2 === 0) ? 'even' : 'odd'; ?>
        <div class="repair <?= $shade ?>">
            <div class="repair-head">
                <span><span class="label">Reparatur:</span>#<?= e($repairId) ?></span>
                <span><span class="label">Platine:</span><?= e($first[COL_BOARD] ?? '') ?></span>
                <span><span class="label">Serial:</span><?= e($first[COL_SERIAL] ?? '') ?></span>
                <span><span class="label">PCB:</span><?= e($first[COL_PCB] ?? '') ?></span>
                <span><span class="label">Datum:</span><?= e($first[COL_DATE] ?? '') ?></span>
                <span><span class="label">Bauteile:</span><?= count($items) ?></span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Bauteil</th>
                        <th>Wert</th>
                        <th>Beschreibung</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= e($item[COL_COMPONENT] ?? '') ?></td>
                            <td><?= e($item[COL_VALUE] ?? '') ?></td>
                            <td><?= e($item[COL_DESC] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
