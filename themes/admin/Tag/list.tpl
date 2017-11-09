<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang tag_current_list = "Danh sách Thẻ" %}</h3>
    </div>
    <div class="box-body table-responsive">
        <div class="row">
            <div class="col-md-6 form-group">
                <form method="post" action="{{ MODULE_URL }}search">
                    <div class="input-group">
                        <input name="keyword" class="form-control" placeholder="{% lang noedit tag_search_placeholder = "Nhập vào tên thẻ cần tìm" %}" value="{{ searchKeyword }}" />
                        <span class="input-group-btn">
                            <button class="btn btn-default"><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </form>
            </div>
        </div>
        <form id="form_multi_update_tags" action="{{ MODULE_URL }}MultiUpdate" method="post">
            <table class="table table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 20px"><input id="chkAllTags" class="minimal" type="checkbox"></th>
                        <th>{% lang tag_name = "Tên thẻ" %}</th>
                        <th>{% lang tag_meta_title = "HTML Title" %}</th>
                        <th>{% lang tag_slug = "Slug" %}</th>
                        <th>{% lang tag_count = 'Nội dung' %}</th>
                        <th style="width: 40px">{% lang tag_edit_action = "Sửa" %}</th>
                        <th style="width: 40px">{% lang tag_delete_action = "Xoá" %}</th>
                    </tr>
                </thead>
                <tbody>
                {% set tagModule = SETTING.s('tag_use_for_single_module', 'article') %}
                {% for item in tags %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkTag" type="checkbox" value="{{ item.getId }}">
                        </td>
                        <td><b><a data-name="name" data-value="{{ item.getName }}" data-url="{{ MODULE_URL }}updateField" data-type="text" data-pk="{{ item.getId }}" class="editable-text" title="{% lang tag_description %}: {{ item.getDescription }}" href="#">{{ item.getName }}</a></b></td>
                        <td><a data-name="title" data-value="{{ item.getMetaTitle }}" data-url="{{ MODULE_URL }}updateField" data-type="text" data-pk="{{ item.getId }}" class="editable-text" title="{% lang tag_meta_description %}: {{ item.getMetaDescription }}" href="#">{{ item.getMetaTitle }}</a></td>
                        <td>{% if tagModule is not empty %}
                            <a href="{{ ROOT_URL }}tag/detail/{{ tagModule }}/{{ item.getSlug }}" target="_blank" title="{% lang noedit article_view_public_title = "Xem nội dung ngoài website" %}"><i class="fa fa-external-link"></i></a>
                            {% endif %}
                            <a data-name="slug" data-value="{{ item.getSlug }}" data-url="{{ MODULE_URL }}updateField" data-type="text" data-pk="{{ item.getId }}" href="#" class="editable-text"> {{ item.getSlug }}</a></td>
                        <td>{{ item.quantity }}</td>
                        <td><a href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
                </tbody>
                <tfoot>
                    <tr><td colspan=7>
                        <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = "Xóa" %}</button>
                    </td></tr>
                </tfoot>
            </table>
        </form>
    </div><!-- .box-body -->
    <div class="box-footer">
        {% include 'partials/paging.tpl' %}
    </div>
</div><!-- .box-info -->
