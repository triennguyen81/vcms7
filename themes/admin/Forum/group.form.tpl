{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}
{% block header %}{{ LANG.t('forum_header',"Diễn đàn Nội Bộ") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}savegroup{{ data.getId?'/'~data.getId:'' }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang forum_create_group_title = "Tạo nhóm mới" %}
                {% else %}{% lang forum_edit_group_title = "Chỉnh sửa nhóm: " %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->

        <div class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a id="tab-class-info" href="#group-info" data-toggle="tab">{% lang forum_group_tab_info = "Nội dung chính" %}</a>
                </li>
                <li>
                    <a id="tab-class-teacher" href="#group-user" data-toggle="tab">{% lang forum_group_tab_user = "Thành viên"%}</a>
                </li>
            </ul>
            <div class="tab-content">
                {% include 'Forum/group.form.info.tpl' %}
                {% include 'Forum/group.user.tab.tpl' %}
            </div>
        </div>


    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/ajax.modal.tpl'%}
<script type="text/javascript">
    // Add articles process
    $('.add-users').click(function(){
        var $itemIds = $('#user-list').find('input[name="ignore_user_ids[]"]');
        if($itemIds.length > 0) {
            $(this).data('params','&'+$itemIds.serialize());
        }
    });

    // Remove an student in list
    $('#user-list').on('click','.remove-user',function(){
        var removable = true;
        var userItem = $(this).parents('.user-item');

        if($(this).data('id') > 0) {
            var url = '{{ MODULE_URL }}deleteuser/{{ data.getId }}';
            $.get(url, { item_id: $(this).data('id')})
            .done(function(data){
                if(data.result != true) {
                    // notie.alert(3, data.message, 3);
                    userItem.remove();
                }
                else userItem.remove();
            })
            .fail(function( jqXHR, textStatus ) {console.log('fail');
                notie.alert(3, "Request failed: " + textStatus,3 );
            });
        }
        else userItem.remove();
    });
</script>
{% endblock %}
