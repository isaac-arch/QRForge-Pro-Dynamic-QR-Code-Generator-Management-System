<?php
include "db.php";

$type = $_POST['type'];
$data = $_POST['data'];

$filename = "qrcodes/qr_".time().".png";
$api = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=".urlencode($data);
file_put_contents($filename, file_get_contents($api));

mysqli_query($conn,"INSERT INTO qrcodes (qr_type,qr_data,qr_image)
VALUES ('$type','$data','$filename')");

header("Location: history.php");