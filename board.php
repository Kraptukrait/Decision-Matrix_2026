<?php
// ============================================================
// board.php – gemeinsame Tabellenlogik (Bearbeiten, Ansicht, Test)
// Erwartet von der aufrufenden Seite: $schema, $readonly, $pageTitle
// ============================================================

$conn = db();

function clamp10($v): int
{
    return max(1, min(10, (int)$v));
}

// ---------- Schreibzugriffe (nur auf der Bearbeiten-Seite) ----------
if (!$readonly && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        flash('error', 'Sitzung abgelaufen – bitte die Aktion erneut ausführen.');
    } else {
        $keys     = array_keys(CRITERIA);
        $colNames = array_map(fn($k) => $schema['cols'][$k], $keys);

        try {
            if (isset($_POST['create'])) {
                $thema = mb_substr(trim((string)($_POST['thema'] ?? '')), 0, 50);
                if ($thema === '') {
                    flash('error', 'Bitte einen Projektnamen eingeben.');
                } else {
                    $vals = array_map(fn($k) => clamp10($_POST[$k] ?? 5), $keys);
                    $conn->query(
                        "INSERT INTO {$schema['table']} ({$schema['thema']}, " . implode(', ', $colNames) . ") "
                        . "VALUES ('" . $conn->real_escape_string($thema) . "', " . implode(', ', $vals) . ")"
                    );
                    flash('success', 'Neues Thema erfolgreich angelegt!');
                }
            } elseif (isset($_POST['update'])) {
                $id   = (int)$_POST['update'];
                $rows = is_array($_POST['rows'] ?? null) ? $_POST['rows'] : [];
                $in   = is_array($rows[$id] ?? null) ? $rows[$id] : [];
                $vals = array_map(fn($k) => clamp10($in[$k] ?? 5), $keys);
                $set  = array_map(fn($c, $v) => "$c = $v", $colNames, $vals);
                $conn->query("UPDATE {$schema['table']} SET " . implode(', ', $set)
                    . " WHERE {$schema['pk']} = $id");
                flash('success', 'Änderungen erfolgreich gespeichert!');
            } elseif (isset($_POST['delete'])) {
                $id = (int)$_POST['delete'];
                $conn->query("DELETE FROM {$schema['table']} WHERE {$schema['pk']} = $id");
                flash('success', 'Datensatz erfolgreich gelöscht!');
            }
        } catch (mysqli_sql_exception $ex) {
            flash('error', 'Die Aktion konnte nicht gespeichert werden.');
        }
    }
    header('Location: ' . basename($_SERVER['SCRIPT_NAME']));
    exit;
}

// ---------- Daten laden ----------
$keys     = array_keys(CRITERIA);
$rows     = [];
$weights  = array_fill_keys($keys, 0);
$loadError = '';

try {
    $sel = implode(', ', array_map(fn($k) => "{$schema['cols'][$k]} AS $k", $keys));
    $rows = $conn->query(
        "SELECT {$schema['pk']} AS id, {$schema['thema']} AS thema, $sel FROM {$schema['table']}"
    )->fetch_all(MYSQLI_ASSOC);

    $wsel = implode(', ', array_map(fn($k) => "{$schema['wcols'][$k]} AS $k", $keys));
    $wrow = $conn->query("SELECT $wsel FROM {$schema['wtable']} LIMIT 1")->fetch_assoc();
    foreach ($keys as $k) {
        $weights[$k] = (int)($wrow[$k] ?? 0);
    }
} catch (mysqli_sql_exception $ex) {
    $loadError = 'Die Daten konnten nicht geladen werden. Bitte die Datenbank-Einstellungen prüfen.';
}

// Gesamtpunkte berechnen (gewichtete Summe) und auf 1–10 normieren für die Farbe
$maxPoints = 10 * array_sum($weights);
$list = [];
foreach ($rows as $r) {
    $sum = 0;
    foreach ($keys as $k) {
        $sum += (int)$r[$k] * $weights[$k];
    }
    $r['gesamt'] = $sum;
    $r['norm']   = $maxPoints > 0 ? max(1, min(10, (int)round($sum / $maxPoints * 10))) : 1;
    $list[] = $r;
}
usort($list, fn($a, $b) => $b['gesamt'] <=> $a['gesamt']);
$count = count($list);
$colspan = count($keys) + 3 + ($readonly ? 0 : 1);

page_start($pageTitle);
render_flashes();
?>

<!-- ===== Kopfbereich ===== -->
<section class="hero" data-reveal>
    <h1 class="hero-title">Projekt-Entscheidungsmatrix</h1>
    <p class="hero-subtitle" data-typewriter>
        Bewertung und Priorisierung von Physikprojektideen nach wissenschaftlichen Kriterien
    </p>
    <div class="stats">
        <div class="stat">
            <div class="stat-number"><?= $count ?></div>
            <div class="stat-label">Projekte</div>
        </div>
        <div class="stat">
            <div class="stat-number"><?= count(CRITERIA) ?></div>
            <div class="stat-label">Kriterien</div>
        </div>
        <div class="stat">
            <div class="stat-number">1–10</div>
            <div class="stat-label">Bewertungsskala</div>
        </div>
        <div class="stat">
            <div class="stat-number stat-icon"><?= $readonly ? '👁️' : '✏️' ?></div>
            <div class="stat-label"><?= $readonly ? 'Nur Ansicht' : 'Bearbeitung' ?></div>
        </div>
    </div>
