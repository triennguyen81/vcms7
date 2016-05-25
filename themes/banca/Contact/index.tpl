{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}

<section id="main-page" class="contacts">
	<div class="container">
		<div class="row">
			<div style="margin-bottom: 30px; " class="col-md-5"><!--col-5-->
				<h3 class="title-contact">Liên hệ</h3>

			  	<div class="contact_info1">
			  		<div class="fb-page" data-href="https://www.facebook.com/bancadoithuong/" data-small-header="false" data-adapt-container-width="true" data-hide-cover="true" data-show-facepile="false"><div class="fb-xfbml-parse-ignore"><blockquote cite="https://www.facebook.com/bancadoithuong/"><a href="https://www.facebook.com/bancadoithuong/">Bắn Cá Đổi Thưởng Community</a></blockquote></div></div>
			  	</div>
		  	</div><!--end col-5-->
			<div class="col-md-7">
				<h3 class="title-contact">Gửi liên hệ</h3>
				<div class="wraper-form">
					<div class="row">
						<div class="col-md-12">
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
									<textarea required name="contacts_content" class="form-control">{{ contact.getContent }}</textarea>
								</div>
								<div class="row">
									<div class="form-group col-md-6 col-sm-6">
										<div id="img_cap">
											<img src="{{captcha}}">
										</div>
										<a id="reload">Tạo mới</a>
									</div>
									<div class="form-group col-md-6 col-sm-6">
										<label>Mã bảo mật *</label>
										<input required class="form-control" name="contacts_code" type="text" />
									</div>
								</div>
								<div class="form-group">
									<button type="submit">Gửi đi</button>
									<button type="reset">Nhập lại</button>
								</div>
							</form>
						</div><!--end col 12-->
					</div><!--end row-->
				</div><!--end wrap form-->
			</div><!--end col 7-->
			<div class='col-md-12'>
				<div id="gmap">
					<div id="map_canvas"></div>
				</div>
			</div>
		</div><!--end row-->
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

// Script map
var geocoder;
var map;
var address ="{{ LANG.t('contact_address','313 Cộng Hòa, phường 13, quận Tân Bình, thành phố Hồ Chí Minh') }}";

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
                { content: "<p id='map_cp_name'>{% lang contact_company_name = 'Công ty cổ phần Vinarem' %}</p>"+'<b>'+address+'</b>',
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