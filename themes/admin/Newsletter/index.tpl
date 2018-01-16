{% extends 'layout.tpl' %}

{% block header %}
    {% lang newsletter_header_title = 'Quản lý bản tin' %}
{% endblock header %}

{% block body %}
<div class="col-md-6">
    {% include 'Newsletter/form.tpl' %}
</div>

<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang newsletter_list = 'Danh sách tin' %}</h3>
            <div class="pull-right">
                {% hasperm 'newsletter/create' %}
                    <hasperm>
                        <a href="{{ MODULE_URL }}create{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info">
                            <i class="fa fa-plus"></i> {% lang newsletter_btn_create = "Thêm mới" %}
                        </a>
                    </hasperm>
                {% endperm %}
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post">
            <div class="col-md-2">
                <div id="sticker" class="btn-group">
                    <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                    {% hasperm 'newsletter/delete' %}
                        <hasperm>
                            <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                        </hasperm>
                    {% endperm %}
                </div>
            </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th>
                            <div id="sticker" class="input-group">
                                <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                            </div>
                        </th>
                        <th>ID</th>
                        <th class="sorting">{% lang newsletter_title = 'Tiêu đề' %}</a></th>
                        {% if SETTING.s('newsletter_show_categories', 1) %}
                            <th>{% lang newsletter_category = "Danh mục " %}</th>
                        {% endif %}
                        <th style="width: 100px">
                            {% lang global_order = 'Thứ tự' %}
                        </th>
                        {% hasperm 'newsletter/changestatus' %}
                            <th style="width: 80px">
                                <hasperm>{% lang newsletter_status = 'Trạng thái' %}</hasperm>
                            </th>
                        {% endperm %}
                        {% hasperm 'newsletter/edit' %}
                            <th style="width: 40px">
                                <hasperm>{% lang newsletter_edit = 'Sửa' %}</hasperm>
                            </th>
                        {% endperm %}
                        {% hasperm 'newsletter/delete' %}
                            <th style="width: 40px">
                                <hasperm>{% lang newsletter_delete = 'Xoá' %}</hasperm>
                            </th>
                        {% endperm %}
                    </tr>
                </thead>
                <tbody>
                {% set languageBase = '' %}
                {% if not LANG.getContentLanguage.isDefault %}
                    {% set languageBase = LANG.getContentLanguage.getCode~'/' %}
                {% endif %}
                {% for key, item in list %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ item.getId }}">
                        </td>
                        <td>{{ item.getId }}</td>
                        <td>
                            <a title="{% lang noedit newsletter_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">{{ item.getTitle }}</a>
                            {% if item.getTime != '0000-00-00' %}
                                <br>{{ item.getTime|date('d/m/Y') }}
                            {% endif %}
                        </td>
                        {% if SETTING.s('newsletter_show_categories', 1) %}
                            <td>
                                {% for category in item.getParents %}
                                    <span class="label label-default">{{ category.getTitle }}</span><br>
                                {% endfor %}
                            </td>
                        {% endif %}
                        <td>
                            <input tabindex="{{ loop.index}}" name="chkOrder[]" type="text" class="form-control" value="{{ item.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ item.getId }}" />
                        </td>
                        {% hasperm 'newsletter/changestatus' %}
                            <td id="td-{{ item.getId }}">
                                <hasperm>
                                    <a class="vs-status" data-id="{{ item.getId }}" data-status={{ item.getStatus?'true':'false' }} href="#" title="{% if item.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ item.getStatus?'on':'off' }}"></i></a>
                                </hasperm>
                            </td>
                        {% endperm %}
                        {% hasperm REQUEST.vs(0)~'/edit' %}
                            <td>
                                <hasperm>
                                    <a title="{% lang noedit newsletter_btn_edit_hint = "Sửa nội dung tin này" %}" href="{{ MODULE_URL }}edit/{{ item.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                                </hasperm>
                            </td>
                        {% endperm %}
                        {% hasperm REQUEST.vs(0)~'/delete' %}
                            <td>
                                <hasperm>
                                <a title="{% lang noedit newsletter_btn_delete_hint = "Xoá tin này" %}" data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                                </hasperm>
                            </td>
                        {% endperm %}
                    </tr>
                {% endfor %}
                </tbody>
            </table>
            </form>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </div>
{% endblock %}

{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% set categoryPrefix = 'newsletter_' %}
{% set data = item %}
{% include 'Category/checklist.js.tpl' %}
{% include 'partials/date.picker.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $vsAdmin.initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');

    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% endblock custom_js %}
