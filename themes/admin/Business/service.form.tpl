{% extends 'layout.tpl' %}
{% block custom_css %}{% endblock %}
{% block header %}
	{% if type == 1 %}
		{% lang business_service_header = 'Dịch vụ CNTT' %}
	{% else %}
		{% lang business_product_header = 'Sản phẩm CNTT' %}
	{% endif %}

{% endblock %}
{% block body %}
	<div class="col-md-12">
		<form action="{{ MODULE_URL }}saveservice/{{ item.getId }}" method="post">
			<input type="hidden" name="type" value="{{ type }}">
			<div class="box box-info">
				<div class="box-header with-border">
					{% if not business.getId %}
						<i class="fa fa-plus-circle text-light-blue"></i>
					{% else %}
						<i class="fa fa-edit text-light-blue"></i>
					{% endif %}
					<h3 class="box-title">
						{% if not business.getId %}
							{% lang global_create = 'Tạo mới' %}
						{% else %}
							{% lang business_edit = 'Chỉnh Sửa: ' %}<b>{{ item.getName }}</b>
						{% endif %}
					</h3>
				</div>
				<div class="box-body">
					<div class="row">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<label>{% lang global_name = 'Tên' %}
											<small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small>
										</label>
										<input required type="text" class="form-control inputSlug" name="name" value="{{ item.getName }}"/>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label for="group">{% lang business_service_group = 'Nhóm' %}
										</label>
										<select name="group_id" id="group" class="form-control">
                                            {% for group in groups %}
                                                <option value="{{ group.getId }}" {{group.getId == item.getGroupId ? 'selected'}}>{{group.getName}}</option>
                                            {% endfor %}
											
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="form-group">
										<label for="year">{% lang business_year_make = 'Năm phát hành' %}
										</label>
										<input type="text" class="form-control returnSlug" id="year" name="year" value="{{ item.getYear }}"/>
									</div>
								</div>
							</div>
							<div class="form-group">
								<label for="supplier">{% lang business_service_supplier = 'Nhà cung cấp' %}
								<small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small>
								</label>
								<select required data-placeholder="{% lang business_supplier_lable = 'Nhập tên nhà cung cấp' %}" name="supplier_id" style="width: 100%;" class="select2 select-supplier">
                                    {% if item.getSupplier %}
                                        <option value="{{ item.getSupplier.getId }}">{{item.getSupplier.getName}}</option>
                                    {% endif %}
                                    <option></option>
                                </select>
							</div>
							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label for="market">{% lang business_market = 'Thị trường' %}
										</label>
										<select name="market" id="market" class="form-control">
											<option value="1" {{ item.getMarket == 1 ? 'selected' : '' }}>{% lang business_market_national = 'Trong nước' %}</option>
											<option value="2" {{ item.getMarket == 2 ? 'selected' : '' }}>{% lang business_market_international = 'Nước ngoài' %}</option>
											<option value="3" {{ item.getMarket == 3 ? 'selected' : '' }}>{% lang business_market_worldwide = 'Toàn cầu' %}</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>{% lang business_customer = 'Khách hàng tiêu biểu' %}</label>
										<input type="text" class="form-control" name="customer" value="{{ item.getCustomer }}"/>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-8">
									<div class="form-group">
										<label>{% lang global_description = 'Mô tả' %}</label>
										<textarea name="description" id="description" cols="30" rows="3" class="form-control">{{ item.getDescription }}</textarea>
									</div>

								</div>
								<div class="col-md-4">
									<div class="form-group">
										<label>{% lang business_status = 'Trạng thái' %}</label>
										<div class="radio">
											<label class="no-padding">
												<input type="radio" name="status" value="1" {{ item.getStatus or not item.getId ? 'checked="checked"' }} class="minimal"/>
												{% lang global_enable = 'Kích hoạt' %}
											</label>
										</div>
										<div class="radio">
											<label class="no-padding">
												<input type="radio" name="status" value="0" {{ item.getId and item.getStatus == 0 ? 'checked="checked"' }} class="minimal"/>
												{% lang global_disable = 'Vô hiệu hóa' %}
											</label>
										</div>
									</div>
								</div>
							</div>

						</div>

					</div>
				</div>
				<!-- .box-body -->
				<div class="box-footer">
					<div class="col-md-9">
						<button type="submit" name="submit" class="btn btn-primary pull-right">
							{% if not item.getId %}
								{% lang global_btn_add = 'Thêm mới' %}
							{% else %}
								{% lang global_btn_edit = 'Sửa' %}
							{% endif %}
						</button>
						{% if not item.getId %}
							<button type="reset" class="btn btn-default pull-right" title="{% lang noedit global_btn_cancel_title = 'Bỏ qua cập nhật thông tin trên' %}">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
						{% else %}
							<a href="{{ MODULE_URL }}{{ type == 1 ? 'service' : 'product'}}" class="btn btn-default pull-right" title="{% lang noedit global_btn_cancel_title = 'Bỏ qua cập nhật thông tin trên' %}">{% lang global_btn_cancel = 'Bỏ qua' %}</a>
						{% endif %}
					</div>

				</div>
				<!-- .box-footer -->
			</div>
		</form>
	</div>
{% endblock %}
{% block custom_js %}
<script>
$vsAdmin.initSelect();
// Initialize select search for user and product
var $userSearchData = {
    container: $('.select-supplier'),
    url: '{{ BASE_URL }}business/suggest',
    displaySelectedMessage: true,
    
}
$(document).ready(function(){
    $vsAdmin.selectSearch($userSearchData);
});
</script>
{% endblock %}
