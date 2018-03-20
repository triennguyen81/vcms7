{% extends "layout.tpl" %}

{% block header %}
    {% lang section_index_header = 'Quản lý khóa học' %}
    {% lang lecture_index_header = 'Quản lý Bài' %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <form id="frm-lecture" name="frm" role="form" action="{{ MODULE_URL }}savelecture/{{ lecture.getId }}" method="post">
    <div class="box">
        <div class="box-header with-border">
            {% if not lecture.getId %}
                <i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}
                <i class="fa fa-edit text-light-blue"></i>
            {% endif %}
            <h3 class="box-title">
                {% if not lecture.getId %}
                    {% lang lecture_create_title = 'Tạo Bài Học Mới' %}
                {% else %}
                    {% lang lecture_edit_title = 'Chỉnh sửa Bài học mới : ' %} <b>{{ lecture.getId }}</b>
                {% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div>
        <div class="box-body">        
            <div class="row">
              <div class="col-md-12">
                    <div class="col-md-6 form-group">
                        <label for="lecture_title">{% lang lecture_title = 'Tên Bài Học' %}
                        <small class="label bg-red">{% lang lecture_required = 'Bắt buộc' %}</small></label>
                        <input type="text"  class="form-control inputSlug" id="lecture_title" name="title" value="{{lecture.getTitle }}">
                    </div>
                    <div class="col-md-6 form-group">
                       <label for="lecture_introduce">{% lang lecture_introduce = 'Giới thiệu' %}
                        <small class="label bg-red">{% lang lecture_required = 'Bắt buộc' %}</small></label>
                        <textarea rows="3" class="form-control inputSlug" id="lecture_introduce" name="introduce" value="{{ lecture.getIntroduce }}">{{ lecture.getIntroduce }}</textarea>
                    </div>
              </div>        
                <div class="col-md-12">
                      <div class="col-md-4">
                              <label>{% lang global_status = "Trạng thái" %}</label>
                              <div class="radio">
                                  <label class="no-padding">
                                      <input type="radio" name="status" value="1"{{ lecture.getStatus or data is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                                  </label>
                              </div>
                              <div class="radio">
                                  <label class="no-padding">
                                      <input type="radio" name="status" value="0"{{ data is defined and lecture.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                                  </label>
                              </div>
                         </div>     
                      <div class="col-md-4 form-group">
                              <label for="lecture_order">{% lang lecture_lecture_id = 'ID Chương' %}<small class="label bg-red">{% lang lecture_required = 'Bắt buộc' %}</small></label>
                              <div class="input-group">
                                  <input type="text" class="form-control inputSlug" id="lecture_section_id" name="section_id" value="{{ lecture.getSectionId }}" style="text-align: right;" />     
                              </div>
                      </div>
                      <div class="col-md-4 form-group" style="text-align: center;">
                              <label>{% lang lecture_type = 'Loại Bài học' %}</label>
                              <div class="checkbox">
                              {% for types,value in constant('VSCourseLectureType::TYPES') %}
                                  <label{{ loop.first ? ' class="no-padding"' }}>
                                      <input type="radio" name="type" class="minimal" value="{{ TYPES }}"{{ (lecture.getId and lecture.getType == types) or (not lecture.getId and types == constant('VSCourseLectureType::ARTICLE')) ? ' checked' }}> {{ LANG.t('lecture_type_' ~ types, value) }}
                                  </label>
                              {% endfor %}
                              </div>
                        </div>
                 
              </div>      
        </div>
                  <div class="col-md-12 form-group">
                     <div class="col-md-12 form-group">
                         <label for="lecture_description">{% lang lecture_description = 'Mô tả Bài Học' %}
                          <small class="label bg-red">{% lang lecture_required = 'Bắt buộc' %}</small></label>
                          <textarea rows="3" class="form-control inputSlug vcms-rte" id="lecture_description" name="description" value="{{lecture.getDescription }}">{{ lecture.getDescription }}</textarea>
                     </div>
                  </div>

            </div>
        </div><!-- /.box-body -->
    </form>
        <div class="box-footer"></div><!-- /.box-footer-->
    </div><!-- /.box -->
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/stick_button_save.js.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric.min.js"></script>

<script type="text/javascript">

</script>
{% endblock %}
