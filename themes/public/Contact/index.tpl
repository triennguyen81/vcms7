{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
.vs-google-map{
	height: 400px
}
</style>
{% endblock custom_css %}

{% block body %}
<section class="contact">
	<div class="container">
		<div class="row ct_top">
			<div class="left col-md-7 col-sm-7 col-xs-12">
				<div class="title col-md-12">
					<p>{% lang contact_company_name = 'CÔNG TY TNHH SONG THẢO' %}<br> <span>{% lang contact_company_desc = 'Độc quyền nhập khẩu & phân phối dược mỹ phẩm Swissline tại Việt Nam' %}</span></p>
				</div>
				<div class="item col-md-12">
					<p>{% lang contact_head_quarter = 'Trụ sở chính' %}:<br><span>{% lang contact_head_quarter_address = '42/242 Hoàng Hoa Thám, Phường 7, Quận Bình Thạnh, Tp.HCM' %}</span></p>
				</div>
				<div class="item col-md-12">
					<p>{% lang contact_showroom = 'Showroom công ty' %}:<br><span>{% lang contact_showroom_address = '63 Cách Mạng Tháng 8, Phường Bến Thành, Quận 1, Tp.HCM' %}</span></p>
				</div>
				<div class="clearfix"></div>
				<div class="item col-md-6">
					<p>{% lang contact_tell = 'Tell' %}:<br><span>{% lang contact_tell_number = '(08) 62911781' %}</span></p>
				</div>
				<div class="item col-md-6">
					<p>Fax:<br><span>{% lang contact_fax = '(08) 62911804' %}</span></p>
				</div>
				<div class="item col-md-6">
					<p>Hotline:<br><span>{% lang contact_hotline = '0902 482 439 - 0908 138 821' %}</span></p>
				</div>
				<div class="item col-md-6">
					<p>Email:<br><span>{% lang contact_admin_email = 'swisslinevietnam@swisslinevietnam.com' %}</span></p>
				</div>
				<div class="item col-md-6">
					<p>{% lang contact_coop = 'Liên kết mở đại lý, spa' %} : <br><span>{% lang contact_coop_number = '0908 138 821 - 0903 932 226' %}</span></p>
				</div>
				<div class="clearfix"></div>
			</div>

			<div class="right col-md-5 col-sm-5 col-xs-12 contact-right">
				<p class="col-md-12 padingtop20">
					<span class="same">{% lang contact_distribute_north = 'ĐDPP Khu vực phía Bắc' %}</span><br>
					<span class="diff">{% lang contact_distribute_company = 'CÔNG TY TNHH GIẢI PHÁP A+ VIỆT NAM' %}</span>
				</p>
				<p class="col-md-12">
					<span class="same">{% lang contact_distribute_brand = 'Chi nhánh' %}:</span><br>
					<span class="same_1">{% lang contact_distribute_address = '611 Bạch Đằng. P. Chương Dương, Q. Hoàn Kiếm, Hà Nội' %}</span>
				</p>
				<div class="clearfix"></div>
				<p class="col-md-4">
					<span class="same">{% lang contact_tell = 'Tell' %}:</span><br>
					<span class="same_1">{% lang contact_distribute_tell = '(04) 6654 8866' %}</span>
				</p>
				<p class="col-md-7 col-md-offset-1">
					<span class="same">{% lang contact_distribute_coop = 'Liên kết mở đại lý, spa khu vực phía Bắc' %}:</span><br>
					<span class="same_1">{% lang contact_distribute_coop_number = '0934 536 837' %}</span>
				</p>
				<p class="col-md-4">
					<span class="same">Hotline:</span><br>
					<span class="same_1">{% lang contact_distribute_hotline = '(04) 6654 8866' %}</span>
				</p>
				<p class="col-md-7 col-md-offset-1">
					<span class="same">Email:</span><br>
					<span class="same_1">{% lang contact_distribute_email = 'swisslinevietnam@ymail.com' %}</span>
				</p>
			</div>
		</div>

		<div class="row ct_bottom">
			<!-- left -->
			<div class="left col-md-7 col-sm-7 col-xs-12">
				<div class="frm_contact">
					<div class="title_frm col-md-12">
						<h3>{% lang contact_form_title = 'Form liên hệ' %}</h3>
						<p>{% lang contact_form_desc = 'Để Chúng tôi có thể hỗ trợ bạn một cách nhanh chóng, vui lòng Chọn mong muốn và điền đầy đủ thông tin vào form dưới đây.' %}</p>
					</div>
					<form action="{{ MODULE_URL }}send" method="post" role="form">
						<div class="form-group col-md-4">
							<input type="text" class="form-control" name="name" placeholder="{% lang contact_name_placeholder = 'Họ & tên*' %}" value="{{ contact.getName }}">
						</div>
						<div class="form-group col-md-4">
							<input type="text" class="form-control" name="phone" placeholder="{% lang contact_phone_placeholder = 'Điện thoại' %}" value="{{ contact.getPhone }}">
						</div>
						<div class="form-group col-md-4">
							<input type="email" class="form-control" name="email" placeholder="Email*" value="{{ contact.getEmail }}">
						</div>
						<div class="form-group col-md-12">
							<input type="text" class="form-control" name="title" placeholder="{% lang contact_title_placeholder = 'Tiêu đề' %}" value="{{ contact.getTitle }}">
						</div>
						<div class="form-group col-md-12">
							<textarea name="content" class="form-control" rows="5" placeholder="{% lang contact_content_placeholder = 'Nội dung*' %}">{{ contact.getContent }}</textarea>
						</div>
						<div class="form-group col-md-6">
							<div class="line form-group">
								<input type="text" class="form-control" name="captcha" placeholder="{{ LANG.t('contact_input_code', 'Mã bảo mật*') }}">
							</div>
						</div>
						<div class="form-group col-md-6">
							<span id="img_cap">
								<img src="{{ captcha }}" alt="Captcha" style="max-width: 100px">
							</span>
							<i class="fa fa-refresh" aria-hidden="true" style="cursor: pointer"></i>
						</div>
						<div class="form-group col-md-12 center">
							<button type="submit" class="btn">{% lang contact_send_button = 'Gửi' %}</button>
						</div>
					</form>
				</div>
			</div><!-- end left -->

			<div class="right col-md-5 col-sm-5 col-xs-12">
				<div class="vs-google-map"></div>
			</div><!-- end right -->
		</div>
	</div>
</section>
{% endblock body %}

{% block custom_js %}
<!-- Register google api key by tech@vietsol.net account -->
<script type="text/javascript">
$(document).ready(function(){
	$(".fa-refresh").click(function(){
	    $.get("{{ BASE_URL }}contact/captcha&w=100", function(data, status){
			$('#img_cap').html(data);
	    });
	});

	// Script map
	$vs.GoogleMap({
	    container: '.vs-google-map',
	    latitude: {{ SETTING.s('contact_gmap_latitude','10.815731') }},
	    longitude: {{ SETTING.s('contact_gmap_longitude','106.672115') }},
	    title: '{{ SETTING.s('contact_gmap_title', 'Viet Solution') }}',
	    address: '{{ SETTING.s('contact_gmap_address', '42/242 Hoàng Hoa Thám, Phường 7, Quận Bình Thạnh, TP.HCM') }}',
	    geoCodeType: '{{ SETTING.s('contact_gmap_type', 'location') }}'
	});
});
</script>
{% endblock custom_js %}