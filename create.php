<?php
require_once 'config.php';
$db = DatabasePDO::getInstance()->getConnection();

if(isset($_POST['submit'])) {
    $name = htmlspecialchars(trim($_POST['oName']));
    $address = htmlspecialchars(trim($_POST['oAddress']));
    $salary = $_POST['oSalary'];

    if($name && $address && is_numeric($salary)) {
        $stmt = $db->prepare("INSERT INTO Employees (oName, oAddress, oSalary) VALUES (?, ?, ?)");
        $stmt->execute([$name, $address, $salary]);
        header("Location: index.php");
        exit;
    } else {
        $error = "Please fill all fields correctly.";
    }
}
?>

<h2>Add New Employee</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    <label>Name:</label><input type="text" name="oName" required><br>
    <label>Address:</label><input type="text" name="oAddress" required><br>
    <label>Salary:</label><input type="number" name="oSalary" step="0.01" required><br>
    <button type="submit" name="submit">Add Employee</button>
</form>
