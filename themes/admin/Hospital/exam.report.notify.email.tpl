<p>Chào bạn <b>{{ report.user.name }}</b>,</p>
<p>{{ SETTING.s('global_website_name','Viet Solution') }} trân trọng thông báo đến bạn:
{% if isCreatedNewUser %}
<h5>Tài khoản mới được khởi tạo</h5>
<p>Để thuận tiện cho việc truy xuất các thông tin và dịch vụ của bệnh viện. Chúng tôi vừa tạo tài khoản truy cập website theo thông tin bên dưới:</p>
<ol>
    <li>Tên tài khoản: <b>{{ user.name }}</b></li>
    <li>Email: <b>{{ user.getEmail }}</b></li>
    <li>Password tạm thời: <b>{{ user.getRawPassword }}</b>
</ol>
<p><b>** Lưu ý:</b></p>
<ul>
    <li>Vui lòng đăng nhập với password được cung cấp và thay đổi password dễ nhớ hơn đối với bạn</li>
    <li>Tài khoản trên gắn với các hồ sơ cá nhân và bệnh án khi sử dụng dịch vụ tại bệnh viện</li>
    <li>Đường dẫn đăng nhập và quản lý tài khoản: {{ ROOT_URL }}user/account</li>
</ul>
{% endif %}
{% if isCreatedNewPatient %}
<h5>Hồ sơ bệnh nhân được khởi tạo</h5>
<p>Hồ sơ bệnh nhân được khởi tạo cùng với tài khoản đã đăng ký với email <b>{{ user.getEmail }}</b> có mã bệnh nhân là <b>{{ patient.getCode }}</b>.</p>
<p>Vui lòng lưu giữ các thông tin được cung cấp để sử dụng các tiện ích dịch vụ liên quan.</p>
{% endif %}
<h5>Kết quả xét nghiệm</h5>
<p>Kết quả xét nghiệm với mã bệnh nhân <b>{{ report.getPatientCode }}</b> <i>(Ngày: {{ report.getDate|date('d/m/Y') }})</i> đã được cập nhật.</p>
<p>Để xem và tải kết quả vui lòng <a href="{{ ROOT_URL }}hospital/examreports">bấm vào đây</a> hoặc truy cập vào địa chỉ bên dưới:</p>
<p>{{ ROOT_URL }}hospital/examreports</p>
<p><b>** Lưu ý:</b> Bạn cần phải đăng nhập tài khoản trước khi xem kết quả.</p>
<p>Nếu bạn gặp khó khăn trong quá trình sử dụng hệ thống của chúng tôi. Vui lòng <a href="{{ ROOT_URL }}contact">bấm vào đây</a> để gửi thông tin đến Ban quản trị hệ thống.</p>
<p>Trân trọng,<br />
{{ SETTING.s('global_website_name','Viet Solution') }} team.</p>
