<?php

require 'db.connectionmysqli.php';

$db = DatabaseMySQLi::getInstance();

$customers = $db->getAllcustomers();
print_r($customers);

try {
    // بداية المعاملة
    $db->beginTransaction();

    $db->execute(
        "INSERT INTO customers (customer_name, customer_email) VALUES (?, ?)",
        ['Lina', 'lina@mail.com']
    );

    $db->execute(
        "INSERT INTO customers (customer_name, customer_email) VALUES (?, ?)",
        ['aisha', 'aisha@mail.com']
    );

    $db->commit();

    echo "Customers added successfully!";
} catch (Exception $e) {
    $db->rollback();
    echo "Transaction failed: " . $e->getMessage();
}
?>