<form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
    <div id="frm-project" class="modal fade" role="dialog">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><i class="fa fa-plus-circle text-light-blue"></i> {% lang project_create_title = "Tạo Dự Án Mới" %}</h4>
          </div>
          <div class="modal-body">
              <!-- Default box -->
              <div class="box">
                  <div class="box-body">
                      <div class="form-group">
                          <label for="projects_name">{% lang project_name = "Tên dự án" %} <small class="label bg-red">{% lang project_required = "Bắt buộc" %}</small></label>
                          <input type="text" class="form-control" id="projects_name" name="projects_name" placeholder="{% lang noedit project_name_placeholder = "Nhập vào tên dự án" %}" value="{{ data.getName }}">
                      </div>
                      <div class="form-group">
                          <label for="projects_code">{% lang project_code = "Mã dự án" %} <small class="label bg-red">{% lang project_required = "Bắt buộc" %}</small></label>
                          <input value="{{ data.getCode }}" type="text" class="form-control" id="projects_code" name="projects_code" placeholder="{% lang noedit project_code_placeholder = "Nhập vào mã dự án" %}">
                      </div>
                      <div class="form-group">
                          <div class="row" id="datepicker">
                              <div class="col-md-6">
                                  <label>{% lang project_startdate = "Ngày bắt đầu" %}</label>
                                  <div class="input-group">
                                      <div class="input-group-addon">
                                          <i class="fa fa-calendar"></i>
                                      </div>
                                      <input readonly value="{{ data.getStartDate }}" type="text" name="projects_start_date" class="datepicker form-control" data-date-format='{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}' placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" />
                                  </div>
                              </div>
                              <div class="col-md-6">
                                  <label>{% lang project_enddate = "Ngày kết thúc" %}</label>
                                  <div class="input-group">
                                      <div class="input-group-addon">
                                          <i class="fa fa-calendar"></i>
                                      </div>
                                      <input readonly value="{{ data.getEndDate }}" type="text" name="projects_end_date" class="datepicker form-control" data-date-format='{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}' placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" />
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="form-group">
                          <label for="projects_parent_id">{% lang project_parent = "Dự án cha" %}<small class="label bg-red"></small></label>
                          <select class="form-control select2" id="projects_parent_id" name="projects_parent_id">
                              <option value="0">{% lang project_no_parent = "Không có" %}</option>
                              {% for row in list %}
                              <option{% if data.getParentId == row.getId %} selected{% endif %} value="{{ row.getId }}">{{ row.getName }}</option>
                              {% endfor %}
                          </select>
                          <p class="help-block">{% lang project_parent_help = "Một dự án có thể chia làm nhiều dự án nhỏ. Nếu dự án này là dự án con, chọn dự án cha." %}</p>
                      </div>
                      <div class="form-group">
                          <label for="projects_categories">{% lang project_categories = "Lĩnh vực" %} <small class="label bg-red"></small></label>
                          {% set fieldName = 'projects_labels' %}
                          {% include 'Label/checklist.tpl' %}
                      </div>
                      <div class="form-group">
                          <label>{% lang project_status = "Trạng thái" %}</label>
                          <div class="row">
                              {% for key, label in status %}
                              <div class="col-md-4">
                                  <div class="radio">
                                      <label>
                                          <input type="radio" name="projects_status" value="{{ key }}"{{ data.getStatus == key ? 'checked="checked"' }} /> {{ label }}
                                      </label>
                                  </div>
                              </div>
                              {% endfor %}
                          </div>
                      </div>
                      <div class="form-group">
                          <label>{% lang project_circumstance = "Tình trạng" %}</label>
                          <div class="row">
                              {% for key, label in circumstance %}
                              <div class="col-md-4">
                                  <div class="radio">
                                      <label>
                                          <input type="radio" name="projects_circumstance" value="{{ key }}"{{ data.getCircumstance == key ? 'checked="checked"' }} /> {{ label }}
                                      </label>
                                  </div>
                              </div>
                              {% endfor %}
                          </div>
                      </div>
                  </div>
              </div>
              <!-- /.box -->
          </div>
          <div class="modal-footer">
            <button type="submit" class="pull-left btn btn-primary">{% if edit %}{% lang project_btn_edit = "Chỉnh sửa" %}{% else %}{% lang project_btn_add = "Thêm" %}{% endif %}</button>
            <button type="button" class="btn btn-default" {% if edit %}onclick="location.href='{{ MODULE_URL }}'"{% else %}data-dismiss="modal"{% endif %}>{% lang project_form_close = "Bỏ qua" %}</button>
          </div>
        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
</form>
