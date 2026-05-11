<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!isLoggedIn()) {
  echo json_encode(['success'=>false,'redirect'=>baseUrl('login.php')]); exit;
}
$pid = (int)($_POST['product_id'] ?? 0);
$qty = max(1, (int)($_POST['quantity'] ?? 1));
if (!$pid) { echo json_encode(['success'=>false,'message'=>'Invalid product']); exit; }
$exists = $pdo->prepare('SELECT id,quantity FROM cart WHERE user_id=? AND product_id=?');
$exists->execute([$_SESSION['user_id'],$pid]);
$row = $exists->fetch();
if ($row) {
  $pdo->prepare('UPDATE cart SET quantity=quantity+? WHERE id=?')->execute([$qty,$row['id']]);
} else {
  $pdo->prepare('INSERT INTO cart (user_id,product_id,quantity) VALUES (?,?,?)')->execute([$_SESSION['user_id'],$pid,$qty]);
}
echo json_encode(['success'=>true,'count'=>cartCount($pdo)]);
