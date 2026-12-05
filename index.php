<?php
require 'auth.php';
require 'db.php';

$melding = '<p style="color: #475569; margin-bottom: 20px;">Biljart Arbiter Registratie Jan Visser</p>';

// 1. Nieuwe wedstrijd opslaan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datum       = $_POST['Datum'] ?? '';
    $locatie     = $_POST['Locatie'] ?? '';
    $klasse      = $_POST['Klasse'] ?? '';
    $district    = $_POST['District'] ?? '';
    $speltype    = $_POST['Speltype'] ?? '';
    $tafelnummer = $_POST['Tafelnummer'] ?? '';
    $arbitertijd = $_POST['ArbiterTijd'] ?? '';
    $spelerA     = $_POST['SpelerA'] ?? '';
    $spelerB     = $_POST['SpelerB'] ?? '';
    $uitslag     = $_POST['Uitslag'] ?? '';
    $opmerking   = $_POST['Opmerking'] ?? '';

    try {
        $sql = "INSERT INTO Registratie 
        (Datum, Locatie, Speltype, Klasse, District, Tafelnummer, ArbiterTijd, SpelerA, SpelerB, Uitslag, Opmerking) 
        VALUES 
        (:datum, :locatie, :speltype, :klasse, :district, :tafelnummer, :arbitertijd, :spelerA, :spelerB, :uitslag, :opmerking)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':datum'       => $datum,
    ':locatie'     => $locatie,
    ':speltype'    => $speltype,
    ':klasse'      => $klasse,
    ':district'    => $district,
    ':tafelnummer' => $tafelnummer,
    ':arbitertijd' => $arbitertijd,
    ':spelerA'     => $spelerA,
    ':spelerB'     => $spelerB,
    ':uitslag'     => $uitslag,
    ':opmerking'   => $opmerking
]);


        header('Location: index.php?status=added');
        exit;
    } catch (PDOException $e) {
        $melding = '<div class="alert error">Fout bij opslaan: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Meldingen tonen na opslaan, bewerken of verwijderen
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'added') {
        $melding = '<div class="alert success">Wedstrijdgegevens succesvol opgeslagen!</div>';
    } elseif ($_GET['status'] === 'updated') {
        $melding = '<div class="alert success">Wedstrijd succesvol bijgewerkt!</div>';
    } elseif ($_GET['status'] === 'deleted') {
        $melding = '<div class="alert success">Wedstrijd verwijderd.</div>';
    }
}

// 2. Zoek- en filterwaarden ophalen en wedstrijden laden
$zoekterm  = trim($_GET['zoek'] ?? '');
$zoekdatum = trim($_GET['datum'] ?? '');

$sql = "SELECT * FROM Registratie WHERE 1=1";
$params = [];

if ($zoekterm !== '') {
    $sql .= " AND (SpelerA LIKE :zoek1 
              OR SpelerB LIKE :zoek2 
              OR Locatie LIKE :zoek3 
              OR Speltype LIKE :zoek4 
              OR Opmerking LIKE :zoek5
              OR Klasse LIKE :zoek6
              OR District LIKE :zoek7)";
    $likeWaarde = '%' . $zoekterm . '%';
    $params[':zoek1'] = $likeWaarde;
    $params[':zoek2'] = $likeWaarde;
    $params[':zoek3'] = $likeWaarde;
    $params[':zoek4'] = $likeWaarde;
    $params[':zoek5'] = $likeWaarde;
    $params[':zoek6'] = $likeWaarde;
    $params[':zoek7'] = $likeWaarde;
}

if ($zoekdatum !== '') {
    $sql .= " AND Datum = :datum";
    $params[':datum'] = $zoekdatum;
}

//$sql .= " ORDER BY PrimKey DESC";
$sql .= " ORDER BY datum DESC";


