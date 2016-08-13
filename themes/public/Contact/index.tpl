{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section class="contact">
	<div class="container">
		<h1>{{ LANG.t('contact_title', 'Liên hệ') }}</h1>

		<div id="contact-map"></div>

		<div class="form-contact">
			<div class="row">
				<div class="col-md-6">
					<p>
						<img src="{{ PUBLIC_ASSETS_URL }}img/img-icon-home.png" alt="Địa chỉ">
						{{ LANG.t('contact_address', 'A75/6F/14 Bạch Đằng, Phường 2, Quận Tân Bình, TP.HCM') }}
					</p>
					<p>
						<img src="{{ PUBLIC_ASSETS_URL }}img/img-icon-phone.png" alt="Điện thoại">
						{{ LANG.t('contact_phone','(08) 6297 2066') }}
					</p>
					<p>
						<img src="{{ PUBLIC_ASSETS_URL }}img/img-icon-mail.png" alt="Email">
						{{ LANG.t('contact_mail','info@vietsol.net') }}
					</p>
					<p>{{ contactContent | raw }}</p>
				</div>
				<div class="col-md-6">
                    <form action="{{ BASE_URL }}contact"  method="post" class="form">
						<div class="form-group">
							<label><i class="fa fa-user"></i> {% lang contact_label_name = 'Họ tên' %}</label>
							<input required name="contacts_name" class="form-control" type="text" value="{{ contact.getName }}" />
						</div>
						<div class="form-group">
							<label><i class="fa fa-envelope"></i> {% lang contact_label_email = 'Email' %}</label>
							<input required name="contacts_email" class="form-control" type="email" value="{{ contact.getEmail }}" />
						</div>
						<div class="form-group">
							<label><i class="fa fa-file-o"></i> {% lang contact_label_subject = 'Tiêu đề' %}</label>
							<input required name="contacts_title" class="form-control" type="text" value="{{ contact.getTitle }}" />
						</div>
						<div class="form-group">
							<label><i class="fa fa-comments"></i> {% lang contact_label_content = 'Nội dung' %}</label>
							<textarea required name="contacts_content" class="form-control">{{ contact.getContent }}</textarea>
						</div>
						<div class="row">
							<div class="form-group col-md-6 col-sm-6">
								<div id="img_cap">
									<img src="{{ captcha }}" alt="Mã chống spam">
								</div>
								<a id="reload">{% lang contact_reload_captcha = 'Tạo mã chống spam mới' %}</a>
							</div>
							<div class="form-group col-md-6 col-sm-6">
								<label><i class="fa fa-comments"></i> {% lang contact_captcha = 'Mã chống spam' %}</label>
								<input required class="form-control" name="contacts_code" type="text"/>
							</div>
						</div>
						<div class="form-group">
							<button type="submit" class="btn btn-primary"><i class="fa fa-send"></i> Gửi</button>
						</div>
					</form>
				</div>
			</div>
		</div><!-- .form-contact -->
	</div><!-- .container -->
</section><!-- .contact -->

{% endblock body %}

{% block custom_js %}
<!-- Register google api key by tech@vietsol.net account -->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBJUaQ1TMD51WpfWrl3-lM3O3hfYIQyigM&callback=initMap" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
    $("#reload").click(function(){
	    $.get("{{ BASE_URL }}contact/captcha", function(data, status){
			$('#img_cap').html(data);
	        // alert("Data: " + data + "\nStatus: " + status);
	    });
	});
});

// Script map
var geocoder;
var map;
var address ="{{ LANG.t('contact_gmap_address','A75/6F/14 Bạch Đằng, Phường 2, Quận Tân Bình, TP.HCM') }}";

function initMap() {
    geocoder = new google.maps.Geocoder();
    var latlng = new google.maps.LatLng({{ SETTING.s('contact_gmap_latitude','10.815731') }},{{ SETTING.s('contact_gmap_longitude','106.672115') }});
    var myOptions = {
		zoom: 16,
		center: latlng,
		mapTypeControl: true,
		mapTypeControlOptions: {style: google.maps.MapTypeControlStyle.DROPDOWN_MENU},
		navigationControl: true,
		mapTypeId: google.maps.MapTypeId.ROADMAP
    };
    map = new google.maps.Map(document.getElementById("contact-map"), myOptions);
    if (geocoder) {
		geocoder.geocode({
		{% if SETTING.s('contact_gmap_type', 'location') == 'location' %}
			'location': latlng
		{% endif %}
		{% if SETTING.s('contact_gmap_type', 'address') == 'address' %}
			'address': address
		{% endif %}
		}, function(results, status) {
	        if (status == google.maps.GeocoderStatus.OK) {
				if (status != google.maps.GeocoderStatus.ZERO_RESULTS) {
					map.setCenter(results[0].geometry.location);

		            var infowindow = new google.maps.InfoWindow(
		                { content: "<p id='map_cp_name'>{{ LANG.t('global_company_name','Viet Solution') }}</p>"+'<b>'+address+'</b>',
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