<?php
require_once __DIR__ . '/common.php';

require_login('admin');                 // nur Administratoren dürfen bearbeiten

$schema    = $SCHEMAS['main'];
$readonly  = false;
$pageTitle = 'Entscheidungsmatrix – Bearbeiten';

require __DIR__ . '/board.php';
