{% if users %}
{% include 'partials/paging.tpl' %}
<form id="frm-add-user" action="{{ MODULE_URL }}selectUser" method="post">
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang class_add_selected_user = 'Thêm học viên đã chọn' %}</button>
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
                <button id="btn-filter" type="button" class="btn btn-default">{% lang article_filter_btn = 'Tìm' %}</button>
            </div>
        </div>
        <table id="treetable" class="table table-hover table-striped">
            <thead>
                <tr>
                    <th><input id="chkAllUser" name="chkAll" class="minimal" type="checkbox" /></th>
                    <th>ID</th>
                    <th>{% lang global_image = 'Hình ảnh' %}</th>
                    <th>{% lang class_user_name = 'Tên thành viên' %}</th>
                    <th>{% lang class_user_email = 'Địa chỉ Email' %}</th>
                    <th>{% lang lesson_user_phone = 'Số Điện thoại' %}</th>
                    <th>{% lang lesson_user_birthday = 'Ngày sinh' %}</th>
                </tr>
            </thead>
            <tbody>
            {% for key, row in users %}
                <tr>
                    <td><input name="chkId[]" class="minimal chkArticle" type="checkbox" value="{{ row.getId }}"></td>
                    <td>{{ row.getId }}</td>
                    <td>
                        {% if row.getAvatar %}
                            <img src="{{ ROOT_URL }}uploads/avatar/{{row.getAvatar}}" style="height: 120px;" alt="">
                        {%endif  %}
                    </td>
                    <td>{{ row.getFirstName }}</td>
                    <td>{{ row.getEmail }}</td>
                    <td>{{ row.getPhone }}</td>
                    <td>{% if row.getBirthday %}{{ row.getBirthday|date('d/m/Y') }}{% endif %}</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang class_add_selected_user = 'Thêm học viên đã chọn' %}</button>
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
    var $filterInput = $('#frm-add-user').find('.filter-input');
    var $url = "{{ MODULE_URL }}listUser&containerId={{ containerId }}&"+$filterInput.serialize();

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
$vsAdmin.initCheckAll('#frm-add-user','#chkAllUser','.chkArticle');
$vsAdmin.initSelect();

// Add selected related articles
$('#frm-add-user').submit(function($e){
    $e.preventDefault();

    $vsAdmin.post($(this).attr('action'), {
        data: $(this).serialize(),
        success: function($response) {
            $('#{{ containerId }}').append($response.html);

            var $count = 1;
            $elearning.resetUserNumber($('#{{ containerId }}'));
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
    <h4>{% lang lesson_user_select_list_empty = 'Không có học viên nào để thực hiện yêu cầu của bạn' %}</h4>
    <p>{% lang lesson_user_select_list_hint = 'Có thể bạn chưa thêm học viên nào vào hệ thống trước đó, hoặc bạn đã thêm hết toàn bộ học viên vào lớp này' %}.</p>
</div>
{% endif %}
