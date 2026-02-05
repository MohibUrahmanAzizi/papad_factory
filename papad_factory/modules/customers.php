<?php
include '../includes/header.php';
require_once __DIR__ . '/../config/config.php';

if(!isset($_SESSION['user_id'])){ header("Location: ../public/login.php"); exit; }

// Add Customer
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $total = 0; $received = 0; $remind = 0;
    $conn->query("INSERT INTO customers (name, phone, location, total, received_money, remind_money) VALUES ('$name','$phone','$location',$total,$received,$remind)");
}

// Fetch customers
$customers = $conn->query("SELECT * FROM customers");
?>

<h2>Customers</h2>
<form method="POST">
Name: <input type="text" name="name" required><br>
Phone: <input type="text" name="phone"><br>
Location: <input type="text" name="location"><br>
<input type="submit" name="add" value="Add Customer">
</form>

<table border="1">
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Location</th><th>Total</th><th>Received</th><th>Remind</th></tr>
<?php while($row=$customers->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['location']; ?></td>
<td><?php echo $row['total']; ?></td>
<td><?php echo $row['received_money']; ?></td>
<td><?php echo $row['remind_money']; ?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
