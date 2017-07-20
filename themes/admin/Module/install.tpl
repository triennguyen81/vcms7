{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('module_install_header',"Module chưa cài đặt") }} {% endblock %}
{% block body %}
{% include 'Module/quickcreate.tpl' %}
{% for key, module in umodules %}
<div class="col-md-4">
    <div class="box box-default">
        <div class="box-header with-border">
            <h3 class="box-title">{{ module.getTitle }} - v{{ module.getVersion }}</h3>
            <div class="box-tools pull-right">
                <button name="{{ module.getClass|lower }}" class="btn btn-block btn-success btn-sm btn-install">{{ LANG.t('module_install_btn',"Cài đặt") }}</button>
            </div>
        </div>
        <div class="box-body">
            {{ module.getDescription }}
        </div>
    </div>
</div>
{% if loop.index%3==0 %}<div class="clearfix"></div>{% endif %}
{% endfor %}
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$( ".btn-install" ).click(function() {
  var url = '{{ MODULE_URL }}' + 'doinstall/' + $( this ).attr("name");
  $(location).attr('href',url);
});
</script>
{% endblock %}
