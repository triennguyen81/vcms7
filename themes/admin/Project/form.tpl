<div id="frm-project" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-plus-circle text-light-blue"></i> {{ LANG.t('project_create_title',"Tạo Dự Án Mới") }}</h4>
      </div>
      <div class="modal-body">
          <!-- Default box -->
          <div class="box">
              <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
                  <div class="box-body">
                      <div class="form-group">
                          <label for="projects_name">{{ LANG.t('project_name','Tên dự án') }} <small class="label bg-red">{{ LANG.t('project_required', 'Bắt buộc') }}</small></label>
                          <input type="text" class="form-control" id="projects_name" name="projects_name" placeholder="{{ LANG.t('project_name_placeholder',"Nhập vào tên dự án") }}" value="{{ data.getName }}">
                      </div>
                      <div class="form-group">
                          <label for="projects_code">{{ LANG.t('project_code','Mã dự án') }} <small class="label bg-red">{{ LANG.t('project_required', 'Bắt buộc') }}</small></label>
                          <input value="{{ data.getCode }}" type="text" class="form-control" id="projects_code" name="projects_code" placeholder="{{ LANG.t('project_code_placeholder',"Nhập vào mã dự án") }}">
                      </div>
                      <div class="form-group">
                          <div class="row" id="datepicker">
                              <div class="col-md-6">
                                  <label>{{ LANG.t('project_startdate',"Ngày bắt đầu") }}</label>
                                  <div class="input-group">
                                      <div class="input-group-addon">
                                          <i class="fa fa-calendar"></i>
                                      </div>
                                      <input type="text" name="projects_start_date" class="datepicker form-control" data-date-format='{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}' placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" />
                                  </div>
                              </div>
                              <div class="col-md-6">
                                  <label>{{ LANG.t('project_enddate',"Ngày kết thúc") }}</label>
                                  <div class="input-group">
                                      <div class="input-group-addon">
                                          <i class="fa fa-calendar"></i>
                                      </div>
                                      <input type="text" name="projects_end_date" class="datepicker form-control" data-date-format='{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}' placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" />
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="form-group">
                          <label for="projects_parent_id">{{ LANG.t('project_parent','Dự án cha') }}<small class="label bg-red"></small></label>
                          <select class="form-control select2" name="projects_parent_id">
                          </select>
                      </div>
                      <div class="form-group">
                          <label for="projects_categories">{{ LANG.t('project_categories','Lĩnh vực') }} <small class="label bg-red"></small></label>
                          {% set catprefix = 'projects_' %}
                          {% include 'Category/checklist.tpl' %}
                      </div>
                      <div class="form-group">
                          <label>{{ LANG.t('project_status',"Trạng thái") }}</label>
                          <div class="row">
                              {% for key, label in status %}
                              <div class="col-md-6">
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
                          <label>{{ LANG.t('project_circumstance',"Tình trạng") }}</label>
                          <div class="row">
                              {% for key, label in circumstance %}
                              <div class="col-md-6">
                                  <div class="radio">
                                      <label>
                                          <input type="radio" name="projects_circumstance" value="{{ key }}"{{ data.getStatus == key ? 'checked="checked"' }} /> {{ label }}
                                      </label>
                                  </div>
                              </div>
                              {% endfor %}
                          </div>
                      </div>
                  </div>
                  <!-- /.box-body -->
                  <div class="box-footer">
                      <button type="submit" class="btn btn-primary">{{ LANG.t('project_save','Lưu') }}</button>
                      <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('project_cancel',"Bỏ qua") }}</button>
                  </div>
                  <!-- /.box-footer-->
              </form>
          </div>
          <!-- /.box -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{{ LANG.t('global_helper_close',"Đóng") }}</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
