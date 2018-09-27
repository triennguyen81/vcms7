{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
<div class="col-md-12">
    <div class="panel box box-primary">
        <div class="box-header with-border">
            <h4 class="box-title">
                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                {% lang noedit business_attribute = 'Thông tin khác' %}
                </a>
            </h4>
        </div>
        <div id="collapseOne" class="panel-collapse collapse">
            <div class="box-body">
                {% include 'Attribute/form.input.tpl' %}
            </div>
            <!-- /.box-body -->
        </div>
    </div>
</div>
{% endif %}
