<div class="box box-info">
    <form method="post" action="{{ MODULE_URL }}submitrequest">
        <input type="hidden" name="project_id" value="{{ project.getId }}" />
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue"></i>
            <h3 class="box-title">{% lang content_request_detail = "Thiết lập chi tiết yêu cầu" %}: <b>{{ project.getName }}</b></h3>
        </div>
        <div class="box-body">
                <table data-height="500" id="detail-table" class="table table-hover table-striped">
                    <thead>
                        <th style="width: 30px;">No.</th>
                        <th style="width: 80px;">{% lang content_request_types_keywords "Loại bài" %}</th>
                        {% for keyword in keywords %}
                        <th style="min-width: 70px">{{ keyword.getKeyword }}</th>
                        {% endfor %}
                        <th style="width: 300px;">{% lang content_title = "Tiêu đề bài viết" %}</th>
                        <th>&nbsp;</th>
                    </thead>
                    <tbody>
                        {% set count = 1 %}
                        {% for typeId, quantity in contentInputTypes %}
                            {% for i in 1..quantity %}
                            <tr>
                                <td>{{ count }}</td>
                                <td>{{ contentTypes[typeId].getTitle }}
                                    <input value="{{ contentTypes[typeId].getId }}" name="article-{{ count }}" type="hidden" />
                                </td>
                                {% for keyword in keywords %}
                                <td>
                                    <input type="radio" name="main_keyword-{{ count }}" value="{{ keyword.getId }}" class="minimal form-control" />
                                    <input type="checkbox" name="keyword-{{ count }}[]" value="{{ keyword.getId }}" class="minimal form-control" />
                                </td>
                                {% endfor %}
                                <td><input name="title-{{ count }}" type="text" class="form-control" /></td>
                                <td class="comment-td">
                                    <a data-id="{{ count }}" title="{% lang content_request_comment = "Gửi thêm thông tin hoặc ghi chú" %}" class="toggle-comment" href="javascript:void(0);"><i id="comment-i-{{ count }}" class="text-red fa fa-wechat"></i></a>
                                    <div class="comment-wrapper" id="comment-wrapper-{{ count }}">
                                        <div class="form-group">
                                            <textarea id="comment-{{ count }}" placeholder="{% lang noedit content_request_comment_placeholder = "Nhập vào thông tin ghi chú, bố cục nội dung hoặc mô tả thêm" %}..." rows=5 name="comment-{{ count}}" class="form-control"></textarea>
                                        </div>
                                        <div class="pull-right">
                                            <button type="button" data-id="{{ count }}" class="btn-comment-close btn btn-default">{% lang content_request_btn_close = "Đóng" %}</button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            {% set count = count + 1 %}
                            {% endfor %}
                        {% endfor %}
                    </tbody>
                </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% lang content_continue_btn = "Tiếp tục" %}
            </button>
            <div class="pull-right">
                <a onclick="location.href='{{ MODULE_URL }}website'" class="btn btn-default">{% lang global_cancel_button = "Bỏ qua" %}</a>
            </div>
        </div><!-- .box-footer -->
    </form>
</div>
<script type="text/javascript">
$('.btn-comment-close').click(function() {
    var id = $(this).data('id');console.log($('#comment-'+id).val().length);
    if($.trim($('#comment-'+id).val()).length > 0) {
        $('#comment-i-'+id).removeClass("text-red");
        $('#comment-i-'+id).addClass("text-green");
    }
    else {
        $('#comment-'+id).val('');
        $('#comment-i-'+id).removeClass("text-green");
        $('#comment-i-'+id).addClass("text-red");
    }
    $('#comment-wrapper-'+id).toggle('slow');
});
$('.toggle-comment').click(function(){
    var id = $(this).data('id');
    $('#comment-wrapper-'+id).toggle('slow');
});
jQuery(function ($) {
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
</script>
