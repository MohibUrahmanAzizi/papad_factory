<?php
require_once __DIR__ . '/../config/config.php';

if(!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'login.php'){
    header("Location: ../public/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ذکریا افغان د پاپړو شرکت</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>

<header>
    <div class="nav-container">
        <div class="logo">ذکریا افغان د پاپړو شرکت</div>
        <nav class="main-nav">
            <a href="../public/index.php">Dashboard</a>
            <a href="../modules/raw_materials.php">خام مواد</a>
            <a href="../modules/suppliers.php">Suppliers</a>
            <a href="../modules/purchases.php">Purchases</a>
            <a href="../modules/usage.php">Usage</a>
            <a href="../modules/waste.php">Waste</a>
            <a href="../modules/workers.php">Workers</a>
            <a href="../modules/production.php">Production</a>
            <a href="../modules/worker_payments.php">Payments</a>
            <a href="../modules/customers.php">Customers</a>
            <a href="../modules/sales.php">Sales</a>
            <a href="../modules/expenses.php">Expenses</a>
            <a href="../modules/money_keeper.php">Money Keeper</a>
            <a href="../reports/stock_report.php">Stock</a>
            <a href="../public/logout.php" class="logout">Logout</a>
        </nav>
    </div>
</header>

<div class="container">
