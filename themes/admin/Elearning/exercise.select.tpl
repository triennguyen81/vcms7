{# Template called when click add exercise to class button #}
{% if exercises %}
{% include 'partials/paging.tpl' %}
<form id="frm-add-exercise" action="{{ MODULE_URL }}selectExercise" method="post">
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang class_add_selected_exercises = 'Thêm bài giảng đã chọn' %}</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-4">
                <input value="{{ filters['search'] }}" name="search" type="text" class="filter-input form-control" placeholder="{% lang noedit exercise_filter_title_placeholder="Nhập vào tiêu đề bài viết" %}" />
            </div>
            <div class="col-md-1">
                <button id="btn-filter" type="button" class="btn btn-default">{% lang elearning_exercise_filter_btn = 'Tìm' %}</button>
            </div>
        </div>
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th><input id="chkAllExercises" name="chkAll" class="minimal" type="checkbox" /></th>
                    <th>ID</th>
                    <th>{% lang global_image = 'Hình ảnh' %}</th>
                    <th>{% lang elearning_exercise_title = 'Tên bài giảng' %}</th>
                    <th>{% lang elearning_exercise_teacher = 'Giảng viên' %}</th>
                    <th>{% lang elearning_exercise_category = 'Môn học' %}</th>
                </tr>
            </thead>
            <tbody>
            {% for key, row in exercises %}
                <tr>
                    <td><input name="chkId[]" class="minimal chkExercise" type="checkbox" value="{{ row.getId }}"></td>
                    <td>{{ row.getId }}</td>
                    <td>
                        <a href="{{ FILE.getFeatured('elearning_exercise', 'image', row.getId).getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ exerciseImgs[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                            <img src="{{ FILE.getFeatured('elearning_exercise', 'image', row.getId).getThumbURL(100, 90) }}" alt="{{ exerciseImgs[key].getName }}" />
                        </a>
                    </td>
                    <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                    <td>{{ row.getTeacherId ? teachers[row.getTeacherId].getName }}</td>
                    <td>
                        {% for category in row.getParents %}
                            <a title="{% lang elearning_exercise_view_category = 'Xem bài viết thuộc danh mục' %} {{ category.getTitle }}" href="{{ MODULE_URL }}&category={{ category.getId }}">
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
            <button class="btn btn-info" type="submit">{% lang class_add_selected_exercises = 'Thêm bài giảng đã chọn' %}</button>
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
<script>
// Filter button process
$('#btn-filter').click(function(){
    var $filterInput = $('#frm-add-exercises').find('.filter-input');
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

// Add check all function while add related exercises
$vsAdmin.initCheckAll('#frm-add-exercise','#chkAllExercises','.chkExercise');
$vsAdmin.initSelect();

// Add selected related exercises
$('#frm-add-exercise').submit(function($e){
    $e.preventDefault();

    $vsAdmin.post($(this).attr('action'), {
        data: $(this).serialize(),
        success: function($response) {
            $('#{{ containerId }}').append($response.html);
            $elearning.resetExerciseNumber($('#{{ containerId }}'));

            // Turn off model
            $('#modal-ajax').modal('toggle');
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
</script>
{% else %}
<div class="callout callout-info">
    <h4>{% lang elearning_select_list_empty = 'Không có bài giảng nào để thực hiện yêu cầu của bạn' %}</h4>
    <p>{% lang elearning_select_list_hint = 'Có thể bạn chưa thêm bài giảng nào vào hệ thống trước đó, hoặc bạn đã thêm hết toàn bộ bài giảng vào lớp này' %}.</p>
</div>
{% endif %}
