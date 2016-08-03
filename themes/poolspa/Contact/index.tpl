{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}

<div id="main" role="main">
    <div class="banner-slider">
        {% include 'partials/banner.tpl' %}
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}

        <div class="content-about">
            <div class="title">
                <h3>{{ LANG.t('contact_title',' Liên hệ') }}</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
            </div>

            <div class="content-contact">
                {% include 'partials/price.tpl' %}
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-contact">
                            <h4>THÔNG TIN KHÁCH HÀNG</h4>
                            {% if error %}
                                <p style="color:red"> {{error}}</p>
                            {% endif %}
                            <div class="form">
                                <form action="{{ BASE_URL }}contact"  method="post" class="form" id="formcontact">
                                    <div class="form-group">
                                        <input required name="contacts_name" id='name' class="form-control" type="text" value="{{ contact.getName }}" placeholder="Họ và Tên" />
                                        <span><i class="fa fa-user"></i></span>
                                    </div>
                                    <div class="form-group">
                                        <input required name="contacts_sdt" id="phone" class="form-control" type="text" value="{{ contact.getEmail }}" placeholder="SĐT" />
                                        <span><i class="fa fa-phone"></i></span>
                                    </div>
                                    <div class="form-group">
                                        <input required name="contacts_email" id="email" class="form-control" type="email" value="{{ contact.getEmail }}" placeholder="Email" />
                                        <span><i class="fa fa-envelope"></i></span>
                                    </div>
                                    <div class="form-group">
                                        <textarea required name="contacts_content" id="content" class="form-control" placeholder="" rows="8">{{ contact.getContent }}</textarea>
                                        <span><i class="fa fa-comments"></i></span>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6 col-sm-6">
                                            <div id="img_cap">
                                                <img src="{{ captcha }}" alt="Mã chống spam">
                                            </div>
                                            <a id="reload"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                        </div>
                                        <div class="form-group col-md-6 col-sm-6">
                                            <input required class="form-control" id="capcha" name="contacts_code" type="text" placeholder="Mã bảo mật"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" id="btsubmit" class="btn btn-default">Gửi</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h4>{{ LANG.t('contact_title_name',' Thông tin liên hệ ') }}</h4>
                        <div class="info-contact">
                            <div class="maps" id="map_canvas"></div>
                            <div class="info-detail-contact">
                                <div class="row">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="icon-contact">
                                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-address.png" alt="">
                                            <h4>{{ LANG.t('contact_address_title',' Địa chỉ ') }}</h4>
                                        </div>
                                        <p> {{ LANG.t('contact_address',' Số 5, Thành Thái, Phường 14, Quận 10, TP.HCM ') }}</p>
                                        <div class="clearfix"></div>
                                    </div>

                                    <div class="col-md-6 col-sm-12">
                                        <div class="icon-contact">
                                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-telephone.png" alt="">
                                            <h4>{{ LANG.t('contact_phone_title',' Số điện thoại ') }}</h4>
                                        </div>
                                        <p>{{ LANG.t('contact_phone_number',' 08 3868 8268 – 3868 8269 ') }}</p>
                                        <p>{{ LANG.t('contact_phone_number1',' 0913 717 127 – 0916 699 412 ') }}</p>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="icon-contact">
                                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-email.png" alt="">
                                            <h4>{{ LANG.t('contact_email_website',' Email - Website ') }}</h4>
                                        </div>
                                        <p>{{ LANG.t('contact_email',' nfo@poolspa.vn ') }}</p>
                                        <p>{{ LANG.t('contact_website',' www.poolspa.com.vn ') }}</p>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

</div>
{% include 'partials/partner.tpl' %}
{% endblock body %}

{% block custom_js %}
<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>
<script type="text/javascript">



$(document).ready(function(){
	{% if msg_success or error %}
    	alert('{{msg_success}}');
    {% endif %}

    $("#reload").click(function(){
	    $.get("{{BASE_URL}}contact/captcha", function(data, status){
			$('#img_cap').html(data);
	        // alert("Data: " + data + "\nStatus: " + status);
	    });
	});
    $("#btsubmit").click(function(){

        if($('#name').val()=='')
        {
            alert('{{ LANG.t('contact_none_name','Bạn chưa nhập tên') }}');
            return false;
        }
        if($('#phone').val()=='')
        {
            alert('{{ LANG.t('contact_none_phone','Bạn chưa nhập tên') }}');
            return false;
        }
        if($('#email').val()=='')
        {
            alert('{{ LANG.t('contact_none_email','Bạn chưa nhập tên') }}');
            return false;
        }
        if($('#content').val()=='')
        {
            alert('{{ LANG.t('contact_none_content','Bạn chưa nhập tên') }}');
            return false;
        }
        if($('#capcha').val()=='')
        {
            alert('{{ LANG.t('contact_none_capcha','Bạn chưa nhập tên') }}');
            return false;
        }
    });
});

$('body').ready(function(){
	initialize();
});

function initialize() {
    // Script map
    var geocoder;
    var map;
    var address ="{{ LANG.t('contact_gmap_address','sjahdjskl') }}";

    geocoder = new google.maps.Geocoder();
    var latlng = new google.maps.LatLng({{ SETTING.s('contact_gmap_lat','10.769402'}},{{ SETTING.s('contact_gmap_lng','106.666193'}});
    var myOptions = {
		zoom: 16,
		center: latlng,
		mapTypeControl: true,
		mapTypeControlOptions: {style: google.maps.MapTypeControlStyle.DROPDOWN_MENU},
		navigationControl: true,
		mapTypeId: google.maps.MapTypeId.ROADMAP
    };
    map = new google.maps.Map(document.getElementById("map_canvas"), myOptions);
    if (geocoder) {
		geocoder.geocode( { 'address': address}, function(results, status) {
        if (status == google.maps.GeocoderStatus.OK) {
		if (status != google.maps.GeocoderStatus.ZERO_RESULTS) {
			map.setCenter(results[0].geometry.location);

            var infowindow = new google.maps.InfoWindow(
                { content: "<p id='map_cp_name'>{{ LANG.t('global_company_name','Sâm hoàng gia') }}</p>"+'<b>'+address+'</b>',
                  size: new google.maps.Size(150,50)
                });

            var marker = new google.maps.Marker({
                position: latlng,
                map: map,
                title:address
            });

            infowindow.open(map,marker);

          } else {
            alert("No results found");
          }
        } else {
          alert("Geocode was not successful for the following reason: " + status);
        }
      });
    }
  }
</script>
{% endblock custom_js %}
