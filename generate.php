<?php include "header.php"; ?>
<link rel="stylesheet" href="style.css">
<script src="script.js"></script>

<div class="box">
<form method="POST" action="save_qr.php">
<select name="type">
<option value="URL">URL</option>
<option value="TEXT">Text</option>
<option value="CONTACT">Contact</option>
<option value="WIFI">WiFi</option>
</select>

<textarea name="data" placeholder="Enter content"></textarea>
<button>Generate QR</button>
</form>
</div>

<?php include "footer.php"; ?>