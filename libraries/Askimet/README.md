### Cài đặt
Đăng nhập vào website Askimet và đăng ký API key. Sau đó tạo khóa setting `askimet_api_key` có giá trị là API key mà Askimet cung cấp.

Khi constant `DEBUG_BAR` là true thì hệ thống sẽ tự động gửi đến Askimet ở chế độ test với biến post `is_test=1`.

### Sử dụng
Để check spam bằng askimet sử dụng lệnh sau:

```php
VSAskimet::check('email@domain.com', 'Name');
```

Nếu là spam kết quả sẽ trả về true. Tham khảo ứng dụng mẫu tại module [**Contact** (extends)](modules/extends/Contact) trong hàm `postIndex`.