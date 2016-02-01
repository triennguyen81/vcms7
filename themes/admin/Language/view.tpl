{% extends 'layout.tpl' %}
{% block body %}
<div class="col-md-8">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('language_current_list',"Danh Sách Nhóm Từ Cho Ngôn Ngữ") }}: <b>{{ language.getName }}</b></h3>
        </div>
        <div class="box-body no-padding">
            <table class="table">
                <tr>
                <th>{{ LANG.t('language_name') }}</th>
                <th>{{ LANG.t('language_code') }}</th>
                <th>{{ LANG.t('language_native') }}</th>
                <th>{{ LANG.t('language_status') }}</th>
                <th style="width: 90px">{{ LANG.t('language_view_admin_action',"Xem Admin") }}</th>
                <th style="width: 90px">{{ LANG.t('language_view_public_action',"Xem Public") }}</th>
                <th style="width: 40px">{{ LANG.t('language_edit_action',"Sửa") }}</th>
                <th style="width: 40px">{{ LANG.t('language_delete_action',"Xoá") }}</th>
            </tr>
            {% for language in languages %}<tr>
                <td><a title="{{ LANG.t('language_view_public_title','Xem và chỉnh sủa ngôn ngữ Public') }}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}">{{ language.getName }}</a></td>
                <td>{{ language.getCode }}</td>
                <td>{{ language.getNative }}</td>
                <td>{% if language.getStatus %}<span class="label label-success">{{ LANG.t('language_status_active',"Hoạt động") }}
                    {% else %}<span class="label label-danger">{{ LANG.t('language_status_disable',"Không koạt động") }}{% endif %}</span></td>
                <td class="text-center"><a title="{{ LANG.t('language_view_admin_title','Xem và chỉnh sủa ngôn ngữ Admin') }}" href="{{ MODULE_URL }}viewadmin/{{ language.getId() }}"><i class="fa fa-2x fa-bars">&nbsp;</i></a></td>
                <td class="text-center"><a title="{{ LANG.t('language_view_public_title','Xem và chỉnh sủa ngôn ngữ Public') }}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}"><i class="text-green fa fa-2x fa-bars">&nbsp;</i></a></td>
                <td><a href="{{ MODULE_URL }}edit/{{ language.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                <td><a href="{{ MODULE_URL }}delete/{{ language.getId() }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
            {% endfor %}
        </div>
    </div>
</div>
