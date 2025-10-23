<?php
$name = $_POST['name'];
$visitor_email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$email_from = 'banelestanley57@gmail.com';

$email_subject = 'New Form Submission';

$email_body = "User Name: $name.\n".
                "User Email: $visitor_email.\n".
                "Subject: $subject.\n".
                "User Message: $message.\n";

$to = 'banelestanley57@gmail.com';

$headers ="From: $email_from \r\n";

$heders .="Reply-Yo: $visitor_email \r\n";

mail($to,$email_subject,$email_body,$headers);

header("Location: Contacts.html");
?>