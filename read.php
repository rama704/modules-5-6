<?php
require_once 'config.php';
$db = DatabasePDO::getInstance()->getConnection();

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) die("Invalid ID");

$id = (int)$_GET['id'];
$stmt = $db->prepare("SELECT * FROM Employees WHERE oid=?");
$stmt->execute([$id]);
$emp = $stmt->fetch();

if(!$emp) die("Employee not found");
?>

<h2>Employee Details</h2>
<p><strong>ID:</strong> <?php echo $emp['oid']; ?></p>
<p><strong>Name:</strong> <?php echo htmlspecialchars($emp['oName']); ?></p>
<p><strong>Address:</strong> <?php echo htmlspecialchars($emp['oAddress']); ?></p>
<p><strong>Salary:</strong> <?php echo $emp['oSalary']; ?></p>
<a href="index.php">Back to List</a>
