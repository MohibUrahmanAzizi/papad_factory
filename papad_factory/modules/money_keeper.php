<?php
include '../includes/header.php';
require_once __DIR__ . '/../config/config.php';

if(!isset($_SESSION['user_id'])){ header("Location: ../public/login.php"); exit; }

if(isset($_POST['add'])){
    $source = $_POST['source'];
    $amount = $_POST['amount'];
    $currency = $_POST['currency'];
    $exchange_rate = $_POST['exchange_rate'];
    $afn_amount = $amount * $exchange_rate;
    $date = $_POST['date'];
    $conn->query("INSERT INTO money_keeper (source, amount, currency, exchange_rate, afn_amount, date) 
    VALUES ('$source',$amount,'$currency',$exchange_rate,$afn_amount,'$date')");
}

$money = $conn->query("SELECT * FROM money_keeper");
?>

<h2>Money Keeper</h2>
<form method="POST">
Source: <input type="text" name="source" required><br>
Amount: <input type="number" name="amount" step="0.01" required><br>
Currency: <input type="text" name="currency" value="<?php echo CURRENCY_DEFAULT; ?>"><br>
Exchange Rate: <input type="number" name="exchange_rate" step="0.01" value="1"><br>
Date: <input type="date" name="date" required><br>
<input type="submit" name="add" value="Add Record">
</form>

<table border="1">
<tr><th>ID</th><th>Source</th><th>Amount</th><th>Currency</th><th>Exchange Rate</th><th>AFN Amount</th><th>Date</th></tr>
<?php while($row=$money->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['source']; ?></td>
<td><?php echo $row['amount']; ?></td>
<td><?php echo $row['currency']; ?></td>
<td><?php echo $row['exchange_rate']; ?></td>
<td><?php echo $row['afn_amount']; ?></td>
<td><?php echo $row['date']; ?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
