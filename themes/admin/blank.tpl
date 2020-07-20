<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="noindex,noarchive,nofollow,noimageindex" />
    <title>Admin | {% setting global_cms_title = 'VCMS' %}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}font-awesome/css/font-awesome.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/dist/css/AdminLTE.min.css">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/iCheck/all.css">
    <!-- JqueryValidation -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}jquery-validation/demo/css/cmxform.css">
    {% if SETTING.s('global_favicon_url') is not empty %}
        <link rel="shortcut icon" href="{{ SETTING.s('global_favicon_url') }}" type="{{ SETTING.s('global_favicon_type', 'image/x-icon') }}">
    {% endif %}
    {% block custom_css %}{% endblock %}
    <style>.main-footer { margin-left: 0; position: fixed; bottom: 0; width: 100%; }</style>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="hold-transition login-page">
    {% block body %}{% endblock %}
    <footer class="main-footer">
        <div class="pull-right hidden-xs">
            <b>Version</b> {{ constant('VERSION') }}
        </div>
        {% if SETTING.s('cms_footer_information', '') is empty %}
        <strong>Copyright &copy; 2004-{{ now|date('Y') }} <a href="https://www.vietsol.net/" title="Công ty TNHH TMDT Giải Pháp Việt">Viet Solution</a></strong>. <span class="hidden-xs">All rights reserved.</span>
        {% else %}{{ HTML.decode(SETTING.s('cms_footer_information',''))|raw }}{% endif %}
    </footer>
    {% include 'partials/footer.js.tpl' %}
    {% block custom_js %}{% endblock %}
</body>
</html>
