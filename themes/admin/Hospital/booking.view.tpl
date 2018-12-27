<style type="text/css">
/*.booking-info {
	margin-bottom: 20px;
}*/
.booking-info h5,
.more-info h5 {
	padding: 5px;
}
.booking-info dt {
	width: 120px !important;
}
.booking-info dd {
	margin-left: 135px !important;
}
.booking-type .label {
	font-size: 13px;
}
</style>
<div class="table-responsive">
	<div class="row">
		<div class="booking-info col-md-6">
			<h5 class="bg-aqua-active">{% lang hospital_booking_personal_info = 'Thông tin cá nhân' %}</h5>
			<dl class="dl-horizontal">
				<dt>{% lang hospital_booking_name = 'Họ tên' %}:</dt><dd>{{ booking.getName }}</dd>
				<dt>{% lang hospital_booking_birtday = 'Ngày sinh' %}:</dt><dd>{{ booking.getBirthday|date('d/m/Y') }}</dd>
				{% set genders = constant('VSProfileGender::TYPE') %}
				<dt>{% lang hospital_booking_gender = 'Giới tính' %}:</dt><dd>{{ LANG.t('profile_gender_'~booking.getGender, genders[booking.getGender]) }}</dd>
				<dt>Email:</dt><dd>{{ booking.getEmail }}</dd>
				<dt>{% lang hospital_booking_phone = 'Điện thoại' %}:</dt><dd>{{ booking.getPhone }}</dd>
				<dt>Địa chỉ:</dt><dd>{{ booking.getAddress }}</dd>
			</dl>
		</div>
		<div class="booking-info col-md-6">
			<h5 class="bg-aqua-active">{% lang hospital_booking_booking_info = 'Thông tin đặt khám' %}</h5>
			<dl class="dl-horizontal">
				<dt>{% lang hospital_booking_status = 'Tình trạng' %}:</dt>
				<dd>
					{% set bookingStatuses = constant("VSBookingStatus::STATUS") %}
					<select data-id="{{ booking.getId }}" class="vs-select booking-status form-control">
						{% for value, status in bookingStatuses %}
						<option value="{{ value }}"{% if booking.getStatus == value %} selected{% endif %}>
						{{ LANG.t('booking_status_'~value, status) }}</option>
						{% endfor %}
					</select>
				</dd>
				<dt>{% lang hospital_booking_time = 'Thời gian khám' %}:</dt><dd>{{ booking.getTime|date('d/m/Y') }}</dd>
				<dt>{% lang hospital_booking_created_at = 'Thời điểm đặt' %}:</dt><dd>{{ booking.getCreatedAt|date('d/m/Y h:i:s') }}</dd>
				<dt>{% lang hospital_booking_department = 'Khoa' %}:</dt><dd>{{ booking.department.getTitle }}</dd>
				<dt>{% lang hospital_booking_symptom = 'Triệu chứng' %}:</dt><dd>{{ booking.getSymptom }}</dd>
			</dl>
		</div>
	</div>
	<div class="row">
		<div class="booking-info col-md-12">
			<form id="frm-booking-reply" action="{{ MODULE_URL }}bookingreply" method="post">
				<input type="hidden" name="booking_id" value="{{ booking.getId }}">
				<h5 class="bg-aqua-active"><strong>Gửi phản hồi email</strong></h5>
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Gửi từ</label>
							<input name="title" type="text" class="form-control" value="{{ LANG.t('hospital_booking_reply_default_title', '['~SETTING.s('global_website_name', 'Viet Solution')~'] Phản hồi thông tin đặt lịch khám #'~booking.getId) }}">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Gửi từ</label>
							<input name="from" type="text" class="form-control" value="{{ ADMIN.getEmail }}">
						</div>
					</div>
				</div>
				<div class="form-group">
					<label>Cc</label>
					<input name="cc" type="text" class="form-control" value="{{ SETTING.s('hospital_booking_reply_default_cc', '') }}">
					<p class="help-block">Email cách nhau bởi dấu chấm phẩy (;).</p>
				</div>
				<div class="form-group">
					<textarea name="content" style="height: 200px" class="reply-content form-control"></textarea>
				</div>
				<div class="row">
					<div class="col-md-12 form-group">
						<div class="pull-right btn-group">
							<button type="button" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_ignore = 'Bỏ qua' %}</button>
							<button type="submit" class="btn btn-primary"><i class="fa fa-send"></i> {% lang global_send = 'Gửi' %}</button>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						{% include 'partials/ajax.messagebox.tpl' %}
					</div>
				</div>
			</form>
		</div>
	</div>
	{% if SETTING.s('order_admin_detail_view_additional_info', 0) %}
	<div class="row">
		<div class="col-md-12 more-info">
			<h5 class="bg-green">{% lang hospital_booking_additional_info = 'Thông tin thêm' %}</h5>
			<dl class="dl-horizontal">
				{% if SETTING.s('order_admin_detail_view_invoice_info',0)==1 and booking.getNeedInvoice==1 %}
				<dt>{% lang hospital_booking_need_invoice = 'Yêu cầu xuất hoá đơn' %}:</dt><dd>{% if booking.getNeedInvoice==1 %}{% lang global_yes = 'Có' %}{% else%}{% lang global_no = 'Không' %}{% endif %}</dd>
				<dt>{% lang hospital_booking_company_name = 'Tên công ty' %}:</dt><dd>{{ booking.getCompanyName }}</dd>
				<dt>{% lang hospital_booking_company_address = 'Địa chỉ công ty' %}:</dt><dd>{{ booking.getCompanyAddress }}</dd>
				<dt>{% lang hospital_booking_company_tax_code = 'Mã số thuế' %}:</dt><dd>{{ booking.getCompanyTaxCode }}</dd>
				{% endif %}
				{% if booking.getNote is not empty %}<dt>{% lang hospital_booking_note = 'Ghi chú' %}:</dt><dd>{{ booking.getNote }}</dd>{% endif %}
			</dl>
		</div>
	</div>
	{% endif %}
</div><!-- .table-responsive -->
{% include 'Hospital/booking.view.js.tpl' %}