</section>

<?php if ($loadError !== ''): ?>
    <div class="alert alert-error">⚠️ <?= e($loadError) ?></div>
<?php endif; ?>

<?php if (!$readonly): ?>
<!-- ===== Neues Thema anlegen (nur Admin) ===== -->
<section class="card" data-reveal>
    <h2 class="section-title">➕ Neues Thema anlegen</h2>
    <form method="post" class="create-form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label class="field field-thema">
            <span>Thema / Projekt</span>
            <input type="text" name="thema" maxlength="50" required
                   placeholder="Neue Projektidee …" class="text-input">
        </label>
        <?php foreach (CRITERIA as $k => $c): ?>
        <label class="field">
            <span><?= e($c['label']) ?><small><?= e($c['hint']) ?></small></span>
            <input type="number" class="num score-5" name="<?= $k ?>"
                   min="1" max="10" value="5" required>
        </label>
        <?php endforeach; ?>
        <button type="submit" name="create" value="1" class="btn btn-add">➕ Hinzufügen</button>
    </form>
</section>
<?php endif; ?>

<!-- ===== Tabelle / Karten ===== -->
<section class="card" data-reveal>
    <form method="post" class="board-form">
        <?php if (!$readonly): ?>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <?php endif; ?>

        <div class="table-wrap">
            <table class="board">
                <thead>
                    <tr>
                        <th>Rang</th>
                        <th>Thema / Projekt</th>
                        <?php foreach (CRITERIA as $c): ?>
                            <th><?= e($c['label']) ?><small><?= e($c['hint']) ?></small></th>
                        <?php endforeach; ?>
                        <th>Gesamt<small>max. <?= $maxPoints ?></small></th>
                        <?php if (!$readonly): ?><th>Aktionen</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php if ($count === 0): ?>
                    <tr><td class="empty" colspan="<?= $colspan ?>">Keine Projekte vorhanden.</td></tr>
                <?php else: foreach ($list as $i => $r):
                    $rank  = $i + 1;
                    $id    = (int)$r['id'];
                    $medal = $rank <= 3 ? 'medal-' . $rank : '';
                ?>
                    <tr class="<?= $medal ?>" style="--i: <?= $i ?>">
                        <td data-label="Rang"><span class="rank-badge"><?= $rank ?></span></td>
                        <td data-label="Thema" class="thema-cell"><?= e($r['thema']) ?></td>

                        <?php foreach (CRITERIA as $k => $c):
                            $v = clamp10($r[$k]);
                        ?>
                        <td data-label="<?= e($c['label']) ?>">
                            <?php if ($readonly): ?>
                                <span class="score-badge score-<?= $v ?>"><?= $v ?></span>
                            <?php else: ?>
                                <input class="num score-<?= $v ?>" type="number" min="1" max="10" required
                                       name="rows[<?= $id ?>][<?= $k ?>]" value="<?= $v ?>"
                                       aria-label="<?= e($c['label']) ?>">
                            <?php endif; ?>
                        </td>
                        <?php endforeach; ?>

                        <td data-label="Gesamt" class="total-cell">
                            <span class="total-badge score-<?= $r['norm'] ?>"><?= (int)$r['gesamt'] ?></span>
                            <small><?= $r['norm'] ?> / 10</small>
                        </td>

                        <?php if (!$readonly): ?>
                        <td data-label="Aktionen" class="actions">
                            <button type="submit" name="update" value="<?= $id ?>" class="btn btn-save">
                                💾 Speichern
                            </button>
                            <button type="submit" name="delete" value="<?= $id ?>" class="btn btn-delete"
                                    data-confirm="Möchten Sie das Projekt „<?= e($r['thema']) ?>“ wirklich löschen?&#10;Diese Aktion kann nicht rückgängig gemacht werden.">
                                🗑️ Löschen
                            </button>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </form>

    <?php if ($readonly): ?>
        <p class="view-note">ℹ️ Dies ist eine reine Ansichtsseite. Nur Administratoren können Projekte bearbeiten.</p>
    <?php endif; ?>
</section>

<!-- ===== Legende ===== -->
<section class="card" data-reveal>
    <h2 class="section-title">Bewertungsskala &amp; Legende</h2>
    <p class="legend-note">
        Die Farbe der Gesamtpunktzahl richtet sich nach dem Anteil an der maximal möglichen Punktzahl.
    </p>
    <div class="legend-grid">
        <div class="legend-item"><span class="score-badge score-10">10</span><span>Sehr gut (Excellent)</span></div>
        <div class="legend-item"><span class="score-badge score-8">8–9</span><span>Gut (Good)</span></div>
        <div class="legend-item"><span class="score-badge score-6">6–7</span><span>Befriedigend (Satisfactory)</span></div>
        <div class="legend-item"><span class="score-badge score-4">4–5</span><span>Ausreichend (Sufficient)</span></div>
        <div class="legend-item"><span class="score-badge score-2">1–3</span><span>Mangelhaft (Insufficient)</span></div>
    </div>
</section>

<?php page_end(); ?>
