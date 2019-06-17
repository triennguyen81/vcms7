<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin | {{ SETTING.s('global_cms_title','VSCMS 7') }}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}font-awesome/css/font-awesome.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/dist/css/AdminLTE.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/iCheck/all.css">
    <!-- JqueryValidation -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}jquery-validation/demo/css/cmxform.css">
    <link rel="stylesheet" href="{{ INSTALL_THEME_URL }}install.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="hold-transition install-page">
    <div class="install-box">
        <section class="content-header">
            <h1>Cài Đặt Hệ Thống VCMS <small>version {{ VERSION }}</small></h1>
        </section>
        <!-- /.login-logo -->
        <div class="install-box-body">
            <table class="table table-bordered">
                <tr>
                    <th class="install-step-header">Các bước cài đặt</th>
                    <th class="install-content-header"><i class="glyphicon glyphicon-triangle-right"></i> {% block content_header %}{% endblock %}</th>
                </tr>
                <tr>
                    <td><ol class="step-list">
                        {% for key,menu in MENU %}
                        {% if key == action %}<li><b><i>{{ menu }}</i></b><div class="box-tools pull-right"><i class="glyphicon glyphicon-play-circle text-blue"></i></li>
                        {% else %} <li>{% if loop.index < step %}<a href="{{ INSTALL_URL }}{{ key }}">{{ menu }}</a>{% else %}{{ menu }}{% endif %} <div class="box-tools pull-right">
                            {% if loop.index < step %}<i class="glyphicon glyphicon-ok-circle text-green"></i>
                            {% else %}<i class="glyphicon glyphicon-option-horizontal text-blue"></i>{% endif %}
                            <div></li>{% endif %}
                        {% endfor %}
                    </ol></td>
                    <td>
                        {% for alertGroup in ALERT.groups(true) %}
                        <div class="alert alert-{{ alertGroup.label }} alert-dismissible">
                        	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        	{% if alertGroup.title is not empty %}
                        	<h4><i class="icon fa fa-{{ alertGroup.icon }}"></i>{{ alertGroup.title }}</h4>
                        	{% endif %}
                        	{% for message in alertGroup.messages %}
                        	<p>{% if alertGroup.title is empty %}<i class="icon fa fa-{{ alertGroup.icon }}"></i> {% endif %}{{ message|raw }}</p>
                        	{% endfor %}
                        </div>
                        {% endfor %}
                        {% block body %}Body content{% endblock %}
                    </td>
                </tr>
            </table>
        </div>
        <!-- /.login-box-body -->
    </div>
    <!-- /.login-box -->
    <!-- jQuery 2.1.4 -->
    <script src="{{ VENDOR_THEME_URL }}jquery/jquery-3.3.1.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="{{ VENDOR_THEME_URL }}bootstrap/js/bootstrap.min.js"></script>
    <!-- iCheck -->
    <script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/iCheck/icheck.min.js"></script>
    <script>
        $(function() {
            //iCheck for checkbox and radio inputs
            $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
                checkboxClass: 'icheckbox_minimal-blue',
                radioClass: 'iradio_minimal-blue'
            });
            jQuery(function ($) {
            	$(document).ready(function() {
            	});
            });
        });
    </script>
    {% block custom_js %}{% endblock %}
</body>

</html>
