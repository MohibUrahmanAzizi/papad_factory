<?php
include '../includes/header.php';
require_once __DIR__ . '/../config/config.php';


if(!isset($_SESSION['user_id'])){
    header("Location: ../public/login.php");
    exit;
}

// Add Raw Material
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $conn->query("INSERT INTO raw_materials (name) VALUES ('$name')");
}

// Fetch all materials
$res = $conn->query("SELECT * FROM raw_materials");
?>

<h2>Raw Materials</h2>
<form method="POST">
<input type="text" name="name" placeholder="Material Name" required>
<input type="submit" name="add" value="Add Material">
</form>

<table border="1">
<tr><th>ID</th><th>Name</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
