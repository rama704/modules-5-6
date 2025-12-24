<?php
require_once '..\module 9\db.connectionmysqli.php';

if (isset($_POST['submit'])) {
    // تنظيف البيانات
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message']));

    // التحقق من صحة البيانات
    if (!empty($name) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $db = DatabaseMySQLi::getInstance();
        $sql = "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)";
        $success = $db->execute($sql, [$name, $email, $message]);

        if ($success) {
            echo "<p style='color:green;'>Message sent successfully!</p>";
        } else {
            echo "<p style='color:red;'>Failed to send message.</p>";
        }
    } else {
        echo "<p style='color:red;'>Please enter valid name, email, and message.</p>";
    }
}
?>

<!-- HTML Form -->
<form method="post" action="">
    <label>Name:</label>
    <input type="text" name="name" required minlength="2" maxlength="100">

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Message:</label>
    <textarea name="message" required minlength="5"></textarea>

    <button type="submit" name="submit">Send Message</button>
</form>
