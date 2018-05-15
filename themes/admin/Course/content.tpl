{% extends 'layout.tpl' %}

{% block header %}
    {% lang course_content_index_header = 'Quản lý nội dung khóa học' %}
{% endblock %}

{% block custom_css %}
<style type="text/css">
.section-items,.section-items li {
    list-style: none
}

.section-item-placeholder {
    border: 1px dashed #ccc;
    margin-bottom: 20px;
}

.section-item-hint {
    background-color:#ccc;
    border:1px dashed #f00;
    margin-bottom: 20px;
}
</style>
{% endblock custom_css %}

{% block body %}
<div class="col-md-12">
    <div class="box box-primary">
        <div class="box-header">
            <h2 class="box-title"><i class="fa fa-book"></i> {{ course.getTitle }}</h2>
            <div class="pull-right">
                <a href="{{ MANAGE_URL }}addSection" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang course_btn_add_section = "Thêm Chương mới" %}</a>
            </div>
        </div>
    </div>
</div>

<ul id="section-items" class="col-md-12 section-items">
{% for section in sections %}
    <li class="section-item">
        <div class="box">
            <div class="box-header">
                <i class="fa fa-bars text-light-blue"></i> <a href="#" data-name="title" class="editable-text clickable" data-type="text" data-pk="{{ section.getId }}" data-value="{{ section.getTitle }}" data-url="{{ MODULE_URL }}updateField/section">{{ section.getTitle }}</a>

                <div class="pull-right">
                    <div class="btn-group">
                        <a href="{{ MANAGE_URL }}editSection/{{ section.getId }}" class="btn btn-default clickable"><i class="fa fa-edit text-blue">&nbsp;</i></a>
                        <a data-url="{{ MODULE_URL }}delete/section/{{ section.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#" class="btn btn-default clickable"><i class="text-red fa fa-close">&nbsp;</i></a>
                    </div>
                    <button class="btn btn-primary dropdown-toggle clickable" type="button" data-toggle="dropdown">{% lang lecture_btn_add = "Thêm Bài Học" %}
                    <span class="caret"></span></button>
                    <ul class="dropdown-menu">
                    {% for type,value in constant('VSCourseLectureType::TYPES') %}
                        <li><a class="clickable" href="{{ MANAGE_URL }}addLecture/{{ section.getId }}/{{ type }}">{{ LANG.t('lecture_type_' ~ type, value) }}</a></li>
                    {% endfor %}
                    </ul>
                </div>
            </div><!-- .box-header -->
            <div class="box-body table-responsive no-padding">
                <table id="treetable" class="table table-responsive table-hover table-striped">
                    <tr>
                        <th style="width:20px"><input id="chkAllCourses" name="chkAll" class="minimal" type="checkbox"></th>
                        <th style="width:150px;">{% lang lecture_order = "Số thứ tự" %}</th>
                        <th style="width:100px;">{% lang lecture_title = "Tên bài hoc" %}</th>
                        <th style="width:150px;">{% lang lecture_introduce = "GIỚI THIỆU" %}</th>
                        <th style="width:200px;">{% lang lecture_description = "MÔ TẢ" %}</th>
                        <th style="width:80px;">{% lang lecture_type = "Loại" %}</th>
                        <th style="width:80px">{% lang global_status = 'Trạng thái' %}</th>
                        <th style="width:40px">{% lang global_edit = 'Sửa' %}</th>
                        <th style="width:40px">{% lang global_delete = 'Xoá' %}</th>
                    </tr>
                {% for lecture in section.getLectures %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkcourse" type="checkbox" value="{{ lecture.getId }}">
                        </td>
                        <td>{{ lecture.getId }}</td>
                        <td>
                            <a href="#" data-name="introduce" class="editable-text" data-type="text" data-pk="{{ lecture.getId }}" data-value="{{lecture.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{  lecture.getTitle }}</a>
                        </td>
                         <td>
                            <a href="#" data-name="introduce" class="editable-text" data-type="text" data-pk="{{ lecture.getId }}" data-value="{{lecture.getIntroduce }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ lecture.getIntroduce }}</a>
                         </td>
                         <td>
                            <a href="#" data-name="description" class="editable-text" data-type="text" data-pk="{{ lecture.getId }}" data-value="{{lecture.getDescription }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ lecture.getDescription }}</a>
                         </td>
                         <td>
                            <select class="form-control lecture_type" style="color:darkred;" data-id="{{ lecture.getId }}">
                              {% for types,value in constant('VSCourseLectureType::TYPES') %}
                                  <option  value="{{ types }}"{{ lecture.getType == types ? ' selected' }}>{{ LANG.t('lecture_type_' ~ types, value) }}
                                  </option>
                              {% endfor %}
                            </select>
                        </td>
                        <td id="td-{{lecture.getId }}">
                            <a class="vs-status" data-id="{{ lecture.getId }}" data-status={{ lecture.getStatus?'true':'false' }} href="#" title="{% if lecture.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ lecture.getStatus?'on':'off' }}"></i></a>
                        </td>
                        <td>
                            <a href="{{ MANAGE_URL }}editLecture/{{ lecture.getId }}/{{ lecture.getType }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                        </td>
                        <td>
                            <a data-url="{{ MODULE_URL }}deletelecture/{{ lecture.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
                </table>
            </div><!-- .box-body -->
            <div class="box-footer">
                <div class="btn-group">
                    <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i> {% lang global_btn_order = 'Sắp xếp' %}</button>
                    <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
                </div>
            </div>
        </div><!-- .box -->
    </li>
{% endfor %}
</ul>
{% endblock %}

{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/stick_button_save.js.tpl' %}
<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
<script type="text/javascript">
var $options = {
    placeholderClass: 'section-item-placeholder',
    hintClass: 'section-item-hint',
    ignoreClass: 'clickable'
}

$(document).ready(function() {
    $vsAdmin.initCheckAll('#form_multi_update_courses', '#chkAllcourses', '.chkcourse');

    $('#section-items').sortableLists($options);
});
</script>
{% endblock custom_js %}
