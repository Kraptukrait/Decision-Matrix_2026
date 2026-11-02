<?php
require_once __DIR__ . '/common.php';

require_login('admin');

$schema    = $SCHEMAS['test'];          // Tabellen: entscheidungstabelle / prioritaeten
$readonly  = false;
$pageTitle = 'Entscheidungsmatrix – Test';

require __DIR__ . '/board.php';
