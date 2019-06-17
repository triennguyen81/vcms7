<p>Chào bạn <b>{{ user.getName }}</b>,</p>
<p>Chúng tôi nhận được yêu cầu lấy lại mật khẩu cho tài khoản đăng ký với email {{ user.getEmail }} tại website
<b>{{ SETTING.s('global_website_name','Viet Solution') }}</b>.</p>
<p>
- Nếu bạn không phải người gửi yêu cầu, vui lòng bỏ qua email này.<br />
- Nếu muốn thay đổi mật khẩu. <a href="{{ BASE_URL }}user/resetpassword/{{ token }}/{{ user.getEmail }}">Hãy bấm vào đây</a>.
</p>
<p>Trường hợp bạn bấm vào liên kết ở trên mà không thể thực hiện chức năng lấy lại mất khẩu. Hãy bấm vào đường dẫn bên dưới:</p>
<p><a href="{{ BASE_URL }}user/resetpassword">{{ BASE_URL }}user/resetpassword</a></p>
<p>Sau đó nhập vào thông tin dưới đây:</p>
<p>
1. Email: {{ user.getEmail }}<br />
2. Mã xác thực: {{ token }}
</p>
<p>Nếu bạn gặp khó khăn trong vấn đề lấy lại mật khẩu ở trên. Vui lòng bấm vào đây để gửi thông tin đến Ban quản trị hệ thống.</p>
<p>Trân trọng,<br />
{{ SETTING.s('global_website_name','Viet Solution') }} team.</p>
