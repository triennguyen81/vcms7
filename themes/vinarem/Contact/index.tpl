{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
	<div class="container">
		<div class="row">
			<div style="margin-bottom: 30px; " class="col-md-5"><!--col-5-->
				<h3 class="title-contact">Liên hệ</h3>
        
			  	<div class="contact_info"></div>
		  	</div><!--end col-5-->
			<div class="col-md-7">
				<h3 class="title-contact">Gửi liên hệ</h3>
				<div class="wraper-form"><!--wrapper form-->
					<div class="row">
						<div class="col-md-12">
							<form action="{{ MODULE_URL }}"  method="post">
								<div class="form-group">
									<label>Họ tên *</label>
									<input name="contacts_name" class="form-control" type="text" value="{{ contact.getName }}" />
								</div>
								<div class="row">
									<div class="form-group col-md-6 col-sm-6">
										<label>Số điện thoại *</label>
										<input name="contacts_phone" class="form-control" type="text" value="{{ contact.getPhone }}" />
									</div>
									<div class="form-group col-md-6 col-sm-6">
										<label>Email *</label>
										<input name="contacts_email" class="form-control" type="text" value="{{ contact.getEmail }}" />
									</div>
								</div>
								<div class="form-group">
									<label>Tiêu đề *</label>
									<input name="contacts_title" class="form-control" type="text" value="{{ contact.getTitle }}" />
								</div>
								<div class="form-group">
									<label>Nội dung *</label>
									<textarea name="contacts_content" class="form-control">{{ contact.getContent }}</textarea>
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
{% endblock body %}