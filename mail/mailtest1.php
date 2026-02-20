<?php
$file = __DIR__ . "/ReservatinosTables.sql";
if (!file_exists($file)) {
    die("File not found: $file");
}

$content = chunk_split(base64_encode(file_get_contents($file)));
$uid = md5(uniqid(time()));
$filename = basename($file);

$to = "bhardwajpk2004@gmail.com";
$subject = "Database Backup";

$header = "From: chandan@gmail.com\r\n";
$header .= "MIME-Version: 1.0\r\n";
$header .= "Content-Type: multipart/mixed; boundary=\"".$uid."\"\r\n\r\n";

$body = "--".$uid."\r\n";
$body .= "Content-Type: text/plain; charset=UTF-8\r\n";
$body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$body .= "Sir, Please find attached backup file.\r\n\r\n";

$body .= "--".$uid."\r\n";
$body .= "Content-Type: application/octet-stream; name=\"".$filename."\"\r\n";
$body .= "Content-Transfer-Encoding: base64\r\n";
$body .= "Content-Disposition: attachment; filename=\"".$filename."\"\r\n\r\n";
$body .= $content."\r\n";
$body .= "--".$uid."--";

if(mail($to, $subject, $body, $header)){
    echo "Mail Sent";
}else{
    echo "Mail sending failed";
}
?>
