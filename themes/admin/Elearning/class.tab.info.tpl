<div id="class-info" class="tab-pane active">
    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label>{% lang elarning_class_title = 'Tiêu đề' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input name="title" class="form-control" value='{{ class.getTitle }}'/>
            </div>
            <div class="form-group">
                <label>{% lang elarning_class_sku = 'Mã lớp' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input name="sku" class="form-control" value='{{class.getSku}}'/>
            </div>
            <div class="form-group">
                <label>{% lang elarning_class_intro = 'Mô tả' %}</label>
                <textarea name="intro" class="form-control">{{class.getIntro}}</textarea>
            </div>
            <div class="form-group">
                <label>Học phí</label>
                <div class="input-group">
                    <input type="text" class="form-control vsprice vsnumber" id="product-price" name="price" placeholder="" value="{{ class.product.getPrice }}" style="text-align: right;" />
                    <span class="input-group-addon">{% lang product_currency_default = 'đ' %}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="row form-group">
                <div class="col-md-12">
                    <label>{% lang elarning_class_register_time = 'Thời hạn đăng ký' %}</label>
                </div>
                <div class="col-md-7">
                    <div class="input-group">
                        <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                        <input name="register_date" class="date-picker form-control" value="{{class.getRegisterTime | date('d/m/Y')}}"/>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group bootstrap-timepicker">
                        <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                        <input name="register_time" class="timepicker form-control" value="{{class.getRegisterTime | date('H:m')}}"/>
                    </div>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12">
                    <label>{% lang elarning_class_start_time = 'Thời gian bắt đầu' %}</label>
                </div>
                <div class="col-md-7">
                    <div class="input-group">
                        <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                        <input name="start_date" class="date-picker form-control" value="{{class.getStartTime | date('d/m/Y')}}"/>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group bootstrap-timepicker">
                        <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                        <input name="start_time" class="timepicker form-control" value="{{class.getStartTime | date('H:m')}}"/>
                    </div>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12">
                    <label>{% lang elarning_class_end_time = 'Thời gian kết thúc' %}</label>
                </div>
                <div class="col-md-7">
                    <div class="input-group">
                        <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
                        <input name="end_date" class="date-picker form-control" value="{{class.getEndTime | date('d/m/Y')}}"/>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group bootstrap-timepicker">
                        <div class="input-group-addon"><i class="fa fa-clock-o"></i></div>
                        <input name="end_time" class="timepicker form-control" value="{{class.getEndTime | date('H:m')}}"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>{% lang elarning_class_duration = 'Thời lượng' %}</label>
                <div class="row">
                    <div class="col-md-4">
                        <input name="duration" type="number" class="form-control" value="{{class.getDuration}}"/>
                    </div>
                    <div class="col-md-8">
                        <select name="duration_type1" class="select2" style="width: 80px;">
                            <option {% if class.getDurationType1==1 %} selected {% endif %} value="1">Giờ</option>
                            <option {% if class.getDurationType1==2 %} selected {% endif %} value="2">Tiết</option>
                            <option {% if class.getDurationType1==3 %} selected {% endif %} value="3">Buổi</option>
                        </select> /
                        <select name="duration_type2" class="select2" style="width: 80px;">
                            <option {% if class.getDurationType1==1 %} selected {% endif %} value="1">Ngày</option>
                            <option {% if class.getDurationType1==2 %} selected {% endif %} value="2">Tuần</option>
                            <option {% if class.getDurationType1==3 %} selected {% endif %} value="3">Tháng</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>{% lang elarning_class_total_duration = 'Tổng thời lượng' %}</label>
                <div class="row">
                    <div class="col-md-4">
                        <input name="total_duration" type="number" class="form-control" value="{{class.getTotalDuration}}"/>
                    </div>
                    <div class="col-md-8">
                        <select name="total_duration_type" class="select2" style="width: 80px;">
                            <option {% if class.getTotalDurationType==1 %} selected {% endif %} value="1">Ngày</option>
                            <option {% if class.getTotalDurationType==2 %} selected {% endif %} value="2">Tuần</option>
                            <option {% if class.getTotalDurationType==3 %} selected {% endif %} value="3">Tháng</option>
                            <option {% if class.getTotalDurationType==4 %} selected {% endif %} value="4">Năm</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
