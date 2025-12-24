<?php
require_once 'config.php';
$db = DatabasePDO::getInstance()->getConnection();

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) die("Invalid ID");

$id = (int)$_GET['id'];

$stmt = $db->prepare("DELETE FROM Employees WHERE oid=?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>