<?php

require 'db.connectionmysqli.php';

$db = DatabaseMySQLi::getInstance();

$customers = $db->getAllcustomers();
print_r($customers);

try {
    $db->beginTransaction();

    $db->execute(
        "INSERT INTO customers (customer_name, customer_email) VALUES (?, ?)",
        ['doha', 'doha@mail.com']
    );

    $db->execute(
        "INSERT INTO customers (customer_name, customer_email) VALUES (?, ?)",
        ['abood', 'abood@mail.com']
    );

    $db->commit();
    echo "Customers added successfully!";
} catch (Exception $e) {
    $db->rollback();
    echo "Transaction failed: " . $e->getMessage();
}
?>