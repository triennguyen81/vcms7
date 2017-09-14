{# Template called when click add lesson to class button #}
{% if exercise %}{% set lessons=exercise %}{% set lessonImgs=exerciseImgs %}{% endif %}
{% if lessons %}
{% include 'partials/paging.tpl' %}
<form id="frm-add-articles" action="{% if exercise %}{{ MODULE_URL }}selectlistExercise{% else %}{{ MODULE_URL }}selectlist{% endif %}" method="post">
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
        {% if exercise %}
            <button class="btn btn-info" type="submit">{% lang class_add_selected_exercise = "Thêm bài tập đã chọn" %}</button>
        {% else %}
            <button class="btn btn-info" type="submit">{% lang class_add_selected_lessons = "Thêm bài giảng đã chọn" %}</button>
        {% endif %}
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-4">
                <input value="{{ filters['search'] }}" name="search" type="text" class="filter-input form-control" placeholder="{% lang noedit article_filter_title_placeholder="Nhập vào tiêu đề bài viết" %}" />
            </div>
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
                    <th>{% lang lesson_title = "Tên bài giảng" %}</th>
                    <th>{% lang lesson_teacher = "Giảng viên" %}</th>
                    <th>{% lang lesson_category = "Môn học" %}</th>
                </tr>
            </thead>
            <tbody>
            {% for key, row in lessons %}
                <tr>
                    <td><input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}"></td>
                    <td>{{ row.getId }}</td>
                    <td>
                        {% if lessonImgs[key].getImageUrl %}
                            <a href="{{ lessonImgs[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ lessonImgs[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                <img src="{{ lessonImgs[key].getImageThumbUrl(100, 90) }}" alt="{{ lessonImgs[key].getName }}" />
                            </a>
                        {% endif %}
                    </td>
                    <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                    <td>{{ row.getTeacherId ? teachers[row.getTeacherId].getName }}</td>
                    <td>
                        {% for category in row.getParents %}
                            <a title="{% lang article_view_category = "Xem bài viết thuộc danh mục" %} {{ category.getTitle }}" href="{{ MODULE_URL }}&category={{ category.getId }}">
                                <span class="label label-default">
                                    {{ category.getTitle }}
                                </span>
                            </a><br>
                        {% endfor %}
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            {% if exercise %}
                <button class="btn btn-info" type="submit">{% lang class_add_selected_exercise = "Thêm bài tập đã chọn" %}</button>
            {% else %}
                <button class="btn btn-info" type="submit">{% lang class_add_selected_lessons = "Thêm bài giảng đã chọn" %}</button>
            {% endif %}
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
// Filter button process
$('#btn-filter').click(function(){
    var $filterInput = $('#frm-add-articles').find('.filter-input');
    var $url = "{{ MODULE_URL }}selectlist&containerId={{ containerId }}&"+$filterInput.serialize();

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
initVSSelect();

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
    <h4>{% lang elearning_select_list_empty = "Không có bài giảng nào để thực hiện yêu cầu của bạn" %}</h4>
    <p>{% lang elearning_select_list_hint = "Có thể bạn chưa thêm bài giảng nào vào hệ thống trước đó, hoặc bạn đã thêm hết toàn bộ bài giảng vào lớp này" %}.</p>
</div>
{% endif %}
