<?php
require_once __DIR__ . '/common.php';

require_login();                        // jeder angemeldete Nutzer

$schema    = $SCHEMAS['main'];
$readonly  = true;
$pageTitle = 'Entscheidungsmatrix – Ansicht';

require __DIR__ . '/board.php';
