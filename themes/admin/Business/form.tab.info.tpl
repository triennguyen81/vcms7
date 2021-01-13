<div id="business-info" class="tab-pane active" style="width:100%">
	<div class="row">
		<div class="col-md-8">
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label>{% lang business_name = 'Tên doanh nghiệp' %}
							<small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small>
						</label>
						<input required type="text" class="form-control inputSlug" name="name" value="{{ business.getName }}"/>
						<p class="help-block">{% lang business_name_help = 'Tên doanh nghiệp, văn phòng, chi nhánh hoặc cửa hàng. Ví dụ: Công ty TNHH TMDT Giải Pháp Việt.' %}</p>
					</div>
				</div>
				<div class="col-md-6">
					<label for="slug">{% lang article_slug = 'SEO link' %}
						<small class="label bg-red">{% lang article_required = 'Bắt buộc' %}</small>
					</label>
					<input type="text" class="form-control returnSlug" id="slug" name="slug" placeholder="{% lang noedit article_seolink_placeholder = 'ten-bai-viet' %}" value="{{ business.getSlug }}"/>
					<p class="help-block">{% lang article_slug_help = 'SEO link tự động thêm hậu tố nếu bị trùng lặp' %}.</p>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label>{% lang business_short_name = 'Tên viết tắt' %}</label>
						<input type="text" class="form-control" name="short_name" value="{{ business.getShortName }}"/>
						<p class="help-block">{% lang business_short_name_help = 'Tên viết tắt hoặc giao dịch. Ví dụ: Viet Solution.' %}</p>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>{% lang business_english_name = 'Tên tiếng Anh' %}</label>
						<input type="text" class="form-control" name="english_name" value="{{ business.getEnglishName }}"/>
						<p class="help-block">{% lang business_english_name_help = 'Ví dụ: Viet Solution Co., Ltd.' %}</p>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label>Email</label>
						<input type="email" class="form-control" name="email" value="{{ business.getEmail }}"/>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>{% lang business_phone = 'Điện thoại' %}</label>
						<input type="tel" class="form-control" name="phone" value="{{ business.getPhone }}"/>
					</div>
				</div>
			</div>
			<div class="row">
				{% if SETTING.s('business_use_location', 0) %}
					<div class="col-md-6 form-group">
						{% set location = business.location %}
						{% include 'Location/parent.input.tpl' %}
						{{ business.getAddress }}
					</div>
				{% else %}
					<div class="col-md-6 form-group">
						<label>{% lang business_address = 'Địa chỉ' %}</label>
						<input type="text" class="form-control" name="address" value="{{ business.getAddress }}"/>
					</div>
				{% endif %}
				<div class="col-md-6 form-group">
					<label>{% lang business_description = 'Mô tả' %}</label>
					<textarea rows="7" name="description" class="form-control">{{ business.getDescription }}</textarea>
				</div>
			</div>
			<div class="row">
				{% include 'Business/form.attribute.tpl' %}
			</div>
		</div>
		<div class="col-md-4">
			{% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
				<div class="col-md-12 form-group">
					<label>{% lang business_category = 'Danh mục' %}</label>
					{% set categoryPrefix = 'businesses_' %}
					{% set data = business %}
					{% include 'Category/checklist.tpl' %}
				</div>
			{% endif %}
			<div class="col-md-6 form-group">
				<label>{% lang business_order = 'Thứ tự' %}</label>
				<input class="form-control" type="number" name="order" value="{{ business.getOrder }}"/>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					<label>{% lang business_status = 'Trạng thái' %}</label>
					<div class="radio">
						<label class="no-padding">
							<input type="radio" name="status" value="1" {{ business.getStatus or not business.getId ? 'checked="checked"' }} class="minimal"/>
							{% lang global_enable = 'Kích hoạt' %}
						</label>
					</div>
					<div class="radio">
						<label class="no-padding">
							<input type="radio" name="status" value="0" {{ business.getId and business.getStatus == 0 ? 'checked="checked"' }} class="minimal"/>
							{% lang global_disable = 'Vô hiệu hóa' %}
						</label>
					</div>
				</div>
			</div>
			<div class="col-md-12 form-group">
				<label>{% lang business_images = 'Hình ảnh doanh nghiệp' %}</label>
				{% fileinput 'business' = business.getId group = 'image'  %}
			</div>
		</div>
	</div>
</div>
