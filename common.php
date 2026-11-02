<?php

// ---------- 1. Datenbank-Zugang ----------
// Lokal (XAMPP / WAMP):
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'data_physik';

// ---------- 2. Bewertungskriterien ----------
const CRITERIA = [
    'preis'  => ['label' => 'Kosten',         'hint' => '1=hoch, 10=niedrig'],
    'aha'    => ['label' => 'Aha-Moment',     'hint' => '1=gering, 10=hoch'],
    'umsetz' => ['label' => 'Umsetzbarkeit',  'hint' => '1=schwer, 10=einfach'],
    'rueck'  => ['label' => 'Rückbaubarkeit', 'hint' => '1=schwer, 10=einfach'],
    'zeit'   => ['label' => 'Zeitaufwand',    'hint' => '1=hoch, 10=niedrig'],
];

// ---------- 3. Spaltennamen der Tabellen ----------
// Hier steht, welche Spalte in welcher Tabelle liegt.
$SCHEMAS = [
    'main' => [
        'table'  => 'tbl_entscheidungstabelle',
        'pk'     => 'pk_id_entscheidungstabelle',
        'thema'  => 'entscheidungstabelle_thema',
        'cols'   => [
            'preis'  => 'entscheidungstabelle_preis',
            'aha'    => 'entscheidungstabelle_aha_moment',
            'umsetz' => 'entscheidungstabelle_umsetzbarkeit',
            'rueck'  => 'entscheidungstabelle_rueckbaubarkeit',
            'zeit'   => 'entscheidungstabelle_zeitaufwand',
        ],
        'wtable' => 'tbl_prioritaeten',
        'wcols'  => [
            'preis'  => 'prioritaeten_preis',
            'aha'    => 'prioritaeten_aha_moment',
            'umsetz' => 'prioritaeten_umsetzbarkeit',
            'rueck'  => 'prioritaeten_rueckbaubarkeit',
            'zeit'   => 'prioritaeten_zeitaufwand',
        ],
    ],
    'test' => [
        'table'  => 'entscheidungstabelle',
        'pk'     => 'id',
        'thema'  => 'thema',
        'cols'   => [
            'preis'  => 'preis',
            'aha'    => 'aha_moment',
            'umsetz' => 'umsetzbarkeit',
            'rueck'  => 'rueckbaubarkeit',
            'zeit'   => 'zeitaufwand',
        ],
        'wtable' => 'prioritaeten',
        'wcols'  => [
            'preis'  => 'preis',
            'aha'    => 'aha_moment',
            'umsetz' => 'umsetzbarkeit',
            'rueck'  => 'rueckbaubarkeit',
            'zeit'   => 'zeitaufwand',
        ],
    ],
];

// ---------- 4. Grundfunktionen ----------

/** HTML-sicher ausgeben */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Verbindung zur Datenbank (wird nur einmal aufgebaut) */
function db(): mysqli
{
    static $conn = null;
    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $ex) {
            http_response_code(500);
            exit('Die Datenbank ist momentan nicht erreichbar.');
        }
    }
    return $conn;
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/** Seite nur für angemeldete Nutzer (optional nur für eine Rolle) */
function require_login(?string $role = null): void
{
    start_session();
    if (empty($_SESSION['loggedin'])) {
        header('Location: index.php');
        exit;
    }
    if ($role !== null && (($_SESSION['role'] ?? '') !== $role)) {
        header('Location: ansicht.php');
        exit;
    }
}

/** Schutz gegen fremde Formular-Absendungen */
function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_ok(): bool
{
    start_session();
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

/** Meldung merken und nach dem Redirect anzeigen */
function flash(string $type, string $msg): void
{
    start_session();
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function take_flashes(): array
{
    start_session();
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function toast_html(string $type, string $msg): string
{
    $icon = $type === 'success' ? '✅' : '⚠️';
    return '<div class="toast toast-' . e($type) . '">'
        . '<span aria-hidden="true">' . $icon . '</span>'
        . '<span>' . e($msg) . '</span></div>';
}

function render_flashes(): void
{
    $items = take_flashes();
    if (!$items) {
        return;
    }
    echo '<div class="toast-stack" role="status">';
    foreach ($items as $f) {
        echo toast_html($f['type'], $f['msg']);
    }
    echo '</div>';
}

/** Kopfbereich ausgeben */
function page_start(string $title, bool $withNav = true): void
{
    start_session();
    $loggedIn = !empty($_SESSION['loggedin']);
    $isAdmin  = $loggedIn && (($_SESSION['role'] ?? '') === 'admin');
    $current  = basename($_SERVER['SCRIPT_NAME']);
    ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>
<body>
<canvas class="bg-canvas" aria-hidden="true"></canvas>

<header class="site-header">
    <div class="header-inner">
        <div class="brand">
            <div class="logo" aria-hidden="true">🧠</div>
            <div class="brand-text">Entscheidungsmatrix</div>
        </div>
        <?php if ($withNav && $loggedIn): ?>
        <nav class="nav">
            <span class="nav-user">👤 <?= e($_SESSION['name'] ?? '') ?></span>
            <?php if ($isAdmin): ?>
                <a href="matrix.php" class="<?= $current === 'matrix.php' ? 'active' : '' ?>">✏️ Bearbeiten</a>
                <a href="ansicht.php" class="<?= $current === 'ansicht.php' ? 'active' : '' ?>">👁️ Ansicht</a>
            <?php endif; ?>
            <a href="logout.php" class="nav-logout">🚪 Abmelden</a>
        </nav>
        <?php endif; ?>
    </div>
</header>

<main class="container">
<?php
}

/** Fußbereich ausgeben */
function page_end(): void
{
    ?>
</main>

<footer class="site-footer">
    <div class="footer-card">
        <h3>🏆 Wissenschaftliche Entscheidungsmatrix</h3>
        <p>Entwickelt für optimale Projektauswahl basierend auf multiplen Kriterien</p>
    </div>
    <p class="copyright">Entscheidungsmatrix v3.0 • <?= date('Y') ?></p>
</footer>
</body>
</html>
<?php
}
