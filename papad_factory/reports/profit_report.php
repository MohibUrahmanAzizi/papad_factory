<?php
include '../includes/header.php';
include '../includes/functions.php';
include '../includes/db.php';

// Profit = Total Sales - (Material Cost + Expenses + Worker Salary)
$sales = $conn->query("SELECT SUM(total_amount) AS total_sales FROM sales")->fetch_assoc()['total_sales'];
$material_cost = $conn->query("SELECT SUM(total_price) AS total_cost FROM raw_material_inputs")->fetch_assoc()['total_cost'];
$expenses = $conn->query("SELECT SUM(afn_amount) AS total_expense FROM daily_expenses")->fetch_assoc()['total_expense'];
$worker_salary = $conn->query("SELECT SUM(total_salary) AS total_salary FROM production")->fetch_assoc()['total_salary'];

$profit = $sales - ($material_cost + $expenses + $worker_salary);
?>

<h2>Profit / Loss Report</h2>
<p>Total Sales: <?php echo $sales; ?> AFN</p>
<p>Material Cost: <?php echo $material_cost; ?> AFN</p>
<p>Expenses: <?php echo $expenses; ?> AFN</p>
<p>Worker Salary: <?php echo $worker_salary; ?> AFN</p>
<p><b>Net Profit: <?php echo $profit; ?> AFN</b></p>

<?php include '../includes/footer.php'; ?>
