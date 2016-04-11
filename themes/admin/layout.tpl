<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin | {% setting global_cms_title = 'VSCMS 7' %}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}font-awesome/css/font-awesome.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/select2/select2.min.css">
    <!-- JqueryValidation -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}jquery-validation/demo/css/cmxform.css">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/iCheck/all.css">
    <!-- Sweetalert -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.css">
    <!-- x-editable -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}x-editable/dist/bootstrap3-editable/css/bootstrap-editable.css">
    <!-- jQuery.filer -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}jQuery.filer/css/jquery.filer.css">
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}jQuery.filer/css/themes/jquery.filer-dragdropbox-theme.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap3-lightbox/ekko-lightbox.min.css">
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}venobox/venobox.css">
    <style type="text/css">
        body,
        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6{
            font-family: Calibri, Arial, Candara, Segoe, 'Segoe UI', Optima, Arial, sans-serif;
        }
        .mce-tinymce.mce-fullscreen{
            z-index: 9999
        }
        .sidebar-mini.sidebar-collapse .main-header .logo > .logo-mini{
            font-size: 15px
        }
        .file_representative{
            background: #E6C736;
            box-shadow: 5px 1px 10px 0 #343434
        }
        .rdo_representative{
            cursor: pointer
        }
        #list_files{
            margin: 10px 0 5px
        }
        #list_files .input-group{
            margin-bottom: 5px
        }
        .file_image{
            text-align: center;
            vertical-align: middle;
            position: relative
        }
        .file_image img{
            margin-bottom: 5px
        }
        .representative,.remove_data{
            position: absolute;
            top: -10px;
            z-index: 10;
        }
        .representative{
            left: -10px;
        }
        .remove_data{
            right: -10px
        }
    </style>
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

<body class="hold-transition skin-blue fixed sidebar-mini">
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
                <div class="row">
                {% block body %}{% endblock %}
                </div>
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
    </div>
    <!-- ./wrapper -->
    {% include 'partials/footer.tpl' %}
    {% include 'partials/notification.tpl' %}
    {% include 'Helper/helperview.tpl' %}
    {% block custom_js %}{% endblock %}
</body>
</html>
