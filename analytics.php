<?php include "db.php"; include "header.php"; ?>

<h2>QR Statistics</h2>
<p>Total QR Codes:
<?php echo mysqli_num_rows(mysqli_query($conn,"SELECT id FROM qrcodes")); ?>
</p>

<?php include "footer.php"; ?>