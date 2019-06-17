<div class="row">
    <dl class="dl-horizontal">
        <dt>{% lang user_name = 'Họ tên' %}:</dt><dd>{{ user.getName }}</dd>
        <dt>{% lang user_birthday = 'Ngày sinh' %}:</dt><dd>{{ user.getBirthday|date('d/m/Y') }}</dd>
        <dt>{% lang user_gender = 'Giới tính' %}:</dt><dd>{{ user.gender }}</dd>
        <dt>Email:</dt><dd>{{ user.getEmail }}</dd>
        <dt>{% lang user_phone = 'Điện thoại' %}:</dt><dd>{{ user.getPhone }}</dd>
        <dt>{% lang user_address = 'Địa chỉ' %}:</dt><dd>{{ user.getAddress }}, {{ user.ward }}, {{ user.district }}, {{ user.province }}</dd>
    </dl>
</div>
