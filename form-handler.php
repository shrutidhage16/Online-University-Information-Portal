<<<<<<< HEAD
<?php
$name = $_post['name'];
$visitor_email =$_post['email'];
$subject = $_post['subject'];
$message = $_post['message'];


$email_from = 'info@yourwebsite.com';
$email_subject = 'New From Submission';
$email_body = "User Name: $name.\n".
              "User Email: $visitor_email.\n".
              "Subject:$subject.\n".
              "User Message:$message.\n";

$to = 'shrutidhage@2003gmail.com';
$headers ="From: $email_from\r\n";
 $headers.="Reply-To: $visitor_email \r\n";

mail($to,$email_subject,$email_body,$headers);

header("Location:contact.html");
=======
<?php
$name = $_post['name'];
$visitor_email =$_post['email'];
$subject = $_post['subject'];
$message = $_post['message'];


$email_from = 'info@yourwebsite.com';
$email_subject = 'New From Submission';
$email_body = "User Name: $name.\n".
              "User Email: $visitor_email.\n".
              "Subject:$subject.\n".
              "User Message:$message.\n";

$to = 'shrutidhage@2003gmail.com';
$headers ="From: $email_from\r\n";
 $headers.="Reply-To: $visitor_email \r\n";

mail($to,$email_subject,$email_body,$headers);

header("Location:contact.html");
>>>>>>> f48974d7a216706293a983771dd3da75568b8a54
?>