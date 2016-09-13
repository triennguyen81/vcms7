{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('event_index_header',"Quản Lý Sự Kiện") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang events_list = 'Danh sách sự kiện' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info">
                    {% lang events_btn_create = "Thêm mới" %}
                </a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div id="datepicker" class="pull-right col-md-10">
                {% if SETTING.s(REQUEST.vs(0) ~ '_search_box', 1) %}
                    <div class="col-md-4">
                        <input id="search_title" name="search_title" type="text" class="form-control" 
                        placeholder="{% lang noedit events_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ REQUEST.get('title') }}" />
                    </div>
                    <div class="col-md-3">
                        <select id="search_author" class="select2 form-control">
                            <option value="">{% lang events_search_all_authors = "Tất cả người gửi" %}</option>
                            {% for author in users %}
                                <option value="{{ author.getId }}"{{ REQUEST.get('author') == author.getId ? ' selected="selected"' }}>
                                    {{ author.getFirstName }}, {{ author.getLastName }}
                                </option>
                            {% endfor %}
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input id="search_from" readonly name="search_from" type="text" class="form-control datepicker" value="{{ REQUEST.get('from') }}"/>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input id="search_to" readonly name="search_to" type="text" class="form-control datepicker" value="{{ REQUEST.get('to') }}"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-primary btn-search">
                        {% lang events_search = 'Lọc' %}
                        </button>
                    </div>
                {% endif %}
            </div>
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate" method="post">
            <div class="col-md-2">
                <div id="sticker">
                    {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                    <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_button_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                    {% endif %}
                    <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">
                            <div id="sticker" class="input-group">
                                <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                            </div>
                        </th>

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <th style="width: 80px">ID</th>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <th style="width: 120px">{% lang events_picture = 'Hình' %}</th>
                        {% endif %}

                        <th class="sorting">
                            <a title="{% lang events_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                            {% lang events_title = 'Tiêu đề' %}</a>
                        </th>

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_author', 1) %}
                            <th>
                                <a title="{% lang events_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=author_id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang events_author = 'Người gửi' %}
                                </a>
                            </th>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_category', 1) %}
                            <th>{% lang events_category = "Danh mục " %}</th>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_type_event', 1) %}
                            <th>
                                <a title="{% lang events_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=published_at{{ REQUEST.get('type') == '' ? '&type=desc' }}">
                                    {% lang events_type = 'Loại sự kiện' %}
                                </a>
                            </th>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_start_datetime', 1) %}
                            <th>
                                <a>
                                    {% lang events_start_datetime = 'Ngày bắt đầu' %}
                                </a>
                            </th>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_end_datetime', 1) %}
                            <th>
                                <a>
                                    {% lang events_end_datetime = 'Ngày kết thúc' %}
                                </a>
                            </th>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_publish_datetime', 1) %}
                            <th>
                                <a title="{% lang events_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=published_at{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang events_create_at = 'Ngày tạo' %}
                                </a>
                            </th>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                        <th style="width: 100px">
                            <a title="{% lang events_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=order{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                {% lang global_order = 'Thứ tự' %}
                            </a>
                        </th>
                        {% endif %}
                        <th style="width: 80px">{% lang events_status = 'Trạng thái' %}</th>
                        <th style="width: 40px">{% lang events_edit = 'Sửa' %}</th>
                        <th style="width: 40px">{% lang events_delete = 'Xoá' %}</th>
                    </tr>
                </thead>
                {% for key, row in list %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}">
                        </td>

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <td>{{ row.getId }}</td>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                            <td>
                                {% if listFiles[key].getImageUrl %}
                                    <a href="{{ listFiles[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                        <img src="{{ listFiles[key].getImageThumbUrl(100, 90) }}" alt="{{ listFiles[key].getName }}" />
                                    </a>
                                {% endif %}
                            </td>
                        {% endif %}

                        <td>
                            <a title="{% lang events_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}" 
                            id="articles_title" class="editableText" data-type="text" data-pk="{{ row.getId }}" 
                            data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                            {{ row.getTitle }}</a>
                        </td>

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_author', 1) %}
                            <td>
                                <a title="{% lang events_view_author = "Xem bài viết gửi bởi" %} {% if row.getAuthorId == 0 %}Root{% else %}{{ authors[row.getAuthorId].getFirstName }}{% endif %}" href="{{MODULE_URL}}&author={{ row.getAuthorId }}">
                                    {{ row.getAuthorId ? authors[row.getAuthorId].getFirstName }}
                                </a>
                            </td>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_category', 1) %}
                            <td>
                                {% for category in row.getParents %}
                                    <a title="{% lang events_view_category = "Xem bài viết thuộc danh mục" %} {{ category.getTitle }}" href="{{ MODULE_URL }}&category={{ category.getId }}">
                                        <span class="label label-default">
                                            {{ category.getTitle }}
                                        </span>
                                    </a><br>
                                {% endfor %}
                            </td>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_type_event', 1) %}
                            <td>
                                    {{ type[row.getType] }}
                            </td>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_start_datetime', 1) %}
                            <td>
                                {{ row.startDay }}
                            </td>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_end_datetime', 1) %}
                            <td>
                               {{row.endDay}}
                            </td>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_publish_datetime', 1) %}
                            <td>{{ row.createdAt | slice(0, 10) }}</td>
                        {% endif %}

                        {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                        <td>
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                        </td>
                        {% endif %}
                        <td id="td-{{ row.getId }}">
                            {% if row.getStatus %}
                            <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}
                            <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                            {% endif %}
                        </td>
                        <td><a title="{% lang events_btn_edit_hint = "Sửa nội dung bài này" %}" href="{{ MODULE_URL }}edit/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a title="{% lang events_btn_delete_hint = "Xoá bài này" %}" data-objact="delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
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
{% include 'partials/daterange.picker.tpl' %}
{% include 'Tag/taginput_js.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        initCheckAll('#form_multi_update_articles', '#chkAllArticles', '.chkArticle');

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});

        /*$('.btn-multi').click(function(e) {
            e.preventDefault();

            var frm = $('#form_multi_update_articles');
            var url = '{{ MODULE_URL }}MultiUpdate';
            frm.attr('action',url);
            frm.submit();
        });*/

        $('.btn-search').click(function(){
            var sTitle = $('#search_title').val();
            var sAuthor = $('#search_author').val();
            var sFrom = $('#search_from').val();
            var sTo = $('#search_to').val();

            var url = '{{ MODULE_URL }}search&title='+sTitle+'&author='+sAuthor+'&from='+sFrom+'&to='+sTo;
            $(location).attr('href',url);
        });
    });
});

</script>
{% endblock custom_js %}