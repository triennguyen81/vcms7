jQuery(function ($) {
    $(document).ready(function() {
        $('.quantity input').on('keyup', function(){
            var max = $(this).attr('max');
            if(eval($(this).val()) > eval(max)){
                alert('Bạn đang nhập quá số lượng tồn kho!');
                $(this).val(max);
            }
        });
        $('#reload').click(function(){
            $('#img_captcha_checkout').attr('src',baseURL + '/captcha');
            $('#captcha').val('');
        });
        $("#reload").trigger("click");
        $("#first_name").keyup(function(event) {
            var first_name = $("#first_name").val();
            first_name = first_name.replace(/[0-9`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/g, '');
            $("#first_name").val(first_name);
        });
        $("#phone").keyup(function(event) {
            var phone = $("#phone").val();
            phone = phone.replace(/[a-zA-Z`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/ÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂ ưăạảấầẩẫậắằẳẵặẹẻẽềềểỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸửữựỳỵỷỹ]/g, '');
            $("#phone").val(phone);
        });
        $("#email").keyup(function(event) {
            var email = $("#email").val();
            email = email.replace(/[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/g, '');
            $("#email").val(email);
        });
    	$('#checkout').validate({
            rules: {
                first_name: {
                    required: true,
                    minlength: 5
                },
                phone: {
                    required: true,
                    minlength: 10
                },
                email: {
                    required: true,
                    email: true,
                },
                address: {
                    required: true,
                    minlength: 10,
                },
                agree: {
                    required: true
                },
                captcha: {
                    required: true,
                    minlength: 5,
                    remote: baseURL + '/checkCaptcha'
                }
            },
            messages: {
                captcha: msgCaptcha
            },
            onkeyup: false
        });
    });
});