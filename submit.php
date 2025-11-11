<?php
// Basic backend handler – replace with real email/DB logic
if($_SERVER['REQUEST_METHOD']==='POST'){
  $required = ['name','phone','pin','address','date','slot'];
  foreach($required as $r){ if(empty($_POST[$r])){ http_response_code(400); exit('Missing field: '.$r); } }
  // TODO: sanitize/validate. Example mail:
  $to = 'orders@example.com';
  $subject = 'New Sparqlean Request';
  $body = "Name: {$_POST['name']}\nPhone: {$_POST['phone']}\nEmail: {$_POST['email']??''}\nPIN: {$_POST['pin']}\nAddress: {$_POST['address']}\nDate: {$_POST['date']}\nSlot: {$_POST['slot']}\nNotes: {$_POST['notes']??''}";
  // mail($to, $subject, $body); // Uncomment after configuring mail
  header('Location: /thank-you.php');
  exit;
}
http_response_code(405);
echo 'Method not allowed';
