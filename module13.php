<?php
session_start();
require_once '..\module 9\db.connectionmysqli.php';

$db = DatabaseMySQLi::getInstance();
$conn = $db->getConnection();

// إنشاء Token لحماية الحذف (CSRF)
if (!isset($_SESSION['delete_token'])) {
    $_SESSION['delete_token'] = bin2hex(random_bytes(16));
}

$result = $conn->query("SELECT * FROM customers");
?>

<h2>Customers List</h2>

<?php if(isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <p style="color:green;">Customer deleted successfully!</p>
<?php endif; ?>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['customer_id']); ?></td>
        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
        <td>
            <a href="edit_customer.php?id=<?php echo $row['customer_id']; ?>">Edit</a> |
            <a href="delete_customer.php?id=<?php echo $row['customer_id']; ?>&token=<?php echo $_SESSION['delete_token']; ?>" 
               onclick="return confirm('Are you sure you want to delete this customer?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
