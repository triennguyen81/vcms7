jQuery(function ($) {
    $(document).ready(function() {
        $('#date_of_birth').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            setDate: '1980-01-01',
            autoUpdateInput: false,
            locale: {
                format: 'YYYY-MM-DD',
                daysOfWeek: ['CN', 'T2', 'T3', 'T4', 'T5', 'T6','T7'],
                monthNames: ['TH1', 'TH2', 'TH3', 'TH4', 'TH5', 'TH6', 'TH7', 'TH8', 'TH9', 'TH10', 'TH11', 'TH12'],
            },
        }).on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD'));
        });
        $('#reload').click(function(){
            $('#img_captcha').attr('src',baseURL + '/captcha?'+chance.guid());
            $('#captcha').val('');
        });
        $("#reload").trigger("click");
        $("#email").keyup(function(event) {
            var name = $("#email").val();
            name = name.replace(/[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/g, '');
            $("#email").val(name);
        });
        $("#first_name").keyup(function(event) {
            var name = $("#first_name").val();
            name = name.replace(/[0-9`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/g, '');
            $("#first_name").val(name);
        });
        $("#phone").keyup(function(event) {
            var phone = $("#phone").val();
            phone = phone.replace(/[a-zA-Z`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/ÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂ ưăạảấầẩẫậắằẳẵặẹẻẽềềểỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸửữựỳỵỷỹ]/g, '');
            $("#phone").val(phone);
        });
        $('#register').validate({
            rules: {
                first_name: {
                    required: true,
                    minlength: 3
                },
                email: {
                    required: true,
                    email: true,
                    minlength: 3,
                    remote: baseURL + '/checkEmail/register'
                },
                password: {
                    required: true,
                    minlength: 6
                },
                confirmPassword: {
                    required: true,
                    minlength: 6,
                    equalTo: "#password"
                },
                date_of_birth: {
                    required: true,
                },
                city: {
                    required: true,
                },
                address: {
                    required: true,
                    minlength: 10,
                },
                phone: {
                    required: true,
                    minlength: 10
                },
                captcha: {
                    required: true,
                    minlength: 5,
                    remote: baseURL + '/checkCaptcha'
                }
            },
            messages: {
                captcha: {
                    remote: msgCaptcha
                },
                email: {
                    remote: msgEmail
                }
            },
            onkeyup: false
        });
    });
});