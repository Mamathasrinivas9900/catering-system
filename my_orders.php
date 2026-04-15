<?php
session_start();
include 'db.php';

$res=mysqli_query($conn,"SELECT * FROM orders WHERE user_email='$_SESSION[email]'");
?>

<h2 style="text-align:center;">My Orders</h2>

<div style="text-align:center;">
<a href="dashboard.php"><button>⬅ Back</button></a>
</div>

<table border="1" cellpadding="10" style="margin:auto; text-align:center;">
<tr>
<th>Items</th>
<th>Status</th>
</tr>

<?php while($r=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?php echo $r['items']; ?></td>

<td style="color:<?php echo ($r['status']=="Pending")?'orange':'green'; ?>">
<?php echo $r['status']; ?>
</td>

</tr>
<?php } ?>

</table>