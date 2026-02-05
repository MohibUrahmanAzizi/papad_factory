<?php
include '../includes/header.php';
require_once __DIR__ . '/../config/config.php';
if(!isset($_SESSION['user_id'])){ header("Location: ../public/login.php"); exit; }

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $conn->query("INSERT INTO suppliers (name, phone) VALUES ('$name', '$phone')");
}

$res = $conn->query("SELECT * FROM suppliers");
?>

<h2>Suppliers</h2>
<form method="POST">
Name: <input type="text" name="name" required>
Phone: <input type="text" name="phone">
<input type="submit" name="add" value="Add Supplier">
</form>

<table border="1">
<tr><th>ID</th><th>Name</th><th>Phone</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
