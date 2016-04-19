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
								<div class="form-group">
									<img src="img/captcha.jpg">
									<a href="#">Tạo mới</a>
								</div>
								<div class="form-group">
									<label>Mã bảo mật *</label>
									<input class="form-control" type="text" />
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
					<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3106.3084434838506!2d-77.05723249786116!3d38.87118436380632!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89b7b6df29ed2c27%3A0xaf83d0f8c013532f!2zTOG6p3UgTsSDbSBHw7Nj!5e0!3m2!1svi!2s!4v1459787144859" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
				</div>
			</div>
		</div><!--end row-->
	</div>
</section>
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">         
          <h4>{{ LANG.t('contact_err_title','Thông báo lỗi') }}</h4>
        </div>
        <div class="modal-body" style="padding:40px 50px;">
        	{% for er in error %}
        		<p>{{ er }}</p>
        	{% endfor %}
        </div>
      </div>
    </div>
</div>
{% if error %}
	<script>
	$(document).ready(function(){
	    $("#myModal").modal();  
	});
	</script>
{% endif %}
{% endblock body %}