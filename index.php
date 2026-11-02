<?php
require_once __DIR__ . '/common.php';
start_session();

// Benutzer und Rollen.
// Hinweis: Passwörter sind hier noch im Klartext. Für echten Einsatz besser
// password_hash() beim Anlegen und password_verify() beim Login verwenden.
$users = [
    'admin'    => ['password' => 'geheim123',   'role' => 'admin',    'name' => 'Administrator'],
    'schueler' => ['password' => 'schueler123', 'role' => 'schueler', 'name' => 'Schüler'],
];

// Bereits angemeldet -> direkt weiter
if (!empty($_SESSION['loggedin'])) {
    header('Location: ' . (($_SESSION['role'] ?? '') === 'admin' ? 'matrix.php' : 'ansicht.php'));
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Bitte Benutzername und Passwort eingeben!';
    } elseif (isset($users[$username]) && hash_equals($users[$username]['password'], $password)) {
        session_regenerate_id(true);
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['role']     = $users[$username]['role'];
        $_SESSION['name']     = $users[$username]['name'];

        $target  = $_SESSION['role'] === 'admin' ? 'matrix.php' : 'ansicht.php';
        $success = 'Login erfolgreich! Weiterleitung …';
        header('Refresh: 2; URL=' . $target);
    } else {
        $error = 'Ungültige Anmeldedaten!';
    }
}

page_start('Login – Entscheidungsmatrix', false);
?>

<section class="login-wrap" data-reveal>
    <div class="card login-card">
        <h1 class="hero-title login-title">🔐 Anmelden</h1>
        <p class="hero-subtitle">Wählen Sie Ihre Rolle für den Zugang zur Entscheidungsmatrix</p>

        <div class="role-options">
            <button type="button" class="role-option role-admin" data-fill-user="admin">
                <span class="role-icon" aria-hidden="true">🛡️</span>
                <strong>Administrator</strong>
                <span>Vollzugriff mit Bearbeitungsrechten</span>
            </button>
            <button type="button" class="role-option role-schueler" data-fill-user="schueler">
                <span class="role-icon" aria-hidden="true">🎓</span>
                <strong>Schüler</strong>
                <span>Nur Ansicht ohne Bearbeitungsrechte</span>
            </button>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error">⚠️ <?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($success !== ''): ?>
            <div class="alert alert-success">✅ <?= e($success) ?></div>
        <?php endif; ?>

        <form method="post" id="loginForm" class="login-form">
            <label class="field">
                <span>👤 Benutzername</span>
                <input type="text" name="username" id="username" class="text-input"
                       placeholder="Benutzername eingeben" required autocomplete="username">
            </label>
            <label class="field">
                <span>🔑 Passwort</span>
                <input type="password" name="password" id="password" class="text-input"
                       placeholder="Passwort eingeben" required autocomplete="current-password">
            </label>
            <button type="submit" class="btn btn-save btn-block">➡️ Anmelden</button>
        </form>

        <p class="notice">⚠️ Dieser Bereich ist nur für autorisierte Personen.</p>
    </div>
</section>

<?php page_end(); ?>
