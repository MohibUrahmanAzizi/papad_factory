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

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $shift = $_POST['shift'];
    $sack_rate = ($shift=='Day')? 140 : 170;
    $conn->query("INSERT INTO workers (name, phone, shift, sack_rate) VALUES ('$name','$phone','$shift',$sack_rate)");
    echo "<p>Worker Added!</p>";
}

$res = $conn->query("SELECT * FROM workers");
?>

<h2>Workers</h2>
<form method="POST">
Name: <input type="text" name="name" required><br>
Phone: <input type="text" name="phone"><br>
Shift:
<select name="shift">
<option value="Day">Day</option>
<option value="Night">Night</option>
</select><br>
<input type="submit" name="add" value="Add Worker">
</form>

<table border="1">
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Shift</th><th>Sack Rate</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo $row['name'];?></td>
<td><?php echo $row['phone'];?></td>
<td><?php echo $row['shift'];?></td>
<td><?php echo $row['sack_rate'];?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
