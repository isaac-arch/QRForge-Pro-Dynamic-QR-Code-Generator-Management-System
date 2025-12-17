<?php include "db.php"; include "header.php";
$qr = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM qrcodes WHERE id=".$_GET['id']));
?>

<div class="box">
<img src="<?php echo $qr['qr_image']; ?>" width="300"><br>
<p><?php echo $qr['qr_data']; ?></p>
<a href="<?php echo $qr['qr_image']; ?>" download>
<button>Download</button>
</a>
</div>

<?php include "footer.php"; ?>