{% extends 'layout.tpl' %}
{% block custom_css %}
<style>
.star {
    color: #febd4c;
    cursor: pointer;
}

</style>
{% endblock %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Quản lý đánh giá") }} {% endblock %}
{% block body %}
<div class="col-md-12">
	<form id="form_multi_update_contacts" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_title_header',"Danh sách thông tin liên hệ") }}</h3>
            
        </div><!-- .box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px">
                        <input id="chkAllContact" name="chkAll" class="minimal" type="checkbox">
                    </th>
                    <th>{% lang review_title = 'Bài viết được đánh giá' %}</th>
                    <th>{% lang global_email = 'Email' %}</th>
                    <th>{% lang global_review = 'Đánh giá' %}</th>
                    <th>{% lang contact_receive = 'Ngày nhận' %}</th>
                    <th>{% lang contact_status = 'Trạng thái' %}</th>
                    <th>{% lang global_view = 'Xem' %}</th>
                    
                    <th style="width: 40px">{% lang global_delete = 'Xoá' %}</th>
                </tr>
                {% for review in reviews %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkContact" type="checkbox" value="{{ item.getId }}">
                        </td>
                        <td>
                            <a href="{{ ROOT_URL }}{{ languageBase }}{{ review.getObjectType|lower }}/detail/{{ review.getObjectId }}" target="_blank" title="{% lang noedit article_view_public_title = 'Xem nội dung ngoài website' %}"><i class="fa fa-external-link"></i></a>
                            <strong>{{ review.getObjectTitle }}</strong>
                            <p class="help-block">{{ STRING.safeTruncate(review.getComment,100) }}</p>
                        </td>
                        <td>
                            {{ review.getFirstName }}<br />
                            <i>{{ review.getEmail }}</i>
                        </td>
                        <td>
                            {% if review.getRate > 0 %}
							{% for i in 1 .. review.getRate %}
								<i class="star fa fa-star"></i>
							{% endfor %}
						{% endif %}
						{% if review.getRate < 5 %}
							
							{% for i in (review.getRate + 1)..5 %}
								<i class="star fa fa-star-o"></i>
							{% endfor %}
						{% endif %}
                        </td>
                        
                        <td>
                            {{ review.getCreatedAt }}
                        </td>
                        <td>
                        	<a class="vs-status" data-id="{{ review.getId }}" data-status={{ review.getStatus?'true':'false' }} href="#" title="{% if review.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{review.getStatus?'on':'off' }}"></i></a>
                        </td>
                        <td>
                        	<a href="{{ MODULE_URL }}detail/{{ review.getId }}"><i class="fa fa-eye"></i></a>
                        </td>
                        <td>
                            <a data-url="{{ MODULE_URL }}delete/{{ review.getId }}" data-title="{{ review.getName }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}">
                <i class="fa fa-remove"></i> {% lang global_delete = 'Xóa' %}
            </button>
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>

{% endblock %}
{% block custom_js %}
{% include 'Review/detail.tpl' %}
{% include 'partials/confirm.tpl' %}
<script>
$vsAdmin.initCheckAll('#form_multi_update_contacts', '#chkAllContact', '.chkContact');
</script>
{% if view %}
<script>
$('#view-detail').modal('show');
</script>
{% endif %}
<script>
    $( "#edit_info" ).click(function() {
       $('#frm-contact').modal('show');
    });

</script>
{% endblock custom_js %}
