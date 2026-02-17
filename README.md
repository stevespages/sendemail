# Send Email with PHPMailer

* Install composer [https://getcomposer.org/download/](https://getcomposer.org/download/) into the project root.

* Run `php composer.phar require phpmailer/phpmailer`

* Use the example at [https://github.com/PHPMailer/PHPMailer](https://github.com/PHPMailer/PHPMailer) for sending an email.

## AWS SES

I had to validate a domain with AWS SES to be able to send emails from it. This involves CNAME records being added to the DNS records of the validated domain.

I also had to create SMTP credentials. This automatically creates a new IAM record and then an SMTP username and SMTP password. The latter is only visible when first created and therefore must be stored safely (eg in a password manager).

In the PHP application here I have stored the SMTP credentials to a file called `secrets.php` which I added to my `.gitignore` file.
 