<div class="box box-info">
    <div class="box-header">
        <i class="fa fa-plus-circle text-light-blue"></i>
        <h3 class="box-title">{% lang attendance_additional = 'Điểm danh bổ sung' %}</h3>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
        <form id="frm-attend" action="{{ MODULE_URL }}addattend" method="post">
            <input class="client-lan-ip" type="hidden" name="client_lan_ip" value="" />
            <div class="col-md-4 form-group">
                <label>Người điểm danh</label>
                <select name="user_id" style="width: 100%;" class="attendance-select-user">
                    <option value="{{ ADMIN.getId }}" selected>{{ ADMIN.getFullname }}</option>
                </select>
            </div>
            <div class="col-md-4 form-group">
                <label>Thời gian</label>
                <div class="input-group">
                    <div class="input-group-addon">
                         <i class="fa fa-calendar"></i>
                    </div>
                   <input name="time" id="attendance-checkout-time" class="attendance-datetime form-control" type="text" placeholder="{% lang noedit attendance_datetime_current = 'Hiện tại' %}" />
                </div>
            </div>
            <div class="col-md-4 form-group">
                <label>Loại</label>
                <div class="row">
                    <div class="col-md-4 col-xs-6">
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="type" value="{{ constant('VSAttendance::CHECK_IN') }}" class="minimal" checked /> Check in
                            </label>
                        </div>
                    </div>
                    <div class="col-md-4 col-xs-6">
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="type" value="{{ constant('VSAttendance::CHECK_OUT') }}" class="minimal" /> Check out
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8 form-group">
                <label>Lý do <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <textarea name="note" id="attendance-additional-reason" class="form-control"></textarea>
            </div>
            <div class="col-md-12 form-group">
                <button class="btn btn-primary"><i class="fa fa-save"></i> Lưu</button>
            </div>
        </form>
    </div><!-- .box-body -->
    <div class="box-footer">
        <p><b>* <u>Ghi chú:</u></b></p>
        <p>- <b>Người điểm danh</b>: Tìm và chọn người điểm danh trong trường hợp <u>điểm danh giùm</u>.</p>
        <p>- <b>Thời gian</b>: Chỉ chọn <b><i>Check out</i></b> hoặc <b><i>Check out</i></b> nếu bạn chỉ muốn <u>bổ sung 1 trong 2</u>.</p>
    </div>
</div><!-- .box -->
