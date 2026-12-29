<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
if(isset($_POST["send"])){
  $mail = new PHPMailer(true);

  $mail->isSMTP();
  $mail->Host = 'smtp.gmail.com';
  $mail->SMTPAuth = true;
  $mail->Username = 'webdesigner1.skcinfotech@gmail.com';
  $mail->Password = 'hklpbuhuvekbjcxn';
  $mail->SMTPSecure = 'ssl';
  $mail->Port = 465;

  $mail->setFrom('soumodeep.official20@gmail.com','Website Enquiry Form');
  $mail->addAddress('soumodeep.official20@gmail.com');
  $mail->isHTML(true);
  $mail->Subject = "Website Enquiry Form Submission";
  $mail->Body = "<b>Name :</b> ".$_POST["name"]."<br>".
                "<b>Mobile :</b> ".$_POST["mob_no"]."<br>".
                "<b>Email :</b> ".$_POST["email"]."<br>".
                "<b>Message :</b> ".$_POST["message"];
  if($mail->send()){
    echo "<script>alert('Form submit sucessfully owner will be contact soon...')</script>";
    echo "<script>location.href='contact.html'</script>";
  }
  else{
    echo "<script>alert('Error please try again')</script>";
  }
}
?>









