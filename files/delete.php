<?php
require 'db.php';
require 'auth.php';
checkAdmin();

$id = $_GET['id'] ?? '';
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM kniga WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: glavnaya.php");
exit;
?>