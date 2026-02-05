<?php
include '../includes/header.php';
include '../includes/db.php';

$res = $conn->query("SELECT s.id, c.name AS customer, s.total_sacks, s.sack_weight_kg, s.price_per_kg, s.total_amount, s.sale_date
FROM sales s
JOIN customers c ON s.customer_id=c.id");
?>

<h2>Sales Report</h2>
<table border="1">
<tr><th>Customer</th><th>Sacks</th><th>Weight</th><th>Price/KG</th><th>Total</th><th>Date</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['customer'];?></td>
<td><?php echo $row['total_sacks'];?></td>
<td><?php echo $row['sack_weight_kg'];?></td>
<td><?php echo $row['price_per_kg'];?></td>
<td><?php echo $row['total_amount'];?></td>
<td><?php echo $row['sale_date'];?></td>
</tr>
<?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
