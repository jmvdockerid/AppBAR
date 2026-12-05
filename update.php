<?php
require 'auth.php';
require 'db.php';

// Controleer of er een geldig ID is meegegeven in de URL (bijv. update.php?id=5)
$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$id || !is_numeric($id)) {
    header('Location: index.php');
    exit;
}

// Verwijderen als er op de verwijderknop is geklikt
if (isset($_POST['verwijderen'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM Registratie WHERE PrimKey = :id");
        $stmt->execute([':id' => $id]);
        header('Location: index.php?status=deleted');
        exit;
    } catch (PDOException $e) {
        $foutmelding = "Fout bij verwijderen: " . htmlspecialchars($e->getMessage());
    }
}

// Wijzigingen opslaan als het formulier is verzonden
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['opslaan'])) {
    try {
        $sql = "UPDATE Registratie SET 
                Datum = :datum, 
                Locatie = :locatie, 
                Klasse = :klasse,
                District = :district,
                Speltype = :speltype, 
                Tafelnummer = :tafelnummer, 
                ArbiterTijd = :arbitertijd, 
                SpelerA = :spelerA, 
                SpelerB = :spelerB, 
                Uitslag = :uitslag, 
                Opmerking = :opmerking 
                WHERE PrimKey = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':datum'       => $_POST['Datum'] ?? '',
            ':locatie'     => $_POST['Locatie'] ?? '',
            ':klasse'      => $_POST['Klasse'] ?? '',
            ':district'    => $_POST['District'] ?? '',
            ':speltype'    => $_POST['Speltype'] ?? '',
            ':tafelnummer' => $_POST['Tafelnummer'] ?? '',
            ':arbitertijd' => $_POST['ArbiterTijd'] ?? '',
            ':spelerA'     => $_POST['SpelerA'] ?? '',
            ':spelerB'     => $_POST['SpelerB'] ?? '',
            ':uitslag'     => $_POST['Uitslag'] ?? '',
            ':opmerking'   => $_POST['Opmerking'] ?? '',
            ':id'          => $id
        ]);

        // Stuur direct terug naar het overzicht
        header('Location: index.php?status=updated');
        exit;
    } catch (PDOException $e) {
        $foutmelding = "Fout bij bijwerken: " . htmlspecialchars($e->getMessage());
    }
}

// Haal de huidige gegevens van deze wedstrijd op om in het formulier te tonen
$stmt = $pdo->prepare("SELECT * FROM Registratie WHERE PrimKey = :id");
$stmt->execute([':id' => $id]);
$rij = $stmt->fetch();

if (!$rij) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedstrijd Bewerken</title>
    <style>
        * { box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
        body { background-color: #f4f6f9; color: #333; margin: 0; padding: 15px; }
        .container { max-width: 850px; margin: 0 auto; background: #ffffff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; color: #1e293b; }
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
        .btn-group { display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap; }
        button, .btn-cancel { padding: 14px 20px; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; text-align: center; text-decoration: none; border: none; flex: 1; min-width: 140px; }
        .btn-save { background-color: #2563eb; color: white; }
        .btn-save:hover { background-color: #1d4ed8; }
        .btn-cancel { background-color: #e2e8f0; color: #334155; }
        .btn-cancel:hover { background-color: #cbd5e1; }
        .btn-delete { background-color: #dc2626; color: white; }
        .btn-delete:hover { background-color: #b91c1c; }
        .error { padding: 12px 15px; border-radius: 6px; margin-bottom: 20px; background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    </style>
</head>
<body>

<div class="container">
    <h1>Wedstrijd Bewerken</h1>

    <?php if (!empty($foutmelding)): ?>
        <div class="error"><?= $foutmelding ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="id" value="<?= htmlspecialchars($rij['PrimKey']) ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="Datum">Datum</label>
                <input type="date" id="Datum" name="Datum" value="<?= htmlspecialchars($rij['Datum']) ?>" required>
            </div>

            <div class="form-group">
                <label for="Locatie">Locatie</label>
                <input type="text" id="Locatie" name="Locatie" value="<?= htmlspecialchars($rij['Locatie']) ?>">
            </div>
            
            <div class="form-group">
                <label for="Klasse">Klasse</label>
                <input type="text" id="Klasse" name="Klasse" value="<?= htmlspecialchars($rij['Klasse'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="District">District</label>
                <input type="text" id="District" name="District" value="<?= htmlspecialchars($rij['District'] ?? '') ?>">
            </div>
    
            <div class="form-group">
                <label for="Speltype">Speltype</label>
                <select id="Speltype" name="Speltype" required>
                    <?php
                    $speltypes = ['Libre', 'Driebanden', 'Bandstoten', 'Kader 38/2', 'Kader 57/2', 'Libre Groot', 'Driebanden Groot'];
                    foreach ($speltypes as $type):
                        $selected = ($rij['Speltype'] === $type) ? 'selected' : '';
                    ?>
                        <option value="<?= $type ?>" <?= $selected ?>><?= $type ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="Tafelnummer">Tafelnummer</label>
                <select id="Tafelnummer" name="Tafelnummer" required>
                    <?php for ($i = 0; $i <= 12; $i++): 
                        $selected = ((int)$rij['Tafelnummer'] === $i) ? 'selected' : '';
                    ?>
                        <option value="<?= $i ?>" <?= $selected ?>>Tafel <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="ArbiterTijd">Arbiter / Tijd</label>
                <select id="ArbiterTijd" name="ArbiterTijd" required>
                    <?php
                    $tijden = ['1e helft', '2e helft', 'gehele partij', '2e arbiter', 'geen partij', 'onbekend'];
                    foreach ($tijden as $tijd):
                        $selected = ($rij['ArbiterTijd'] === $tijd) ? 'selected' : '';
                    ?>
                        <option value="<?= $tijd ?>" <?= $selected ?>><?= $tijd ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="Uitslag">Uitslag</label>
                <select id="Uitslag" name="Uitslag" required>
                    <?php
                    $uitslagen = ['2-0', '0-2', '1-1', 'onbekend'];
                    foreach ($uitslagen as $uitslag):
                        $selected = ($rij['Uitslag'] === $uitslag) ? 'selected' : '';
                    ?>
                        <option value="<?= $uitslag ?>" <?= $selected ?>><?= $uitslag ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="SpelerA">Speler A</label>
                <input type="text" id="SpelerA" name="SpelerA" value="<?= htmlspecialchars($rij['SpelerA']) ?>">
            </div>

            <div class="form-group">
                <label for="SpelerB">Speler B</label>
                <input type="text" id="SpelerB" name="SpelerB" value="<?= htmlspecialchars($rij['SpelerB']) ?>">
            </div>

            <div class="form-group full-width">
                <label for="Opmerking">Opmerking</label>
                <textarea id="Opmerking" name="Opmerking" rows="3"><?= htmlspecialchars($rij['Opmerking']) ?></textarea>
            </div>

            <div class="form-group full-width">
                <div class="btn-group">
                    <button type="submit" name="opslaan" class="btn-save">Wijzigingen opslaan</button>
                    <a href="index.php" class="btn-cancel">Annuleren</a>
                    <button type="submit" name="verwijderen" class="btn-delete" onclick="return confirm('Weet je zeker dat je deze wedstrijd wilt verwijderen?');">Verwijderen</button>
                </div>
            </div>
        </div>
    </form>
</div>

</body>
</html>

