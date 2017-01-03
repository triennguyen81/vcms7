<?php
//ini_set('display_errors', '1');
//ini_set('display_startup_errors', '1');
//error_reporting(E_ALL);
//CẤU HÌNH TÀI KHOẢN (Configure account)
define('EMAIL_BUSINESS','anhlt33@fpt.com.vn');//Email Bảo kim
define('MERCHANT_ID','26168');                // Mã website tích hợp
define('SECURE_PASS','130c463382ad23e4');   // Mật khẩu

// Cấu hình tài khoản tích hợp
define('API_USER','devopenfpt');  //API USER
define('API_PWD','92chLk4D9j1yUZgA9BwQtSsEm14rz');       //API PASSWORD
define('PRIVATE_KEY_BAOKIM','-----BEGIN RSA PRIVATE KEY-----
MIICXgIBAAKBgQD+nSUCdpG84FOTZjNUqhHmSVkZgL+lBbsLS9HGVgdJHthYXxUN
dR39OQx0HFXGbf8H1EfQ22g/Y9dhVVRnHC5QnYY6p6qmKwPmGraDKsQ450kd4oiQ
mMCxKmiUvx7hHB3iBsGu3bJwj4VssVX4VBfIiwJEuoNh+GC9JS/vSuN4CQIDAQAB
AoGBAN6xwZIS9Ms3hcHxbMoLalZ6JuUod/a1OXDa4uLPkdXBlcZNe5NmsVEu2Zag
xeElih9l615g2SBAijxGruj0fAgl840X/OLFhoXvCQ76W6E+kuaDfobYXAC69K+R
3bkrX/G8nLtNqxhp2KvouckXkYS2sty1yfmH1CjKrnlX1TqBAkEA//oXCI9ka2vL
fae+cytuxa1+0sBYDhMWpJWc3ba8TSJ+xS/jU8LTXO1gbd3O++NldiHU+6uFv5Tj
Ax4wwJIV8QJBAP6jBetw1RiKCu4807eEqITH7KdMTbdEpDbd0GS4uHhRN162ibGT
OnmqrVAfhip5R4wWTfPFp7Og0ZOoiEfTC5kCQQCxcjW7amOrj8s9rSX6ApbElBPB
lzKzdwoQR+K5U67PLeWBXkQRUZJh7fAV2VheBvHT5XoWiH2sJFMGW0xigiKRAkEA
9z0w1T7UGaSHInS7GPhca7h2xqXm26hxTbiny/QzYNdyzKquHVYXs+SNrTs+mOTz
HEjX3Xav81CVzSoZUKvRGQJAAPLViCG7I7h8CqCehfulRRaysDF/oY198D2DkHWq
Fitt8kKiqnkqlbZRilBEWE2F4TaBYlqL6xQCJaySov2rVA==
-----END RSA PRIVATE KEY-----
');

define('BAOKIM_API_SELLER_INFO','/payment/rest/payment_pro_api/get_seller_info');
define('BAOKIM_API_PAY_BY_CARD','/payment/rest/payment_pro_api/pay_by_card');
define('BAOKIM_API_PAYMENT','/payment/order/version11');

define('BAOKIM_URL','https://www.baokim.vn');
//define('BAOKIM_URL','http://kiemthu.baokim.vn');

//Phương thức thanh toán bằng thẻ nội địa
define('PAYMENT_METHOD_TYPE_LOCAL_CARD', 1);
//Phương thức thanh toán bằng thẻ tín dụng quốc tế
define('PAYMENT_METHOD_TYPE_CREDIT_CARD', 2);
//Dịch vụ chuyển khoản online của các ngân hàng
define('PAYMENT_METHOD_TYPE_INTERNET_BANKING', 3);
//Dịch vụ chuyển khoản ATM
define('PAYMENT_METHOD_TYPE_ATM_TRANSFER', 4);
//Dịch vụ chuyển khoản truyền thống giữa các ngân hàng
define('PAYMENT_METHOD_TYPE_BANK_TRANSFER', 5);

?>