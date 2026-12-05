<?php
require 'auth.php';
require 'db.php';

// Bepaal het gewenste formaat via de URL (standaard 'csv', of 'excel')
$formaat = $_GET['formaat'] ?? 'csv';
$datumVandaag = date('Y-m-d');

try {
    // Haal alle wedstrijden op uit de database
    $stmt = $pdo->query("SELECT Datum, Locatie, Klasse, District, Speltype, Tafelnummer, ArbiterTijd, SpelerA, SpelerB, Uitslag, Opmerking FROM Registratie ORDER BY Datum DESC");
    $rijen = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Fout bij ophalen van gegevens: " . htmlspecialchars($e->getMessage()));
}

if ($formaat === 'excel') {
    // --- EXPORT NAAR EXCEL (.xls) ---
    $bestandsnaam = "wedstrijden_" . $datumVandaag . ".xls";
    
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=\"$bestandsnaam\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    // UTF-8 BOM zodat Excel speciale tekens goed weergeeft
    echo "\xEF\xBB\xBF";
    
    // Bouw een HTML-tabel die Excel direct als werkblad opent
    echo '<table border="1">';
    echo '<tr>
            <th style="background-color:#f0f0f0;">Datum</th>
            <th style="background-color:#f0f0f0;">Locatie</th>
            <th style="background-color:#f0f0f0;">Klasse</th>
            <th style="background-color:#f0f0f0;">District</th>
            <th style="background-color:#f0f0f0;">Speltype</th>
            <th style="background-color:#f0f0f0;">Tafelnummer</th>
            <th style="background-color:#f0f0f0;">Arbiter / Tijd</th>
            <th style="background-color:#f0f0f0;">Speler A</th>
            <th style="background-color:#f0f0f0;">Speler B</th>
            <th style="background-color:#f0f0f0;">Uitslag</th>
            <th style="background-color:#f0f0f0;">Opmerking</th>
          </tr>';

    foreach ($rijen as $rij) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($rij['Datum'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($rij['Locatie'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($rij['Klasse'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($rij['District'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($rij['Speltype'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($rij['Tafelnummer'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($rij['ArbiterTijd'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($rij['SpelerA'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($rij['SpelerB'] ?? '') . '</td>';
        // Voeg een spatie of tekst-opmaak toe zodat Excel "2-0" niet verandert in "2 februari"
        echo '<td style="mso-number-format:\'\@\';">' . htmlspecialchars($rij['Uitslag'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($rij['Opmerking'] ?? '') . '</td>';
        echo '</tr>';
    }
    echo '</table>';
    exit;

} else {
    // --- EXPORT NAAR CSV (.csv) ---
    $bestandsnaam = "wedstrijden_" . $datumVandaag . ".csv";
    
    header('Content-Type: text/csv; charset=utf-8');
    header("Content-Disposition: attachment; filename=\"$bestandsnaam\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    $output = fopen('php://output', 'w');

    // UTF-8 BOM voor Nederlandse Excel-compatibiliteit
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // Kolomkoppen schrijven (gescheiden met puntkomma voor NL Excel)
    fputcsv($output, ['Datum', 'Locatie', 'Klasse', 'District', 'Speltype', 'Tafelnummer', 'ArbiterTijd', 'SpelerA', 'SpelerB', 'Uitslag', 'Opmerking'], ';');

    // Data per rij wegschrijven
    foreach ($rijen as $rij) {
        // Zet een tab-teken of apostrof voor uitslagen zoals 2-0 zodat Excel er geen datum van maakt
        $uitslag = $rij['Uitslag'] ?? '';
        
        fputcsv($output, [
            $rij['Datum'] ?? '',
            $rij['Locatie'] ?? '',
            $rij['Klasse'] ?? '',
            $rij['District'] ?? '',
            $rij['Speltype'] ?? '',
            $rij['Tafelnummer'] ?? '',
            $rij['ArbiterTijd'] ?? '',
            $rij['SpelerA'] ?? '',
            $rij['SpelerB'] ?? '',
            $uitslag,
            $rij['Opmerking'] ?? ''
        ], ';');
    }

    fclose($output);
    exit;
}
?>

