{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}jsgrid/jsgrid.min.css"/>
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}jsgrid/jsgrid-theme.min.css"/>
{% endblock custom_css %}
{% block header %}{{ LANG.get('setting_index_header',"Quản lý cấu hình") }} {% endblock %}
{% block body %}
    <div class="row">
        <div class="col-md-3">
            <div class="box box-info">
                <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
                    <div class="box-header width-border">
                        <h3 class="box-title">
                            {{ LANG.get('setting_group_title',"Setting group") }}
                        </h3>
                    </div>
                    <div class="box-body">                    
                        
                    </div>
                </form>
            </div><!-- .box -->
        </div><!-- .col-md-3 -->

        <div class="col-md-9">
            <div class="box box-info">
                <div class="box-header width-border">
                    <h3 class="box-title">{{ LANG.get('setting_list',"Danh sách cấu hình") }}</h3>
                </div>
                <div class="box-body no-padding">                        
                </div>
            </div>
        </div><!-- .col-md-9 -->

{% endblock body %}
{% block custom_js %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}jsgrid/jsgrid.min.js"></script>
<script type="text/javascript">

</script>
{% endblock custom_js %}