{# Template called when click add related article button #}
{% if articles %}
{% include 'partials/paging.tpl' %}
<form id="frm-add-articles" action="{{ MODULE_URL }}selectlist" method="post">
<input type="hidden" name="template" value="{{ filters.template }}">
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang article_add_selected_article = "Thêm bài viết đã chọn" %}</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-4">
                <input value="{{ filters['search'] }}" name="search" type="text" class="filter-input form-control" placeholder="{% lang noedit article_filter_title_placeholder="Nhập vào tiêu đề bài viết" %}" />
            </div>
            {% if modules|length > 0 %}
            <div class="col-md-2">
                <select name="module" class="filter-input form-control select2">
                    <option value="0">{% lang article_module_all = "Tất cả nội dung" %}</option>
                    {% for module in modules %}
                    <option value="{{ module.getClass }}"{% if filters['module']==module.getClass %} selected{% endif %}>{{ module.getName }}</option>
                    {% endfor %}
                </select>
            </div>
            {% endif %}
            <div class="col-md-1">
                <button id="btn-filter" type="button" class="btn btn-default">{% lang article_filter_btn = "Tìm" %}</button>
            </div>
        </div>
        <table id="treetable" class="table table-hover table-striped">
            <thead>
                <tr>
                    <th><input id="chkAllArticles" name="chkAll" class="minimal" type="checkbox" /></th>
                    <th>ID</th>
                    <th>{% lang global_image = 'Hình ảnh' %}</th>
                    <th>{% lang article_title = "Tên bài viết" %}</th>
                    <th>{% lang article_published = 'Thời gian đăng' %}</th>
                </tr>
            </thead>
            <tbody>
            {% for key, row in articles %}
                <tr>
                    {% hasperm 'nolock' 'article/edit' %}
                    <td>
                        <input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}">
                    </td>
                    {% endperm %}
                    <td>{{ row.getId }}</td>
                    <td>
                        {% if FILE.getFeatured(row) is defined %}
                            <a href="{{ FILE.getFeatured(row).getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ FILE.getFeatured(row).file.getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                <img src="{{ FILE.getFeatured(row).getThumbURL(100, 90) }}" alt="{{ FILE.getFeatured(row).file.getName }}" />
                            </a>
                        {% endif %}
                    </td>
                    <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                    <td>{{ row.getPublishedAt|date('d/m/Y H:i:s') }}</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang article_add_selected_article = "Thêm bài viết đã chọn" %}</button>
        </div>
    </div>
</div>
</form>
<div class="row">
    <div class="col-md-12">
        {% include 'partials/paging.tpl' %}
    </div>
</div>
<style type="text/css">
.modal-dialog {
    width: 80% !important;
}
</style>
<script type="text/javascript">
{% set ignoreIds = '' %}
{% for id in filters.ignore_ids %}
    {% set ignoreIds = ignoreIds ~ '&ignore_article_ids[]=' ~ id %}
{% endfor %}
// Filter button process
$('#btn-filter').click(function(){
    var $filterInput = $('#frm-add-articles').find('.filter-input');
    var $url = "{{ MODULE_URL }}selectlist{{ ignoreIds|raw }}&containerId={{ containerId }}&" + $filterInput.serialize() + "&template={{ filters.template }}";

    $.get($url)
    .done(function(data){
        $('#modal-ajax .modal-body').html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });

    return false;
});

// Pagination trigger
$('.paginate_button a').on('click',function(){
    var url = $(this).attr('href');
    $.get(url)
    .done(function(data){
        $('#modal-ajax .modal-body').html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });;

    return false;
});

$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});

// Add check all function while add related articles
$vsAdmin.initCheckAll('#frm-add-articles','#chkAllArticles','.chkArticle');
// initVSSelect();

// Add selected related articles
$('#frm-add-articles').submit(function(e){
    var url = $(this).attr('action');
    $.post(url, $(this).serialize())
    .done(function(data) {
        $('#{{ containerId }}').append(data);
        // Turn off model
        $('#modal-ajax').modal('toggle');
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    e.preventDefault();
});
</script>
{% else %}
<div class="callout callout-info">
    <h4>{% lang article_select_list_empty = "Không có bài viết nào để thực hiện yêu cầu của bạn" %}</h4>
    <p>{% lang article_select_list_hint = "Có thể bạn chưa thêm bài viết nào vào hệ thống trước đó, hoặc bạn đã thêm hết toàn bộ bài viết" %}.</p>
</div>
{% endif %}
