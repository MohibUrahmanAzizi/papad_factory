<?php
include '../includes/header.php';
include '../includes/db.php';

$res = $conn->query("SELECT rm.id, rm.name, 
SUM(rmi.sacks*50) AS total_input_kg,
SUM(ru.quantity_kg) AS total_usage_kg,
SUM(mw.quantity_kg) AS total_waste_kg,
(SUM(rmi.sacks*50) - SUM(ru.quantity_kg) - SUM(mw.quantity_kg)) AS stock_balance_kg
FROM raw_materials rm
LEFT JOIN raw_material_inputs rmi ON rm.id=rmi.material_id
LEFT JOIN raw_material_usage ru ON rm.id=ru.material_id
LEFT JOIN material_waste mw ON rm.id=mw.material_id
GROUP BY rm.id");
?>

<h2>Stock Report</h2>
<table border="1">
<tr><th>Material</th><th>Total Input (KG)</th><th>Used (KG)</th><th>Waste (KG)</th><th>Stock Balance (KG)</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name'];?></td>
<td><?php echo $row['total_input_kg'];?></td>
<td><?php echo $row['total_usage_kg'];?></td>
<td><?php echo $row['total_waste_kg'];?></td>
<td><?php echo $row['stock_balance_kg'];?></td>
</tr>
<?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
