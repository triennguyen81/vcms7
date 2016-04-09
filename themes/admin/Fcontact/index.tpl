{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('fcontact_index_header',"Quản Lý Form Liên Hệ") }} {% endblock %}
{% block body %}

        <div class="col-md-12">
            <div class="box box-default">
                <div class="box-header with-border">
                <i class="fa fa-bars text-light-blue"></i>
                    <h3 class="box-title">{{ LANG.t('fcontact_title_header',"Danh sách khách hàng liên hệ") }}</h3>
                    
                </div>
                   <div class="box-body table-responsive no-padding">
                    <table class="table table-responsive table-hover table-striped">
                        <tr>
                            <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                            <th>{{ LANG.t('global_name', 'Tên') }}</th>
                            <th>{{ LANG.t('fcontact_name', 'Số điện thoại') }}</th>
                            <th>{{ LANG.t('fcontact_email', 'Email') }}</th> 
                            <th>{{ LANG.t('fcontact_view', 'Xem') }}</th> 
                            <th style="width: 40px">{{ LANG.t('global_delete',"Xoá") }}</th>
                        </tr>
                        {% for f in items %}
                            <tr>
                                <td>
                                    <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ type.getId }}">
                                </td>
                                <td>{{ f.getName }}</td>                               
                                <td> {{ f.getPhone }} </td>
                                <td> {{ f.getEmail }} </td>
                                <td>
                                    <a href="{{ MODULE_URL }}view/{{ f.getId }}"><i class="fa fa-eye"></i></a>
                                </td>
                                <td>
                                    <a data-objact="delete" data-objname="{{ f.getName }}" data-objid="{{ f.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                                </td>
                            </tr>
                        {% endfor %}
                    </table>
                </div>                
            </div>
        </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
checkAll();
</script>
{% include 'fcontact/view.tpl' %}
{% if view %}
<script type="text/javascript">
$('#frm-project').modal('show');
</script>
{% endif %}
{% endblock custom_js %}