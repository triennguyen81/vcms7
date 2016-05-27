{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}

<section id="main-page">
	<div class="banner-page">
        <img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
        <div class="title-banner-page">
            <h3>{{ LANG.t('contact-title_name',' liên hệ ') }}</h3>
        </div>
    </div>
{% include 'partials/breadcrumb.tpl' %}
	<div class="container">

		<div class="contact">
			<div class="maps-contact" id="map_canvas">

			</div>
			<div class="form-contact">
				<div class="row">
					<div class="col-md-6">
						<h4>{{ LANG.t('contact_title',' thông tin liên hệ ') }}</h4>
						<p>{{ LANG.t('contact_info',' Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim inventore veritatis ') }}</p>
						<h5><img src="{{ PUBLIC_ASSETS_URL }}img/img-icon-home.png" alt="">{{ LANG.t('contact_address',' Số Số M09, Tổ 1, Khu dân cư Gia Hòa, Khu phố 6, đường số 9, phường Phước Long B, Quận 9, TP.HCM ') }}</h5>
						<h5><img src="{{ PUBLIC_ASSETS_URL }}img/img-icon-phone.png" alt="">{{ LANG.t('contact_phone',' (08)35127788 ') }}</h5>
						<h5><img src="{{ PUBLIC_ASSETS_URL }}img/img-icon-mail.png" alt="">{{ LANG.t('contact_mail',' samhoanggia@gmail.com ') }}</h5>
					</div>
					<div class="col-md-6">
                        <form action="{{ BASE_URL }}contact"  method="post" class="form">
							<div class="form-group">
								<input required name="contacts_name" class="form-control" type="text" value="{{ contact.getName }}" placeholder="Tên" />
								<span><i class="fa fa-user"></i></span>
							</div>
							<div class="form-group">
								<input required name="contacts_email" class="form-control" type="email" value="{{ contact.getEmail }}" placeholder="Email" />
								<span><i class="fa fa-envelope"></i></span>
							</div>
							<div class="form-group">
								<input required name="contacts_title" class="form-control" type="text" value="{{ contact.getTitle }}" placeholder="Tiêu đề thông điệp" />
								<span><i class="fa fa-file-o" aria-hidden="true"></i></span>
							</div>
							<div class="form-group">
								<textarea required name="contacts_content" class="form-control" placeholder="Nội dung thông điệp">{{ contact.getContent }}</textarea>
								<span><i class="fa fa-comments"></i></span>
							</div>
							<div class="row">
								<div class="form-group col-md-6 col-sm-6">
									<div id="img_cap">
										<img src="{{captcha}}">
									</div>
									<a id="reload">Tạo mới</a>
								</div>
								<div class="form-group col-md-6 col-sm-6">
									<input required class="form-control" name="contacts_code" type="text" placeholder="Mã bảo mật"/>
								</div>
							</div>
							<div class="form-group">
								<button type="submit" class="btn btn-default">Gửi</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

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
        		<p>{{ LANG.t('contact_success_content','Chúc mừng bạn đã gửi thông tin đến Vinarem thành công!<p> Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất</p><h3>Xin cảm ơn bạn đã gửi liên hệ!</h3>') | raw}}</p>
        	</div>
      	</div>
    </div>
</div>
{% endif %}

{% endblock body %}

{% block custom_js %}
<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>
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
var address ="{{ LANG.t('contact_gmap_address','sjahdjskl') }}";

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
                { content: "<p id='map_cp_name'>{{ LANG.t('global_company_name','Sâm hoàng gia') }}</p>"+'<b>'+address+'</b>',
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