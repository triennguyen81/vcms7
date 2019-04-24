{% extends 'layout.tpl' %}
{% block header %}{% lang seo_index_header = 'SEO' %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-danger">
        <div class="box-header">
            <i class="fa fa-times-circle text-danger"></i>
            <h3 class="box-title">{% lang seo_remove_url_title = 'Xóa đường dẫn khỏi Google Index' %}</h3>
            <div class="btn-group btn-group-xs pull-right">
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            {% include 'SEO/remove.form.tpl' %}
        </div>
    </div>
</div>
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">Danh sách đường dẫn</h3>
            <div class="col-md-6 pull-right">
                <form action="{{ MODULE_URL }}searchurlremoval" method="post">
                    <div class="input-group">
                        <input name="path" type="text" class="form-control" placeholder="Nhập vào đường dẫn cần tìm" value="" />
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Tìm</button>
                        </span>
                    </div>
                </form>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post">
                <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
                                <th>
                                    <div id="sticker" class="input-group">
                                        <input name="chkAll" id="chkAllArticles" class="minimal" type="checkbox">
                                    </div>
                                </th>
                            {% endif %}
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                                <th><a title="{% lang noedit article_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a></th>
                            {% endif %}
                            <th class="sorting"><a title="{% lang noedit article_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">Đường dẫn</a></th>
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_author', 1) %}
                                <th>
                                    <a title="{% lang noedit article_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=author_id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                        {% lang article_author = 'Người gửi' %}
                                    </a>
                                </th>
                            {% endif %}
                            <th style="width: 120px">
                                <a title="{% lang noedit article_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=published_at{{ REQUEST.get('order') == '' ? '&order=asc' }}">
                                    Thời gian
                                </a>
                            </th>
                            <th style="width: 100px">{% lang global_action = 'Tác vụ' %}</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% for url in urls %}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ url.getId }}">
                            </td>
                            <td>{{ url.getId }}</td>
                            <td>
                                <a href="{{ ROOT_URL }}{{ url.getPath }}" target="_blank" title="{% lang noedit article_view_public_title = 'Xem nội dung ngoài website' %}"><i class="fa fa-external-link"></i></a>
                                {{ url.getPath }}
                            </td>
                            <td>
                                <a title="{% lang noedit article_view_author = 'Xem bài viết gửi bởi' %} {% if url.getUserId == 0 %}Root{% else %}{{ users[url.getUserId].getFirstName }}{% endif %}" href="{{MODULE_URL}}&author={{ url.getUserId }}">
                                    {{ url.getUserId ? users[url.getUserId].getFirstName }}
                                </a>
                            </td>
                            <td>{{ url.getCreatedAt|date('d/m/Y H:i:s') }}</td>
                            <td class="btn-group">
                                {% hasperm REQUEST.vs(0)~'/delete' %}
                                    {% if ADMIN.hasPermission(REQUEST.vs(0)~'/deleteAll') or ADMIN.getId == url.getUserId %}
                                        <a class="btn btn-danger" title="{% lang noedit article_btn_delete_hint = 'Xoá bài này' %}" data-url="{{ MODULE_URL }}delete/{{ url.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                                    {% endif %}
                                {% endperm %}
                            </td>
                        </tr>
                    {% endfor %}
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="btn-group">
                                {% if ADMIN.hasPermission(REQUEST.vs(0)~'/delete') %}
                                    <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                                {% endif %}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </form>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
</div>
{% endblock %}
