<?php
session_start();

// Kies hier jouw eigen wachtwoord
$geheimWachtwoord = 'wachtwoord';

// Uitloggen als er op uitloggen is geklikt
if (isset($_GET['uitloggen'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Controleren of het wachtwoord zojuist is ingevuld
$loginFout = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['inlog_wachtwoord'])) {
    if ($_POST['inlog_wachtwoord'] === $geheimWachtwoord) {
        $_SESSION['ingelogd'] = true;
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $loginFout = 'Onjuist wachtwoord. Probeer het opnieuw.';
    }
}

// Als de bezoeker nog niet is ingelogd, toon het inlogscherm en stop de rest van de pagina
if (empty($_SESSION['ingelogd'])) {
    ?>
    <!DOCTYPE html>
    <html lang="nl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inloggen - Wedstrijd Registratie</title>
        <style>
            * { box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
            body { background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; padding: 15px; }
            .login-box { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); width: 100%; max-width: 380px; }
            h2 { margin-top: 0; color: #1e293b; text-align: center; }
            input[type="password"] { width: 100%; padding: 12px; margin: 10px 0 15px 0; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 16px; }
            button { width: 100%; padding: 12px; background-color: #2563eb; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; }
            button:hover { background-color: #1d4ed8; }
            .error { background-color: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.9rem; text-align: center; }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h2>Arbiter Login</h2>
            <?php if ($loginFout): ?>
                <div class="error"><?= htmlspecialchars($loginFout) ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <label for="inlog_wachtwoord" style="font-weight: 600; color: #475569; font-size: 0.9rem;">Wachtwoord</label>
                <input type="password" id="inlog_wachtwoord" name="inlog_wachtwoord" placeholder="Voer wachtwoord in..." required autofocus>
                <button type="submit">Inloggen</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>

