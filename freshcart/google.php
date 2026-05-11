<?php
// Convenience redirect — some OAuth setups call /google.php at the project root.
require_once __DIR__ . '/includes/functions.php';
$qs = $_SERVER['QUERY_STRING'] ?? '';
header('Location: ' . baseUrl('api/google_login.php') . ($qs ? ('?' . $qs) : ''));
exit;
