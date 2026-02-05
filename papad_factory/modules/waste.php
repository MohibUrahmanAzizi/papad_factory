<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../public/login.php");
    exit;
}
?>

<?php
include '../includes/header.php';
include '../includes/db.php';
require_once __DIR__ . '/../config/config.php';


if(isset($_POST['add'])){
    $material_id = $_POST['material_id'];
    $quantity_kg = $_POST['quantity_kg'];
    $waste_date = $_POST['waste_date'];
    $reason = $_POST['reason'];
    $conn->query("INSERT INTO material_waste (material_id, quantity_kg, waste_date, reason) VALUES ($material_id, $quantity_kg, '$waste_date', '$reason')");
    echo "<p>Waste Recorded!</p>";
}

$res = $conn->query("SELECT mw.id, rm.name AS material, mw.quantity_kg, mw.waste_date, mw.reason
FROM material_waste mw
JOIN raw_materials rm ON mw.material_id=rm.id");
?>

<h2>Material Waste</h2>
<form method="POST">
Material:
<select name="material_id">
<?php
$resm = $conn->query("SELECT * FROM raw_materials");
while($rowm = $resm->fetch_assoc()){
    echo "<option value='{$rowm['id']}'>{$rowm['name']}</option>";
}
?>
</select><br>
Quantity (KG): <input type="number" step="0.01" name="quantity_kg" required><br>
Date: <input type="date" name="waste_date" required><br>
Reason: <input type="text" name="reason"><br>
<input type="submit" name="add" value="Add Waste">
</form>

<table border="1">
<tr><th>ID</th><th>Material</th><th>Quantity KG</th><th>Date</th><th>Reason</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo $row['material'];?></td>
<td><?php echo $row['quantity_kg'];?></td>
<td><?php echo $row['waste_date'];?></td>
<td><?php echo $row['reason'];?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
