function initGMap() {
    var myLatlng = new google.maps.LatLng(map_lat,map_lng);
    var mapOptions = {
        zoom: 15,
        center: myLatlng,
        disableDefaultUI: true,
        navigationControl: true,
        navigationControlOptions: {style: google.maps.NavigationControlStyle.SMALL},
        scaleControl: false,
        mapTypeId: google.maps.MapTypeId.ROADMAP,
        mapTypeControl: true,
        zoomControl: true,
        zoomControlOptions: {
            style: google.maps.ZoomControlStyle.SMALL
        }
    };

    var map = new google.maps.Map(document.getElementById('gmap'), mapOptions);

    var contentString = '<h6>' + map_title + '</h6>';

    var infowindow = new google.maps.InfoWindow({
        maxWidth: 160,
        content: contentString
    });
    var marker = new google.maps.Marker({
        position: map.getCenter(),
        map: map,
        title: "'" + map_title + "'"
    });
    infowindow.open(map, marker);
    google.maps.event.addListener(marker, 'click', function() {
        infowindow.open(map,marker);
    });
}
jQuery(function ($) {
    $(document).ready(function() {
        initGMap();
        $('#reload').click(function(){
            $('#img_captcha').attr('src',baseURL + '/captcha?' + chance.guid());
            $('#captcha').val('');
        });
        $("#reload").trigger("click");
        $("#email").keyup(function(event) {
            var email = $("#email").val();
            email = email.replace(/[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/g, '');
            $("#email").val(email);
        });
        $("#name").keyup(function(event) {
            var name = $("#name").val();
            name = name.replace(/[0-9`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/g, '');
            $("#name").val(name);
        });
        $("#phone").keyup(function(event) {
            var phone = $("#phone").val();
            phone = phone.replace(/[a-zA-Z`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/ÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂ ưăạảấầẩẫậắằẳẵặẹẻẽềềểỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸửữựỳỵỷỹ]/g, '');
            $("#phone").val(phone);
        });
        $('#contact').validate({
            rules: {
                name: {
                    required: true,
                    minlength: 3
                },
                address: {
                    required: true,
                    minlength: 3
                },
                phone: {
                    required: true,
                    minlength: 6
                },
                email: {
                    required: true,
                    email: true,
                    minlength: 3
                },
                title: {
                    required: true,
                    minlength: 3
                },
                content: {
                    required: true,
                    minlength: 3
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