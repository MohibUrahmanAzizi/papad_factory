<?php
require_once __DIR__ . '/../config/config.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/login.php");
    exit;
}

/* ---------------- SAVE PURCHASE ---------------- */

if (isset($_POST['add'])) {

    $material_id   = (int)$_POST['material_id'];
    $supplier_id   = (int)$_POST['supplier_id'];
    $sacks         = (int)$_POST['sacks'];
    $price_per_sack = (float)$_POST['price_per_sack'];
    $currency      = $_POST['currency'];
    $exchange_rate = (float)$_POST['exchange_rate'];
    $car_rent      = (float)$_POST['car_rent'];
    $date          = $_POST['purchase_date'];

    $total_cost = $sacks * $price_per_sack;

    if ($currency == 'USD') {
        $usd_amount = $total_cost;
        $afg_amount = ($total_cost * $exchange_rate) + $car_rent;
    } else {
        $afg_amount = $total_cost + $car_rent;
        $usd_amount = 0;
        $exchange_rate = 0;
    }

    $stmt = $conn->prepare("INSERT INTO purchases 
    (material_id, supplier_id, sacks, price_per_sack, car_rent, total_cost, currency, exchange_rate, afg_amount, usd_amount, purchase_date)
    VALUES (?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "iiidddsddds",
        $material_id,
        $supplier_id,
        $sacks,
        $price_per_sack,
        $car_rent,
        $total_cost,
        $currency,
        $exchange_rate,
        $afg_amount,
        $usd_amount,
        $date
    );

    $stmt->execute();

    header("Location: purchases.php?success=1");
    exit;
}

/* ---------------- FETCH DATA ---------------- */

$materials = $conn->query("SELECT id,name FROM raw_materials ORDER BY name");
$suppliers = $conn->query("SELECT id,name FROM suppliers ORDER BY name");

$purchases = $conn->query("SELECT p.*, m.name AS material, s.name AS supplier
FROM purchases p
JOIN raw_materials m ON p.material_id = m.id
JOIN suppliers s ON p.supplier_id = s.id
ORDER BY p.id DESC");
?>

<h2>Raw Material Purchases</h2>

<?php if(isset($_GET['success'])){ ?>
    <div style="color:green;font-weight:bold;margin-bottom:10px;">
        Purchase saved successfully ✔
    </div>
<?php } ?>

<form method="POST">

    <label>Material:</label>
    <select name="material_id" required>
        <option value="">Select</option>
        <?php while($m = $materials->fetch_assoc()){ ?>
            <option value="<?= $m['id'] ?>"><?= $m['name'] ?></option>
        <?php } ?>
    </select><br><br>

    <label>Supplier:</label>
    <select name="supplier_id" required>
        <option value="">Select</option>
        <?php while($s = $suppliers->fetch_assoc()){ ?>
            <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
        <?php } ?>
    </select><br><br>

    <label>Sacks:</label>
    <input type="number" name="sacks" required><br><br>

    <label>Price per Sack:</label>
    <input type="number" step="0.01" name="price_per_sack" required><br><br>

    <label>Currency:</label>
    <select name="currency" id="currency" onchange="toggleRate()" required>
        <option value="AFG">AFG</option>
        <option value="USD">USD</option>
    </select><br><br>

    <div id="rateBox" style="display:none">
        <label>USD → AFG Rate:</label>
        <input type="number" step="0.0001" name="exchange_rate"><br><br>
    </div>

    <label>Car Rent (AFG):</label>
    <input type="number" step="0.01" name="car_rent" value="0"><br><br>

    <label>Date:</label>
    <input type="date" name="purchase_date" required><br><br>

    <button type="submit" name="add">Save Purchase</button>

</form>

<hr>

<table border="1" width="100%" cellpadding="6">
<tr>
    <th>ID</th>
    <th>Material</th>
    <th>Supplier</th>
    <th>Sacks</th>
    <th>Price</th>
    <th>Car Rent</th>
    <th>Total Cost</th>
    <th>Currency</th>
    <th>AFG</th>
    <th>USD</th>
    <th>Date</th>
</tr>

<?php while($row = $purchases->fetch_assoc()){ ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['material'] ?></td>
    <td><?= $row['supplier'] ?></td>
    <td><?= $row['sacks'] ?></td>
    <td><?= number_format($row['price_per_sack'],2) ?></td>
    <td><?= number_format($row['car_rent'],2) ?></td>
    <td><?= number_format($row['total_cost'],2) ?></td>
    <td><?= $row['currency'] ?></td>
    <td><?= number_format($row['afg_amount'],2) ?></td>
    <td><?= number_format($row['usd_amount'],2) ?></td>
    <td><?= $row['purchase_date'] ?></td>
</tr>
<?php } ?>

</table>

<script>
function toggleRate(){
    let cur = document.getElementById("currency").value;
    document.getElementById("rateBox").style.display = (cur === 'USD') ? 'block' : 'none';
}
</script>

<?php include '../includes/footer.php'; ?>
