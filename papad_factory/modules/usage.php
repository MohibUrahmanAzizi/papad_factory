<?php
include '../includes/header.php';
require_once __DIR__ . '/../config/config.php';

if(!isset($_SESSION['user_id'])){ header("Location: ../public/login.php"); exit; }

if(isset($_POST['add'])){
    $material_id = $_POST['material_id'];
    $quantity_kg = $_POST['quantity_kg'];
    $date = $_POST['usage_date'];
    $conn->query("INSERT INTO raw_material_usage (material_id, quantity_kg, usage_date) VALUES ($material_id,$quantity_kg,'$date')");
}

$materials = $conn->query("SELECT * FROM raw_materials");
$usage = $conn->query("SELECT u.*, m.name AS material FROM raw_material_usage u JOIN raw_materials m ON u.material_id=m.id");
?>

<h2>Raw Material Usage</h2>
<form method="POST">
Material: <select name="material_id"><?php while($m=$materials->fetch_assoc()){ ?>
<option value="<?php echo $m['id']; ?>"><?php echo $m['name']; ?></option>
<?php } ?></select><br>
Quantity (Sack): <input type="number" name="quantity_kg" step="0.01" required><br>
Date: <input type="date" name="usage_date" required><br>
<input type="submit" name="add" value="Add Usage">
</form>

<table border="1">
<tr><th>ID</th><th>Material</th><th>Quantity (Sack)</th><th>Date</th></tr>
<?php while($row=$usage->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['material']; ?></td>
<td><?php echo $row['quantity_kg']; ?></td>
<td><?php echo $row['usage_date']; ?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
