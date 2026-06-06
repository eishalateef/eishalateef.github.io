<?php

$to = "eishalateef04@gmail.com";

$name = $_POST['name'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$body = "Name: $name\nEmail: $email\nMessage: $message";

$headers = "From: $email";

if (mail($to, $subject, $body, $headers)) {
    echo "OK";
} else {
    echo "ERROR";
}
?>