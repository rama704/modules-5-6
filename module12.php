<?php
require_once '..\module 9\db.connectionmysqli.php';

$db = DatabaseMySQLi::getInstance();
$conn = $db->getConnection();

// 📌 التأكد من وجود id في الرابط
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid customer ID.");
}

$customer_id = (int)$_GET['id'];

// 📌 Fetch بيانات المستخدم
$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();

if (!$customer) {
    die("Customer not found.");
}

// 📌 معالجة الفورم عند الإرسال
if (isset($_POST['submit'])) {
    $name = htmlspecialchars(trim($_POST['customer_name']));
    $email = filter_var(trim($_POST['customer_email']), FILTER_SANITIZE_EMAIL);

    // Validation
    if (empty($customer['customer_name']) || !filter_var($customer['customer_email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email.";
    } else {
        $update_stmt = $conn->prepare("UPDATE customers SET customer_name = ?, customer_email = ? WHERE customer_id = ?");
        $update_stmt->bind_param("ssi", $name, $email, $customer_id);
        if ($update_stmt->execute()) {
            // ✅ تحديث ناجح
            $success = "Customer updated successfully!";
            header("Refresh:2; url=customers_list.php");
        } else {
            $error = "Update failed. Please try again.";
        }
    }
}
?>

<!-- HTML Form -->
<h2>Edit Customer</h2>

<?php if(isset($error)): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if(isset($success)): ?>
    <p style="color:green;"><?php echo $success; ?></p>
<?php endif; ?>

<form method="post" action="">
    <label>Name:</label>
    <input type="text" name="customer_name" value="<?php echo htmlspecialchars($customer['customer_name']); ?>" required>
    <label>Email:</label>
    <input type="email" name="customer_email" value="<?php echo htmlspecialchars($customer['customer_email']); ?>" required>

    <button type="submit" name="submit">Update Customer</button>
</form>
