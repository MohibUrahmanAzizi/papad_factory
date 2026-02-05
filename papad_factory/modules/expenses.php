<?php
include '../includes/header.php';
require_once __DIR__ . '/../config/config.php';

if(!isset($_SESSION['user_id'])){ header("Location: ../public/login.php"); exit; }

if(isset($_POST['add'])){
    $description = $_POST['description'];
    $amount = $_POST['amount'];
    $currency = $_POST['currency'];
    $exchange_rate = $_POST['exchange_rate'];
    $afn_amount = $amount * $exchange_rate;
    $date = $_POST['expense_date'];
    $conn->query("INSERT INTO daily_expenses (description, amount, currency, exchange_rate, afn_amount, expense_date) 
    VALUES ('$description',$amount,'$currency',$exchange_rate,$afn_amount,'$date')");
}

$expenses = $conn->query("SELECT * FROM daily_expenses");
?>

<h2>Daily Expenses</h2>
<form method="POST">
Description: <input type="text" name="description" required><br>
Amount: <input type="number" name="amount" step="0.01" required><br>
Currency: <input type="text" name="currency" value="<?php echo CURRENCY_DEFAULT; ?>"><br>
Exchange Rate: <input type="number" name="exchange_rate" step="0.01" value="1"><br>
Date: <input type="date" name="expense_date" required><br>
<input type="submit" name="add" value="Add Expense">
</form>

<table border="1">
<tr><th>ID</th><th>Description</th><th>Amount</th><th>Currency</th><th>Exchange Rate</th><th>AFN Amount</th><th>Date</th></tr>
<?php while($row=$expenses->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo $row['amount']; ?></td>
<td><?php echo $row['currency']; ?></td>
<td><?php echo $row['exchange_rate']; ?></td>
<td><?php echo $row['afn_amount']; ?></td>
<td><?php echo $row['expense_date']; ?></td>
</tr>
<?php } ?>
</table>

<?php include '../includes/footer.php'; ?>
