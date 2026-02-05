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
    $worker_id = $_POST['worker_id'];
    $amount = $_POST['amount_paid'];
    $date = $_POST['payment_date'];
    $note = $_POST['note'];

    $conn->query("INSERT INTO worker_payments (worker_id, amount_paid, payment_date, note)
    VALUES ($worker_id, $amount, '$date', '$note')");
    echo "<p>Payment Recorded!</p>";
}

$res = $conn->query("SELECT wp.id, w.name AS worker, wp.amount_paid, wp.payment_date, wp.note
FROM worker_payments wp
JOIN workers w ON wp.worker_id=w.id");
?>

<h2>Worker Payments</h2>
<form method="POST">
Worker:
<select name="worker_id">
<?php
$resw = $conn->query("SELECT * FROM workers");
while($roww=$resw->fetch_assoc()){
    echo "<option value='{$roww['id']}'>{$roww['name']}</option>";
}
?>
</select><br>
Amount: <input type="number" name="amount_paid" required><br>
Date: <input type="date" name="payment_date" required><br>
Note: <input type="text" name="note"><br>
<input type="submit" name="add" value="Record Payment">
</form>

<table border="1">
<tr><th>ID</th><th>Worker</th><th>Amount Paid</th><th>Date</th><th>Note</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo $row['worker'];?></td>
<td><?php echo $row['amount_paid'];?></td>
<td><?php echo $row['payment_date'];?></td>
<td><?php echo $row['note'];?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
