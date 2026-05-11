<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!isLoggedIn()) { echo json_encode(['success'=>false]); exit; }
$cid = (int)($_POST['cart_id'] ?? 0);
$qty = max(1, (int)($_POST['quantity'] ?? 1));
$pdo->prepare('UPDATE cart SET quantity=? WHERE id=? AND user_id=?')->execute([$qty,$cid,$_SESSION['user_id']]);
echo json_encode(['success'=>true]);
