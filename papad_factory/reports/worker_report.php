<?php
include '../includes/header.php';
include '../includes/db.php';

$res = $conn->query("SELECT w.id, w.name,
SUM(p.sacks_produced) AS total_sacks,
SUM(p.total_salary) AS total_salary
FROM workers w
LEFT JOIN production p ON w.id=p.worker_id
GROUP BY w.id");
?>

<h2>Worker Report</h2>
<table border="1">
<tr><th>Worker</th><th>Total Sacks</th><th>Total Salary</th></tr>
<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name'];?></td>
<td><?php echo $row['total_sacks'];?></td>
<td><?php echo $row['total_salary'];?></td>
</tr>
<?php } ?>
</table>
<?php include '../includes/footer.php'; ?>
