{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/datepicker3.css">
<style type="text/css">
    #frmDatepicker{position: relative !important;}
    .datepicker .dropdown-menu {position: absolute !important; top: 360px !important; left: 0 !important;}
</style>
{% endblock custom_css %}
<div class="col-md-12">
    <form action="{{ MODULE_URL }}" method="post">
        <div class="box box-info collapsed-box">
            <div class="box-header with-border">
                <h3 class="box-title">{% lang user_filter = "Lọc thành viên" %}</h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-default" data-widget="collapse">Lọc</button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <div class="box-body">
                <div class="row" id="filter">
                    <div class="col-md-3 form-group">
                        <label for="search-name">{% lang user_name = "Họ Tên" %}</label>
                        <input id="search-name" value="{{ filters['search'] }}" name="search" type="text" class="filter-input form-control" />
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="search-email">Email</label>
                        <input id="search-email" value="{{ filters['email'] }}" name="email" type="text" class="filter-input form-control" />
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="search-phone">{% lang user_phone = "Điện thoại" %}</label>
                        <input id="search-phone" value="{{ filters['phone'] }}" name="phone" type="text" class="filter-input form-control" />
                    </div>
                    <div class="col-md-3 form-group">
                        <label>{% lang user_gender = "Giới tính" %}</label>
                        <select name="gender" class="select2 form-control" style="width: 100%;">
                            <option value="0">{% lang noedit user_filter_any = "Bất kỳ" %}</option>
                            <option value="1"{{ (filters['gender']==1)?' selected':'' }}>{% lang user_gender_male = "Nam" %}</option>
                            <option value="2"{{ (filters['gender']==2)?' selected':'' }}>{% lang user_gender_female = "Nữ" %}</option>
                        </select>
                    </div>
                    <div class="col-md-5 form-group">
                        <label for="search-address">{% lang user_address = "Địa chỉ" %}</label>
                        <input id="search-address" value="{{ filters['search'] }}" name="search" type="text" class="filter-input form-control" />
                    </div>
                    <div class="col-md-7 form-group">
                        <label>{% lang user_birthday = "Ngày sinh" %}</label>
                        <div class="col-md-12">
                            <div class="row">
                                {% lang user_filter_from = "Từ" %}:
                                <select name="from_day" class="filter-input select2" style="width: 60px;">
                                    <option value="0">dd</option>
                                    {% for i in 1..31 %}
                                    <option value="{{ i }}"{% if i==filters['from_day'] %} selected{% endif %}>{{ i }}</option>
                                    {% endfor %}
                                </select>
                                /
                                <select name="from_month" class="filter-input select2" style="width: 60px;">
                                    <option value="0">mm</option>
                                    {% for i in 1..12 %}
                                    <option value="{{ i }}"{% if i==filters['from_month'] %} selected{% endif %}>{{ i }}</option>
                                    {% endfor %}
                                </select>
                                /
                                <select name="from_year" class="filter-input select2" style="width: 70px;">
                                    <option value="0">yyyy</option>
                                    {% set currentYear = "now"|date('Y') %}
                                    {% for i in (currentYear-80)..(currentYear-13) %}
                                    <option value="{{ i }}"{% if i==filters['from_year'] %} selected{% endif %}>{{ i }}</option>
                                    {% endfor %}
                                </select>
                                {% lang user_filter_to = "Đến" %}:
                                <select name="to_day" class="filter-input select2" style="width: 60px;">
                                    <option value="0">dd</option>
                                    {% for i in 1..31 %}
                                    <option value="{{ i }}"{% if i==filters['to_day'] %} selected{% endif %}>{{ i }}</option>
                                    {% endfor %}
                                </select>
                                /
                                <select name="to_month" class="filter-input select2" style="width: 60px;">
                                    <option value="0">mm</option>
                                    {% for i in 1..12 %}
                                    <option value="{{ i }}"{% if i==filters['to_month'] %} selected{% endif %}>{{ i }}</option>
                                    {% endfor %}
                                </select>
                                /
                                <select name="to_year" class="filter-input select2" style="width: 70px;">
                                    <option value="0">yyyy</option>
                                    {% for i in (currentYear-80)..(currentYear-13) %}
                                    <option value="{{ i }}"{% if i==filters['to_year'] %} selected{% endif %}>{{ i }}</option>
                                    {% endfor %}
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="search-current-coin-from">{% lang user_filter_current_coin = "Số điểm hiện có" %}</label>
                        <div class="form-inline">
                            {% lang user_filter_from = "Từ" %}:
                            <div class="input-group">
                                <input id="search-current-coin-from" name="current_coin_from" style="width: 70px;" type="text" class="filter-input vsnumber form-control" />
                                <span class="input-group-addon">xu</span>
                            </div>
                            {% lang user_filter_to = "Đến" %}:
                            <div class="input-group">
                                <input name="current_coin_to" style="width: 70px;" type="text" class="filter-input vsnumber form-control" />
                                <span class="input-group-addon">xu</span>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-md-4 form-group">
                        <label for="search-coin-earned-from">{% lang user_filter_coin_earning = "Số Sapa xu tích luỹ" %}</label>
                        <div class="form-inline">
                            {% lang user_filter_from = "Từ" %}:
                            <div class="input-group">
                                <input id="search-coin-earned-from" name="coin_earned_from" style="width: 70px;" type="text" class="filter-input vsnumber form-control" />
                                <span class="input-group-addon">xu</span>
                            </div>
                            {% lang user_filter_to = "Đến" %}:
                            <div class="input-group">
                                <input name="coin_earned_to" style="width: 70px;" type="text" class="filter-input vsnumber form-control" />
                                <span class="input-group-addon">xu</span>
                            </div>
                        </div>
                    </div> -->
                    <div class="col-md-4 form-group">
                        <label for="search-order-time-from">{% lang user_filter_order_total_time = "Số lần mua hàng" %}</label>
                        <div class="form-inline">
                            {% lang user_filter_from = "Từ" %}:
                            <div class="input-group">
                                <input id="search-order-time-from" name="order_time_from" style="width: 70px;" type="number" class="filter-input vsnumber form-control" />
                                <span class="input-group-addon">lần</span>
                            </div>
                            {% lang user_filter_to = "Đến" %}:
                            <div class="input-group">
                                <input name="order_time_to" style="width: 70px;" type="number" class="filter-input vsnumber form-control" />
                                <span class="input-group-addon">lần</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 form-group">
                        <label>{% lang user_filter_order_total_amount = "Giá trị thanh toán" %}</label>
                        <div class="form-inline">
                            {% lang user_filter_from = "Từ" %}:
                            <div class="input-group">
                                <input name="paid_from" style="width: 100px;" type="text" class="filter-input vsnumber form-control" />
                                <span class="input-group-addon">đ</span>
                            </div>
                            {% lang user_filter_to = "Đến" %}:
                            <div class="input-group">
                                <input name="paid_to" style="width: 100px;" type="text" class="filter-input vsnumber form-control" />
                                <span class="input-group-addon">đ</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7 form-group">
                        <label>{% lang user_filter_order_time = "Giao dịch trong thời gian" %}</label>
                        <div class="form-inline row">
                            <select name="within_month" class="select2 col-md-3" style="width: 90px;">
                                <option value="0">{% lang noedit user_filter_any = "Bất kỳ" %}</option>
                                {% for i in 1..12 %}
                                <option value="{{ i }}">{{ i }} {% lang noedit user_filter_month = "tháng" %}</option>
                                {% endfor %}
                            </select>
<<<<<<< HEAD
                            Hoặc {% lang user_filter_from = "Từ" %}:
                            <div class="item-date-des" id="frmDatepicker">
                    <div class="col-md-5 item-date-pix">
                        <input type="text" placeholder="{% lang order_form='Từ ngày:'%}" class="form-control" data-provide="datepicker" id="date-out" name="order_from" value="{{ REQUEST.get('order_from') }}"/>
                    </div>
                    <div class="col-md-5 col-md-offset-2 item-date-pix">
                        <input type="text" placeholder="{% lang order_to='Đến ngày:'%}" class="form-control" data-provide="datepicker" id="date-in" name="order_to" value="{{ REQUEST.get('order_to') }}"/>
                    </div>
                    </div>
                </div>
=======
                            <div class="picker-container">
                                Hoặc {% lang user_filter_from = "Từ" %}:
                                <div class="input-group col-md-3">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input style="width: 120px;" name="date_from" type="text" class="form-control datepicker" value="{{ REQUEST.get('from') }}"/>
                                </div>
                                {% lang user_filter_to = "Đến" %}:
                                <div class="input-group col-md-3">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input style="width: 120px;" name="date_to" type="text" class="form-control datepicker" value="{{ REQUEST.get('from') }}"/>
                                </div>
                            </div>
                        </div>
>>>>>>> f772c8a8e5f0dc8e026bdbfac331e85e452a6613
                    </div>
                    <div class="col-md-12">
                        <div class="pull-right">
                            <button id="btn-apply-filter" type="submit" class="btn btn-info">{% lang user_filter_btn_apply = "Áp dụng" %}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
