{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}

<section id="main-page">
    {% include 'partials/banner_page.tpl' %}
	<div class="main-contact">
	<section class="container">
		<div class="row">
			<div class="col-md-3">
				{% include 'partials/sidebar.tpl' %} 
			</div>
			<div class="col-md-9">
				<div class="maps-contact" id="map_canvas"></div>
				<div class="info-contact">
					<div class="row">
						<div class="col-md-4">
							<div class="content-contact">
								<img src="{{ PUBLIC_ASSETS_URL }}img/icon-contact.png" alt="">
								<h5>141-143-145-147 Chợ Lớn, Phường 11, Quận 6, TP.HCM </h5>
							</div>
						</div>
						<div class="col-md-4">
							<div class="content-contact">
								<img src="{{ PUBLIC_ASSETS_URL }}img/icon-contact1.png" alt="">
								<h5>Số điện thoại: </h5>
								<p>(08) 3755.8849 - 3755.8850</p>
							</div>
						</div>
						<div class="col-md-4">
							<div class="content-contact">
								<img src="{{ PUBLIC_ASSETS_URL }}img/icon-contact2.png" alt="">
								<h5>company@gmail.com</h5>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-10 col-md-offset-1">
						<div class="form-mail">
							<div class="title">
								<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore. velit esse cillum dolore.</p>
							</div>
							<div class="form">
								<form action="{{ BASE_URL }}contact"  method="post" class="form">
								<div class="row">									<div class="col-sm-6 form-group">
										<input required name="contacts_name" class="form-control" type="text" value="{{ contact.getName }}" placeholder="Họ và Tên" />
									</div>
									<div class="col-sm-6 form-group">
										<input required name="contacts_phone" class="form-control" type="text" value="{{ contact.getPhone }}" placeholder="Số điện thoại" />
									</div>
									<div class="col-sm-6 form-group">
										<input required name="contacts_email" class="form-control" type="email" value="{{ contact.getEmail }}" placeholder="Email" />
									</div>
									<div class="col-sm-6 form-group">
										<input required name="contacts_title" class="form-control" type="text" value="{{ contact.getTitle }}" placeholder="Tiêu đề" />
									</div>
									<div class="col-sm-12 form-group">
										<textarea required name="contacts_content" class="form-control" placeholder="Nội dung thông điệp">{{ contact.getContent }}</textarea>
									</div>
										<div class="form-group col-md-6 col-sm-6">
											<div id="img_cap">
												<img src="{{ captcha }}" alt="Mã chống spam">
											</div>
											<a id="reload">Tạo mới</a>
										</div>
										<div class="form-group col-md-6 col-sm-6">
											<input required class="form-control" name="contacts_code" type="text" placeholder="Mã bảo mật"/>
										</div>
									</div>
									<div class="form-group button-submit">
										<button type="submit" class="btn btn-default">Gửi</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				

			</div>
		</div>
	</section>
		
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
        		<p>{{ LANG.t('contact_success_content','Chúc mừng bạn đã gửi thông tin đến Vinarem thành công!<p> Chúng tôi sẽ liên lạc với bạn trong thời gian sớm nhất</p><h3>Xin cảm ơn bạn đã gửi liên hệ!</h3>') | raw }}</p>
        	</div>
      	</div>
    </div>
</div>
{% endif %}

{% endblock body %}

{% block custom_js %}
<script src="http://maps.google.com/maps/api/js?sensor=false" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){

    $("#reload").click(function(){
	    $.get("{{ BASE_URL }}contact/captcha", function(data, status){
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
var address ="{{ LANG.t('contact_gmap_address','Số Số M09, Tổ 1, Khu dân cư Gia Hòa, Khu phố 6, đường số 9, Phường Phước Long B, Quận 9, TP.HCM') }}";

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