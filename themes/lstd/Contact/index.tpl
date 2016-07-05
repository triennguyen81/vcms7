{% extends 'layout.tpl' %}

{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.css">
<style type="text/css">
#reload{
	cursor: pointer
}

#contact_info div{
	margin: 1em 0;
	font-size: 14px;
}

#contact_info .company_name{
	font-weight: bold;
}

#contact_info .company_directions:before, #contact_info .company_phone:before{
	font-family: 'FontAwesome';
	font-size: 1.5em;
	width: 1.5em;
	height: 1em;
	text-align: center;
	display: inline-block;
}
#contact_info .company_directions:before{
	content: "\f041";
}
#contact_info .company_phone:before{
	content: "\f10b";
}

#map_canvas{
	width: 100%;
	height: 520px;
}
#map_canvas a{
	color: #3a84df;
}
#map_canvas p{
	font-size: 14px;
	font-weight: 400;
	margin: 4px;
	line-height: 16px;
}
</style>
{% endblock custom_css %}

{% block body %}
<div id="page-detail" class="col-md-6">
	<header>
		<h1><span>Liên hệ</span></h1>
	</header>

  	<div id="contact_form">
  		<form action="{{ BASE_URL }}contact"  method="post">
			<div class="form-group">
				<label>Họ tên *</label>
				<input required name="contacts_name" class="form-control" type="text" value="{{ contact.getName }}" />
			</div>
			<div class="row">
				<div class="form-group col-md-6 col-sm-6">
					<label>Số điện thoại *</label>
					<input required name="contacts_phone" class="form-control" type="text" value="{{ contact.getPhone }}" />
				</div>
				<div class="form-group col-md-6 col-sm-6">
					<label>Email *</label>
					<input required name="contacts_email" class="form-control" type="email" value="{{ contact.getEmail }}" />
				</div>
			</div>
			<div class="form-group">
				<label>Tiêu đề *</label>
				<input required name="contacts_title" class="form-control" type="text" value="{{ contact.getTitle }}" />
			</div>
			<div class="form-group">
				<label>Nội dung *</label>
				<textarea required name="contacts_content" class="form-control" rows="10">{{ contact.getContent }}</textarea>
			</div>
			<div class="row">
				<div class="form-group col-md-6 col-sm-6">
					<div id="img_cap">
						<img src="{{ captcha }}" alt="Mã chống spam">
					</div>
					<a id="reload">Tạo mới</a>
				</div>
				<div class="form-group col-md-6 col-sm-6">
					<label>Mã bảo mật *</label>
					<input required class="form-control" name="contacts_code" type="text" />
				</div>
			</div>
			<div class="form-group">
				<button type="submit" class="btn-lg btn-info">{% lang contact_send_button = 'Gửi liên hệ' %}</button>
				<button type="reset" class="btn-lg btn-default">{% lang global_reset_button = 'Nhập lại' %}</button>
			</div>
		</form>
  	</div>
</div><!-- col-md-6 -->

<div id="right-sidebar" class="col-md-6" style="padding-top: 15px; padding-bottom: 15px">
	<div id="contact_info">
		<div class="company_name">{% lang global_company_name = "CÔNG TY LUẬT THE LIGHT" %}</div>
		<div class="company_address">
			{% lang global_company_address = "Trụ sở tầng 8 Tòa nhà CTM &nbsp;số 299 Đường Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, Hà Nội" %}
		</div>
		<div class="company_directions">
			<a target="_blank" href="{% lang contact_company_map_url = '//maps.google.com/maps?saddr=current+location&amp;daddr=Tr%E1%BB%A5+s%E1%BB%9F+t%E1%BA%A7ng+8+T%C3%B2a+nh%C3%A0+CTM++s%E1%BB%91+299+%C4%90%C6%B0%E1%BB%9Dng+C%E1%BA%A7u+Gi%E1%BA%A5y%2C+Ph%C6%B0%E1%BB%9Dng+D%E1%BB%8Bch+V%E1%BB%8Dng%2C+Qu%E1%BA%ADn+C%E1%BA%A7u+Gi%E1%BA%A5y%2C+H%C3%A0+N%E1%BB%99i' %}">
				{% lang contact_company_map_label = 'Get directions' %}
			</a>
		</div>
		<div class="company_phone">
			{% lang global_company_phone = "Điện thoại: (+84-4) 6328 6666; (+84-4) 6682 6868" %}
		</div>
	</div>
	<div id="gmap">
		<div id="map_canvas"></div>
	</div>
</div><!-- col-md-6 -->

{% if error %}
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
			<h4>{{ LANG.t('contact_err_title','Thông báo lỗi') }}</h4>
        </div>
        <div class="modal-body" style="padding: 20px;">
        	{% for er in error %}
        		<p>{{ er }}</p>
        	{% endfor %}
        </div>
      </div>
    </div>
</div>
{% endif %}

{% if success %}
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
		<!-- Modal content-->
		<div class="modal-content">
	        <div class="modal-header">
				<h4>{{ LANG.t('contact_success_title','Gửi thông tin thành công') }}</h4>
	        </div>
        	<div class="modal-body" style="padding:20px;">
        		<p>{{ LANG.t('contact_success_content','Chúc mừng bạn đã gửi thông tin liên hệ thành công!<p> Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất</p><h3>Xin cảm ơn bạn đã gửi liên hệ!</h3>') | raw}}</p>
        	</div>
      	</div>
    </div>
</div>
{% endif %}
{% endblock body %}

{% block rightsidebar %}
{% endblock rightsidebar %}

{% block custom_js %}
<script src="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	{% if success or error %}
    	$("#myModal").modal();
    {% endif %}

    $("#reload").click(function(){
	    $.get("{{BASE_URL}}contact/captcha", function(data, status){
			$('#img_cap').html(data);
	        // alert("Data: " + data + "\nStatus: " + status);
	    });
	});
});

$('body').ready(function(){
	initialize();
});

// Script map
var geocoder;
var map;
var address ="{{ LANG.t('contact_gmap_address','299 Đường Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, Hà Nội, Việt Nam') }}";

function initialize() {
    geocoder = new google.maps.Geocoder();
    var latlng = new google.maps.LatLng(-34.397, 150.644);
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
		                {
		                	content: "<p>{% lang global_company_address %}</p>" + '<p>{% lang global_company_phone %}</p>' + '<p><a target="_blank" href="{% lang contact_company_map_url = '//maps.google.com/maps?saddr=current+location&amp;daddr=Tr%E1%BB%A5+s%E1%BB%9F+t%E1%BA%A7ng+8+T%C3%B2a+nh%C3%A0+CTM++s%E1%BB%91+299+%C4%90%C6%B0%E1%BB%9Dng+C%E1%BA%A7u+Gi%E1%BA%A5y%2C+Ph%C6%B0%E1%BB%9Dng+D%E1%BB%8Bch+V%E1%BB%8Dng%2C+Qu%E1%BA%ADn+C%E1%BA%A7u+Gi%E1%BA%A5y%2C+H%C3%A0+N%E1%BB%99i' %}">{% lang contact_company_map_label = 'Get directions' %}</p>',
		                	size: new google.maps.Size(150,50)
		                });

		            var marker = new google.maps.Marker({
		                position: results[0].geometry.location,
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