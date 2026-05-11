<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!isLoggedIn()) { echo json_encode(['success'=>false]); exit; }
$cid = (int)($_POST['cart_id'] ?? 0);
$pdo->prepare('DELETE FROM cart WHERE id=? AND user_id=?')->execute([$cid,$_SESSION['user_id']]);
echo json_encode(['success'=>true]);
