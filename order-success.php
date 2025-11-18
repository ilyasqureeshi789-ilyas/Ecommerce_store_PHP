<?php
// This must be the VERY FIRST LINE
include 'config.php';

// Check if order was successfully placed - BEFORE any output
if (!isset($_SESSION['order_success']) || !$_SESSION['order_success']) {
    redirect('products.php');
}

$order_id = $_GET['order_id'] ?? 0;

// Get order details
$order_stmt = $pdo->prepare("
    SELECT o.*, u.name as customer_name, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$order_stmt->execute([$order_id]);
$order = $order_stmt->fetch();

// Get order items
$order_items = $pdo->prepare("
    SELECT oi.*, p.name, p.brand 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$order_items->execute([$order_id]);
$order_items = $order_items->fetchAll();

// Clear the success flag
unset($_SESSION['order_success']);

// NOW include header
$page_title = "Order Successful - " . SITE_NAME;
include 'header.php';
?>

<!-- Rest of your order-success.php content remains the same -->