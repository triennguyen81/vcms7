{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('reporteveryday_index_header',"Báo Cáo Hàng Ngày") }} {% endblock %}
{% block body %}
<div class="row">
        <div class="col-md-12">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Box title</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                        <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                    </div>
                </div>
                <div class="box-body">
                    Hello there,
                    Thanks for creating me. I'm <b>{{ firstname }}</b> <i>{{ lastname }}</i>
                </div>
                <div class="box-footer">
                    Box footer content
                </div>
            </div>
        </div>
</div>
{% endblock %}
