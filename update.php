<?php
require_once 'config.php';
$db = DatabasePDO::getInstance()->getConnection();

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) die("Invalid ID");
$id = (int)$_GET['id'];

// Fetch employee
$stmt = $db->prepare("SELECT * FROM Employees WHERE oid=?");
$stmt->execute([$id]);
$emp = $stmt->fetch();
if(!$emp) die("Employee not found");

if(isset($_POST['submit'])) {
    $name = htmlspecialchars(trim($_POST['oName']));
    $address = htmlspecialchars(trim($_POST['oAddress']));
    $salary = $_POST['oSalary'];

    if($name && $address && is_numeric($salary)) {
        $stmt = $db->prepare("UPDATE Employees SET oName=?, oAddress=?, oSalary=? WHERE oid=?");
        $stmt->execute([$name, $address, $salary, $id]);
        header("Location: index.php");
        exit;
    } else {
        $error = "Please fill all fields correctly.";
    }
}
?>

<h2>Edit Employee</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    <label>Name:</label><input type="text" name="oName" value="<?php echo htmlspecialchars($emp['oName']); ?>" required><br>
    <label>Address:</label><input type="text" name="oAddress" value="<?php echo htmlspecialchars($emp['oAddress']); ?>" required><br>
    <label>Salary:</label><input type="number" name="oSalary" step="0.01" value="<?php echo $emp['oSalary']; ?>" required><br>
    <button type="submit" name="submit">Update Employee</button>
</form>
