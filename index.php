<?php
require_once 'config.php';
$db = DatabasePDO::getInstance()->getConnection();

// Fetch all employees
$stmt = $db->query("SELECT * FROM Employees");
$employees = $stmt->fetchAll();
?>

<h2>Employees List</h2>
<a href="create.php">Add New Employee</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Address</th>
        <th>Salary</th>
        <th>Actions</th>
    </tr>
    <?php foreach($employees as $emp): ?>
    <tr>
        <td><?php echo htmlspecialchars($emp['oid']); ?></td>
        <td><?php echo htmlspecialchars($emp['oName']); ?></td>
        <td><?php echo htmlspecialchars($emp['oAddress']); ?></td>
        <td><?php echo htmlspecialchars($emp['oSalary']); ?></td>
        <td>
            <a href="read.php?id=<?php echo $emp['oid']; ?>">View</a> |
            <a href="update.php?id=<?php echo $emp['oid']; ?>">Edit</a> |
            <a href="delete.php?id=<?php echo $emp['oid']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
