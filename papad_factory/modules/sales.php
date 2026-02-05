<?php
include '../includes/header.php';
require_once __DIR__ . '/../config/config.php';
if(!isset($_SESSION['user_id'])){ header("Location: ../public/login.php"); exit; }

// Add Sale
if(isset($_POST['add'])){
    $customer_id = $_POST['customer_id'];
    $total_sacks = $_POST['total_sacks'];
    $weight_per_sack = $_POST['weight_per_sack'];
    $price_per_kg = $_POST['price_per_kg'];
    $total_amount = $total_sacks * $weight_per_sack * $price_per_kg;
    $conn->query("INSERT INTO sales (customer_id, total_sacks, weight_per_sack, price_per_kg, total_amount) VALUES ($customer_id,$total_sacks,$weight_per_sack,$price_per_kg,$total_amount)");
}

$customers = $conn->query("SELECT * FROM customers");
$sales = $conn->query("SELECT s.*, c.name AS customer FROM sales s JOIN customers c ON s.customer_id=c.id");
?>

<h2>Sales</h2>
<form method="POST">
Customer: <select name="customer_id"><?php while($c=$customers->fetch_assoc()){ ?>
<option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
<?php } ?></select><br>
Total Sacks: <input type="number" name="total_sacks" required><br>
Weight per Sack (KG): <input type="number" name="weight_per_sack" step="0.01" required><br>
Price per KG: <input type="number" name="price_per_kg" step="0.01" required><br>
<input type="submit" name="add" value="Add Sale">
</form>

<table border="1">
<tr><th>ID</th><th>Customer</th><th>Total Sacks</th><th>Weight/Sack</th><th>Price/KG</th><th>Total Amount</th></tr>
<?php while($row=$sales->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['customer']; ?></td>
<td><?php echo $row['total_sacks']; ?></td>
<td><?php echo $row['weight_per_sack']; ?></td>
<td><?php echo $row['price_per_kg']; ?></td>
<td><?php echo $row['total_amount']; ?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
