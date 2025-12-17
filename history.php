<?php include "db.php"; include "header.php"; ?>

<h2 style="text-align:center;">QR History</h2>

<?php
$q = mysqli_query($conn,"SELECT * FROM qrcodes ORDER BY id DESC");
while($qr = mysqli_fetch_assoc($q)){
echo "
<div class='job'>
<img src='{$qr['qr_image']}' width='120'><br>
<b>{$qr['qr_type']}</b><br>
<a href='view_qr.php?id={$qr['id']}'>View</a>
</div>";
}
?>

<?php include "footer.php"; ?>