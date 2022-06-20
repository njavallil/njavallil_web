<?php

$to = 'mail@njavallil.com'
$from_name = $_POST['name'];
$from_email = $_POST['email'];
$subject = $_POST['subject'];
$msg = $_POST['message'];

mail($to,$subject,$message);
header("Location: https://njavallil.com");
?>