if ($zoekterm === '' && $zoekdatum === '') {
    $sql .= " LIMIT 50";
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rijen = $stmt->fetchAll();
} catch (PDOException $e) {
    $melding .= '<div class="alert error">Fout bij ophalen gegevens: ' . htmlspecialchars($e->getMessage()) . '</div>';
    $rijen = [];
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedstrijd Registratie</title>
    <style>
        * { box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
        body { background-color: #f4f6f9; color: #333; margin: 0; padding: 15px; }
        .container {
            max-width: 1400px; /* Of gebruik 96% om bijna het hele scherm te benutten */
            margin: 0 auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
 4px 12px rgba(0,0,0,0.08); }
        h1, h2 { margin-top: 0; color: #1e293b; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full-width { grid-column: span 2; }
        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .container { padding: 15px; }
        }
        .form-group { display: flex; flex-direction: column; }
        label { font-weight: 600; margin-bottom: 5px; font-size: 0.9rem; color: #475569; }
        input, select, textarea { padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 16px; width: 100%; background-color: #fff; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
        .btn-submit { background-color: #2563eb; color: white; border: none; padding: 14px 20px; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; width: 100%; margin-top: 10px; }
        .btn-submit:hover { background-color: #1d4ed8; }
        .alert { padding: 12px 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; }
        .success { background-color: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .error { background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .divider { border: 0; border-top: 2px solid #e2e8f0; margin: 35px 0 25px 0; }
        .header-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; }
        .export-links { display: flex; gap: 10px; }
        .btn-excel { background-color: #16a34a; color: white; padding: 9px 14px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.85rem; }
        .btn-csv { background-color: #475569; color: white; padding: 9px 14px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.85rem; }
        .search-form { display: flex; gap: 10px; margin-bottom: 15px; flex-wrap: wrap; background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .search-text { flex: 2; min-width: 200px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 15px; }
        .search-date { flex: 1; min-width: 140px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 15px; }
        .btn-search { background-color: #2563eb; color: white; border: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 15px; }
        .btn-reset { background-color: #e2e8f0; color: #334155; padding: 10px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; display: flex; align-items: center; font-size: 15px; }
        .table-wrapper { overflow-x: auto; margin-top: 15px; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
            min-width: 1100px; /* Zorgt voor voldoende ruimte tussen alle kolommen */
            }
            
            th, td {
            padding: 10px 8px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap; /* Voorkomt dat namen of datums op twee regels breken */
            }

        th { background-color: #f8fafc; font-weight: 600; color: #475569; white-space: nowrap; }
        tr:hover { background-color: #f8fafc; }
    </style>
</head>

<body>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
    <h1 style="margin: 0;">Wedstrijd Registratie</h1>
    <a href="index.php?uitloggen=1" style="background-color: #e2e8f0; color: #334155; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: 600;">Uitloggen</a>
</div>

    <?= $melding ?>

    <form method="POST" action="index.php">
        <div class="form-grid">
            <div class="form-group">
                <label for="Datum">Datum</label>
                <input type="date" id="Datum" name="Datum" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label for="Locatie">Locatie</label>
                <input type="text" id="Locatie" name="Locatie" placeholder="Bijv. Clubhuis">
            </div>
            
            <div class="form-group">
                <label for="Klasse">Klasse</label>
                <input type="text" id="Klasse" name="Klasse" placeholder="Bijv. 1e klasse / Hoofdklasse">
            </div>
            
            <div class="form-group">
                <label for="District">District</label>               
                <input type="text" id="District" name="District" placeholder="Bijv. Noord-Holland Noord">
            </div>

            <div class="form-group">
                <label for="Speltype">Speltype</label>
                <select id="Speltype" name="Speltype" required>
                    <option value="" disabled selected>Kies een speltype...</option>
                    <option value="Libre">Libre</option>
                    <option value="Driebanden">Driebanden</option>
                    <option value="Bandstoten">Bandstoten</option>
                    <option value="Kader 38/2">Kader 38/2</option>
                    <option value="Kader 57/2">Kader 57/2</option>
                    <option value="Libre Groot">Libre Groot</option>
                    <option value="Driebanden Groot">Driebanden Groot</option>
                </select>
            </div>

            <div class="form-group">
                <label for="Tafelnummer">Tafelnummer</label>
                <select id="Tafelnummer" name="Tafelnummer" required>
                    <option value="" disabled selected>Kies tafel...</option>
                    <?php for ($i = 0; $i <= 12; $i++): ?>
                        <option value="<?= $i ?>">Tafel <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="ArbiterTijd">Arbiter / Tijd</label>
                <select id="ArbiterTijd" name="ArbiterTijd" required>
                    <option value="" disabled selected>Kies periode...</option>
                    <option value="1e helft">1e helft</option>
                    <option value="2e helft">2e helft</option>
                    <option value="gehele partij">gehele partij</option>
                    <option value="2e arbiter">2e arbiter</option>
                    <option value="geen partij">geen partij</option>
                    <option value="onbekend">onbekend</option>
                </select>
            </div>

            <div class="form-group">
                <label for="Uitslag">Uitslag</label>
                <select id="Uitslag" name="Uitslag" required>
                    <option value="" disabled selected>Kies uitslag...</option>
                    <option value="2-0">2-0</option>
                    <option value="0-2">0-2</option>
                    <option value="1-1">1-1</option>
                    <option value="onbekend">onbekend</option>
                </select>
            </div>

            <div class="form-group">
                <label for="SpelerA">Speler A</label>
                <input type="text" id="SpelerA" name="SpelerA" placeholder="Naam Speler A">
            </div>

            <div class="form-group">
                <label for="SpelerB">Speler B</label>
                <input type="text" id="SpelerB" name="SpelerB" placeholder="Naam Speler B">
            </div>

            <div class="form-group full-width">
                <label for="Opmerking">Opmerking</label>
                <textarea id="Opmerking" name="Opmerking" rows="2" placeholder="Optionele opmerkingen..."></textarea>
            </div>

            <div class="form-group full-width">
                <button type="submit" class="btn-submit">Wedstrijd Opslaan</button>
            </div>
        </div>
    </form>

    <hr class="divider">

    <div class="header-bar">
        <h2 style="margin: 0;">Geregistreerde Wedstrijden</h2>
        <div class="export-links">
            <a href="export.php?formaat=excel" class="btn-excel">Download Excel</a>
            <a href="export.php?formaat=csv" class="btn-csv">Download CSV</a>
        </div>
    </div>

    <form method="GET" action="index.php" class="search-form">
        <input type="text" name="zoek" class="search-text" placeholder="Zoek op speler, locatie of speltype..." value="<?= htmlspecialchars($zoekterm) ?>">
        <input type="date" name="datum" class="search-date" value="<?= htmlspecialchars($zoekdatum) ?>">
        <button type="submit" class="btn-search">Zoeken</button>
        <?php if ($zoekterm !== '' || $zoekdatum !== ''): ?>
            <a href="index.php" class="btn-reset">Wissen</a>
        <?php endif; ?>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Datum</th>
                    <th>Locatie</th>
                    <th>Klasse</th>
                    <th>District</th>
                    <th>Speltype</th>
                    <th>Tafel</th>
                    <th>Arbiter</th>
                    <th>Speler A</th>
                    <th>Speler B</th>
                    <th>Uitslag</th>
                    <th>Actie</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($rijen)): ?>
                    <?php foreach ($rijen as $rij): ?>
                        <tr>
                            <td style="white-space: nowrap;"><?= htmlspecialchars($rij['Datum'] ?? '') ?></td>
                            <td><?= htmlspecialchars($rij['Locatie'] ?? '') ?></td>
                            <td><?= htmlspecialchars($rij['Klasse'] ?? '') ?></td>
                            <td><?= htmlspecialchars($rij['District'] ?? '') ?></td>
                            <td><?= htmlspecialchars($rij['Speltype'] ?? '') ?></td>
                            <td><?= htmlspecialchars($rij['Tafelnummer'] ?? '') ?></td>
                            <td><?= htmlspecialchars($rij['ArbiterTijd'] ?? '') ?></td>
                            <td><?= htmlspecialchars($rij['SpelerA'] ?? '') ?></td>
                            <td><?= htmlspecialchars($rij['SpelerB'] ?? '') ?></td>
                            <td style="font-weight: bold; white-space: nowrap;"><?= htmlspecialchars($rij['Uitslag'] ?? '') ?></td>
                            <td>
                                <a href="update.php?id=<?= htmlspecialchars($rij['PrimKey']) ?>" style="color: #2563eb; font-weight: bold; text-decoration: none;">Bewerken</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" style="text-align: center; padding: 20px; color: #64748b;">Geen wedstrijden gevonden.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>


