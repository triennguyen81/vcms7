<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="robots" content="noindex,noarchive,nofollow,noimageindex" />
    <title>Admin - {% setting global_website_name = 'Viet Solution' %} | {% setting global_cms_title = 'VSCMS 7' %}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    {% include 'partials/header.css.tpl' %}
    {% if SETTING.s('global_favicon_url')is not empty %}
        <link rel="shortcut icon" href="{{ SETTING.s('global_favicon_url') }}" type="{{ SETTING.s('global_favicon_type', 'image/x-icon') }}">
    {% endif %}
    {% block custom_css %}{% endblock %}
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<!-- ADD THE CLASS fixed TO GET A FIXED HEADER AND SIDEBAR LAYOUT -->
<!-- the fixed layout is not compatible with sidebar-mini -->

<body class="hold-transition skin-{% setting global_skin = 'blue' %} fixed sidebar-mini">
    <!-- Site wrapper -->
    <div class="wrapper">
        {% include 'partials/header.tpl' %}
        <!-- =============================================== -->
        <!-- Left side column. contains the sidebar -->
        {% include 'partials/sidebar.tpl' %}
        <!-- =============================================== -->
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <h1>
                    {% block header %}{% endblock %}
                </h1>
                {% block header_extends %}{% endblock %}
                <ol class="breadcrumb">
                    <li>
                		<a href="{{ BASE_ADMIN }}" title="{{ LANG.t('global_home', 'Home') }}">
                			<i class="fa fa-dashboard"></i> {{ LANG.t('global_home', 'Home') }}
                		</a>
                	</li>
                    {% block breadcrumb %}
                    {% include 'partials/breadcrumb.tpl' %}
                    {% endblock %}
                </ol>
            </section>
            <!-- Main content -->
            <section class="content">
                {% if not hideGlobalMessage %}{% include 'partials/messages.tpl' %}{% endif %}
                <div class="row">
                {% block body %}{% endblock %}
                </div>
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <div class="pull-right hidden-xs">
                <b>Version</b> {{ constant('VERSION') }}
            </div>
            <strong>Copyright &copy; 2004-{{ now|date('Y') }} <a href="https://www.vietsol.net/" title="Công ty TNHH TMDT Giải Pháp Việt">Viet Solution</a></strong>. <span class="hidden-xs">All rights reserved.</span>
        </footer>
    </div>
    <!-- ./wrapper -->
    {% include 'partials/footer.tpl' %}
    {% include 'Helper/helperview.tpl' %}
    {% block custom_js %}{% endblock %}
</body>
</html>
