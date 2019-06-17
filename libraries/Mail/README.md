### Content
*  [Configuration](#configuration)  
*  [Send email instruciton](#send-email-instruction)
*  [Issue by upgrade from 1.0](#issue-by-upgrade-from-10)

### Configuration
**Note:** These setting keys will be just generated after first refresh or processed. Othewise, you have to create it manually in Setting module.
```php
VSSetting::s('email_smtp_host', 'smtp.gmail.com'); // Specify main and backup SMTP servers
VSSetting::s('email_stmp_username', 'mailer@gmail.com'); // SMTP username
VSSetting::s('email_smtp_password', 'password'); // SMTP password
VSSetting::s('email_smtp_encryption', 'tls'); // Enable TLS encryption, `ssl` also accepted
VSSetting::s('email_smtp_port', '587'); // TCP port to connect to
```

### Send email instruction
```php
// Send email notification
$mailer = VSMail::getInstance();
// Add reply-to, just for some case cannot change the From address, 
// when user click Reply, system will send to this address instead
$mailer->addReplyTo('replyto@vietsol.net', 'VS Tester');
$mailer->addTo('to@vietsol.net', 'Người nhận email');
$mailer->addCc('cc@vietsol.net', 'Người xem khác');
$mailer->setSubject('Tiêu đề email');
// Set message
$mailer->setMessage('Nội dung email, có thể dùng HTML');
$mailer->send();
```

### Issue by upgrade from 1.0?
View [Release note Contact update 1.1](/../tags/contact-update-v1.1).