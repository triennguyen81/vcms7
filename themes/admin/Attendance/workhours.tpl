{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-timepicker/css/bootstrap-timepicker.min.css">
<style type="text/css">
.bootstrap-timepicker .dropdown-menu {
	z-index: 10002 !important;
}
</style>
{% endblock %}
{% block header %}{% lang employee_work_hours = 'Giờ làm việc' %}{% endblock %}
{% block body %}
<form id="frm-workhours" action="{{ MODULE_URL }}workhours" method="post">
<div class="col-lg-12" style="max-width: 720px;">
    <div class="box box-info">
        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 40px">STT</th>
                        <th style="width: 180px">Tên</th>
                        <th style="width: 120px">Ngày</th>
                        <th style="width: 120px">Bắt đầu</th>
                        <th style="width: 120px">Kết thúc</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
                <tbody>
					{% set rowCount = 1 %}
					{% for workhour in workhours %}
					<tr>
						<td class="workhour-no">{{ loop.index }}</td>
                        <td>
							<input name="title[]" type="text" class="track-change workhour-title form-control" value="{{ workhour.getTitle }}" />
						</td>
                        <td><select name="weekday[]" class="track-change vs-select form-control">
                            <option value="">Chọn ngày</option>
                            <option value="1"{{ workhour.getWeekday == 1?' selected'}}>Monday</option>
                            <option value="2"{{ workhour.getWeekday == 2?' selected'}}>Tuesday</option>
                            <option value="3"{{ workhour.getWeekday == 3?' selected'}}>Wednesday</option>
                            <option value="4"{{ workhour.getWeekday == 4?' selected'}}>Thursday</option>
                            <option value="5"{{ workhour.getWeekday == 5?' selected'}}>Friday</option>
                            <option value="6"{{ workhour.getWeekday == 6?' selected'}}>Saturday</option>
                            <option value="7"{{ workhour.getWeekday == 7?' selected'}}>Sunday</option>
                        </select></td>
                        <td><div class="input-group bootstrap-timepicker">
                            <div class="input-group-addon">
                                <i class="fa fa-clock-o"></i>
                            </div><input name="start_time[]" value="{{ workhour.getStartTime|date('H:i') }}" type="text" class="track-change workhour-time form-control" />
                        </div></td>
						<td><div class="input-group bootstrap-timepicker">
							<div class="input-group-addon">
								<i class="fa fa-clock-o"></i>
							</div><input name="end_time[]" value="{{ workhour.getEndTime|date('H:i') }}" type="text" class="track-change workhour-time form-control" />
						</div></td>
                        <td><button class="workhour-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
					</tr>
					{% if loop.last %}{% set rowCount = loop.index %}{% endif %}
					{% endfor %}
                    <tr>
                        <td class="workhour-no">{{ rowCount+1 }}</td>
                        <td><input name="title[]" type="text" class="workhour-title form-control" /></td>
                        <td><select name="weekday[]" class="vs-select form-control">
                            <option value="">Chọn ngày</option>
                            <option value="1">Monday</option>
                            <option value="2">Tuesday</option>
                            <option value="3">Wednesday</option>
                            <option value="4">Thursday</option>
                            <option value="5">Friday</option>
                            <option value="6">Saturday</option>
                            <option value="7">Sunday</option>
                        </select></td>
                        <td><div class="input-group bootstrap-timepicker">
                            <div class="input-group-addon">
                                <i class="fa fa-clock-o"></i>
                            </div><input name="start_time[]" value="" type="text" class="workhour-time form-control" />
                        </div></td>
						<td><div class="input-group bootstrap-timepicker">
							<div class="input-group-addon">
								<i class="fa fa-clock-o"></i>
							</div><input name="end_time[]" value="" type="text" class="workhour-time form-control" />
						</div></td>
                        <td><button class="workhour-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div><!-- .box-body -->
		<div class="box-footer">
			<div class="pull-right">
				<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Lưu</button>
			</div>
		</div>
    </div><!-- .box -->
</div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'Attendance/workhours.js.tpl' %}
{% endblock custom_js %}
