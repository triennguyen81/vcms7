{% extends 'layout.tpl' %}

{% block header %}
    {% lang newsletter_content_header_title = 'Quản lý nội dung bản tin' %}
{% endblock header %}

{% block body %}
<div class="col-md-5">
    {% include 'Newsletter/contents.form.tpl' %}
</div>

<div class="col-md-7">
    <div class="box">
        <div class="box-header">
        <form method="post" action="{{ MODULE_URL }}addObjects/{{ newsletter.getId }}">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang newsletter_content_articles = 'Danh sách bài viết' %} - {{ newsletter.getTitle }}</h3>
            <div class="pull-right">
                <div class="btn-group">
                    <button id="add_articles" data-url="{{ BASE_URL }}article/selectList&containerId=article-list{% for key in newsletter.getObjects('article')|keys %}&ignore_article_ids[]={{ key }}{% endfor %}&template=Newsletter/list.articles" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-articles btn btn-info"><i class="fa fa-plus"></i></button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
                </div>
            </div>
            <div class="clearfix"></div>
            <div id="article-list">
                {% include 'Article/list.articles.tpl' %}
            </div>
        </form>
        </div><!-- /.box-header -->
        <form id="form_multi_update_objects" action="{{ MODULE_URL }}MultiUpdateObjects/{{ newsletter.getId }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post">
        <input type="hidden" name="object" value="article">
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 35px">
                            <div class="input-group">
                                <input name="chkAll" id="chkAllObjects" class="minimal" type="checkbox">
                            </div>
                        </th>
                        <th style="width: 120px">{% lang newsletter_content_picture = 'Hình' %}</th>
                        <th>{% lang newsletter_title = 'Tiêu đề' %}</a></th>
                        <th style="width: 100px">
                            {% lang global_order = 'Thứ tự' %}
                        </th>
                        <th style="width: 40px">
                            {% lang newsletter_delete = 'Xoá' %}
                        </th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in newsletter.getObjects('article') %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkObject" type="checkbox" value="{{ row.getId }}">
                        </td>
                        <td>
                            <a href="{{ FILE.getFeatured(row).getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ FILE.getFeatured(row).getFileName }}" title="{% lang noedit file_view_image = 'Xem hình đầy đủ' %}">
                                <img src="{{ FILE.getFeatured(row).getThumbURL(100, 90) }}" alt="{{ FILE.getFeatured(row).file.getName }}" />
                            </a>
                        </td>
                        <td>{{ row.getTitle }}</td>
                        <td>
                            <input tabindex="{{ loop.index}}" name="chkOrder[]" type="text" class="form-control" value="{{ objects[row.getId] }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                        </td>
                        <td>
                            <a title="{% lang noedit newsletter_btn_remove_object_hint = "Xoá đối tượng này" %}" data-url="{{ MODULE_URL }}removeObject/{{ newsletter.getId }}/article/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i></button>
                <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
            </div>
        </div>
        </form>
    </div><!-- .box -->
{% for cate in categories %}
    <div class="box">
    <form id="form_multi_update_content_cate_{{ cate.getId }}" action="{{ MODULE_URL }}MultiUpdateContents/{{ newsletter.getId }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ cate.getTitle }}</h3>
            <div class="pull-right">
                <div class="btn-group">
                    <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-sort-numeric-desc"></i></button>
                    <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body table-responsive no-padding">
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 35px">
                            <div class="input-group">
                                <input name="chkAll" id="chkAllContentCate{{ cate.getId }}" class="minimal" type="checkbox">
                            </div>
                        </th>
                        <th class="sorting">{% lang newsletter_title = 'Tiêu đề' %}</a></th>
                        <th style="width: 100px">
                            {% lang global_order = 'Thứ tự' %}
                        </th>
                        <th style="width: 80px">
                            {% lang newsletter_status = 'Trạng thái' %}
                        </th>
                        <th style="width: 40px">
                            {% lang newsletter_edit = 'Sửa' %}
                        </th>
                        <th style="width: 40px">
                            {% lang newsletter_delete = 'Xoá' %}
                        </th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in cate.children %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkContentCate{{ cate.getId }}" type="checkbox" value="{{ row.getId }}">
                        </td>
                        <td>
                            <a title="{% lang noedit newsletter_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateContentField" href="javascript:void(0);">{{ row.getTitle }}</a>
                            {% if row.getTime is not empty %}
                                <br>{{ row.getTime }}
                            {% endif %}
                        </td>
                        <td>
                            <input tabindex="{{ loop.index}}" name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                        </td>
                        <td id="td-{{ row.getId }}">
                            <a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                        </td>
                        <td>
                            <a title="{% lang noedit newsletter_btn_edit_hint = "Sửa nội dung tin này" %}" href="{{ MODULE_URL }}contentsEdit/{{ row.getId }}/{{ newsletter.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                        </td>
                        <td>
                            <a title="{% lang noedit newsletter_btn_delete_hint = "Xoá tin này" %}" data-url="{{ MODULE_URL }}contentsDelete/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
        </form>
    </div><!-- .box -->
{% endfor %}
</div>
{% endblock %}

{% block custom_js %}
{% include 'partials/ajax.modal.tpl'%}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% set categoryPrefix = 'newsletter_contents_' %}
{% set data = item %}
{% include 'Category/checklist.js.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $vsAdmin.initCheckAll('#form_multi_update_objects', '#chkAllObjects', '.chkObject');

    {% for cate in categories %}
        $vsAdmin.initCheckAll('#form_multi_update_content_cate_{{ cate.getId }}', '#chkAllContentCate{{ cate.getId }}', '.chkContentCate{{ cate.getId }}');
    {% endfor %}

    $("#sticker").sticky({topSpacing: 60, zIndex: 999});

    // Add articles process
    $('#add_articles').click(function(){
        var $itemIds = $('#article-list').find('input[name="ignore_article_ids[]"]');
        if($itemIds.length > 0) {
            $(this).data('params', '&' + $itemIds.serialize());
        }
    });
});

$('#article-list').on('click','.remove-article',function(){
    var $articleItem = $(this).parents('.article-item');

    $articleItem.remove();
});
</script>
{% endblock custom_js %}
