<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Include secrets file with username and password in it
    require_once "./secrets.php";

    // My variables:

    // If you're using Amazon SES in a region other than US West (Oregon),
    // replace email-smtp.us-west-2.amazonaws.com with the Amazon SES SMTP
    // endpoint in the appropriate region.
    $host = 'email-smtp.eu-west-2.amazonaws.com';

    // Replace smtp_username with your Amazon SES SMTP user name.
    //$username = '<SES SMTP user name>';

    // Replace smtp_password with your Amazon SES SMTP password.
    //$password = '<SES SMTP password>';

    $port = 587;

    // Replace sender@example.com with your "From" address.
    // This address must be verified with Amazon SES.
    $sender = 'stevegreig@stevespages.org.uk';

    // The name of the sender
    $senderName = 'Steve Greig';

    // The recipient's email address
    $recipient = "steve.greig.email@proton.me";

    //Import PHPMailer classes into the global namespace
    //These must be at the top of your script, not inside a function
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    //Load Composer's autoloader (created by composer, not included with PHPMailer)
    require 'vendor/autoload.php';

    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        
        //$mail->Host       = 'smtp.example.com';                   //Set the SMTP server to send through
        $mail->Host = $host;
        
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        
        //$mail->Username   = 'user@example.com';                     //SMTP username
        $mail->Username = $sesSmtpUserName;

        //$mail->Password   = 'secret';                               //SMTP password
        $mail->Password = $sesSmtpPassword;
        
        //$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->SMTPSecure = 'tls';

        //$mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
        $mail->Port = $port;

        //Recipients
        
        //$mail->setFrom('from@example.com', 'Mailer');
        $mail->setFrom($sender, $senderName);
        
        //$mail->addAddress('joe@example.net', 'Joe User');     //Add a recipient
        //$mail->addAddress('ellen@example.com');               //Name is optional
        $mail->addAddress($recipient);
        
        //$mail->addReplyTo('info@example.com', 'Information');
        //$mail->addCC('cc@example.com');
        //$mail->addBCC('bcc@example.com');

        //Attachments
        //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
        //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Here is the subject';
        $mail->Body    = 'This is the HTML message body <b>in bold!</b>';
        $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        $mail->send();
        echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Email</title>
</head>
<body>
    <h1>Send Email</h1>
</body>
</html>
