{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}

<section id="main-page">
	<div class="container">
		<div class="row">
			<div style="margin-bottom: 30px; " class="col-md-5"><!--col-5-->
				<h3 class="title-contact">Liên hệ</h3>

			  	<div class="contact_info1">
			  		{% set content = LANG.t('contact_content', STRING.htmlEncode('<table style="table-layout: fixed; border-color: #ff9900;" border="3" cellpadding="5px">
						<tbody>
						<tr>
						<td style="padding: 5px;" width="width: auto;">
						<p><span style="font-size: 12pt; color: #000000;"><strong>Địa chỉ: <span style="color: #ff0000;">313</span></strong> Cộng Hòa, P.13, Q.Tân Bình, Tp.HCM</span><br><span style="font-size: 12pt; color: #000000;"><strong>Điện thoại</strong>: (08) 39 485 821</span><br><span style="font-size: 12pt; color: #000000;"><em> - Hotline</em>: 0915 892 895</span><br><span style="font-size: 12pt; color: #000000;"><em> - Tư vấn</em>: 0916 35 35 22</span><br><span style="font-size: 12pt; color: #000000;"><em> - Kinh doanh</em>: 0982 743&nbsp;888</span><br><span style="font-size: 12pt; color: #000000;"><strong>Xưởng sản xuất:<br></strong></span><span style="font-size: 12pt;">&nbsp; &nbsp; -1362 Huỳnh Tấn Phát, P. Phú Mỹ, Q.7, Tp.HCM</span><br><span style="font-size: 12pt;">&nbsp; &nbsp; - Số 4 KCN Tân Bình, Tây Thạnh, Tân Phú, HCM</span><br><span style="font-size: 12pt; color: #000000;"><strong>Tài khoản ngân hàng công ty</strong>: Ngân hàng Vietcombank</span><br><span style="font-size: 12pt; color: #000000;"><em> - Số tài khoản</em>: 0071 000 916 073</span></p>
						<p><span style="font-size: 12pt; color: #000000;"><strong>Trang chủ</strong>: <span style="color: #0000ff;"><em><strong><a style="color: #0000ff;" title="Rèm cửa - Màn cửa" href="http://www.vinarem.com/" target="_blank">www.vinarem.com</a></strong></em></span></span><br><span style="font-size: 12pt; color: #000000;"><strong>Email</strong>: </span><br><span style="font-size: 12pt; color: #000000;"><em>- Công ty:</em> <span style="color: #0000ff;"><em>vinaremlove@gmail.com</em></span></span><br><span style="font-size: 12pt; color: #000000;"><em>- Đặt hàng:</em> <span style="color: #0000ff;"><em>dathangvinarem@gmail.com</em></span></span></p>
						<p><span style="color: #000000;"><strong><span style="font-size: 12pt;"> Cảm ơn quý khách đã ghé thăm website VINAREM !</span></strong></span></p>
						</td>
						</tr>
						</tbody>
						</table>')) %}
					{{ STRING.htmlDecode(content) | raw }}
			  	</div>
		  	</div><!--end col-5-->
			<div class="col-md-7">
				<h3 class="title-contact">Gửi liên hệ</h3>
				<div class="wraper-form"><!--wrapper form-->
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