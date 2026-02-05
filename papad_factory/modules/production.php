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
include '../includes/functions.php';

if(isset($_POST['add'])){
    $worker_id = $_POST['worker_id'];
    $shift = $_POST['shift'];
    $sacks = $_POST['sacks_produced'];
    $total_salary = calculateSalary($sacks,$shift);
    $date = $_POST['production_date'];

    $conn->query("INSERT INTO production (worker_id, shift, sacks_produced, total_salary, production_date)
    VALUES ($worker_id,'$shift',$sacks,$total_salary,'$date')");
    echo "<p>Production Recorded!</p>";
}

$res = $conn->query("SELECT p.id, w.name AS worker, p.shift, p.sacks_produced, p.total_salary, p.production_date
FROM production p
JOIN workers w ON p.worker_id=w.id");
?>

<h2>Production</h2>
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
Shift:
<select name="shift">
<option value="Day">Day</option>
<option value="Night">Night</option>
</select><br>
Sacks Produced: <input type="number" name="sacks_produced" required><br>
Date: <input type="date" name="production_date" required><br>
<input type="submit" name="add" value="Record Production">
</form>

<table border="1">
<tr><th>ID</th><th>Worker</th><th>Shift</th><th>Sacks</th><th>Salary</th><th>Date</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo $row['worker'];?></td>
<td><?php echo $row['shift'];?></td>
<td><?php echo $row['sacks_produced'];?></td>
<td><?php echo $row['total_salary'];?></td>
<td><?php echo $row['production_date'];?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
