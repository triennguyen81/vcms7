## Lưu ý những thay đổi từ 1.0 sang 1.1
### Methods
*  `VSMail::setTo()` deprecated and changed to `VSMail::addTo()`
*  `VSMail::setCc()` deprecated and changed to `VSMail::addCc()`
*  `VSMail::replyTo()` added to set `Reply-To` header.

### Các khóa cấu hình bổ sung
```php
VSSetting::s('email_save_sent_email', 0)
```

### Các khóa cấu hình thay đổi

Mục đích thay đổi nhằm chuẩn hóa lại cách đặt tên. Các developers lưu ý chỉnh lại khóa cấu hình vì nếu không khả năng sẽ gửi mail không được với code mới.

#### SMTP
##### Version 1.0
```php
VSSetting::s('email_public_host', 'smtp.gmail.com'); // Specify main and backup SMTP servers
VSSetting::s('email_public_username', 'mailer@gmail.com'); // SMTP username
VSSetting::s('email_public_password', 'password'); // SMTP password
VSSetting::s('email_public_encryption', 'tls'); // Enable TLS encryption, `ssl` also accepted
VSSetting::s('email_public_port', '587'); // TCP port to connect to
```

##### Version 1.1
```php
VSSetting::s('email_smtp_host', 'smtp.gmail.com'); // Specify main and backup SMTP servers
VSSetting::s('email_stmp_username', 'mailer@gmail.com'); // SMTP username
VSSetting::s('email_smtp_password', 'password'); // SMTP password
VSSetting::s('email_smtp_encryption', 'tls'); // Enable TLS encryption, `ssl` also accepted
VSSetting::s('email_smtp_port', '587'); // TCP port to connect to
```

#### Default mail information
##### Version 1.0
```php
VSSetting::s('email_public_username', 'cms@vietsol.net');
VSSetting::s('email_public_from_name', 'Admin');
```

##### Version 1.1
```php
VSSetting::s('email_admin_address', 'tech@vietsol.net');
VSSetting::s('email_admin_name', 'VS System Adminstrator');