<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin | {{ CMS }}</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}ionic/release/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/dist/css/skins/_all-skins.min.css">
    <!-- Bootstrap-Iconpicker -->
    <link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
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
                    {% block breadcrumb %}
                    {% endblock %}
                </ol>
            </section>
            <!-- Main content -->
            <section class="content">
                {% if errors %}
                <div class="callout callout-danger">
                    {% for error in errors %}
                        <p>{{ error }}</p>
                    {% endfor %}
                </div>
                {% endif %}
                {% if success %}
                <div class="callout callout-info">
                    <p>{{ success }}</p>
                </div>
                {% endif %}
                {% block maincontent %}
                <!-- Default box -->
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">{% block title %}{% endblock %}</h3>
                    </div>
                    <div class="box-body">
                        {% block body %}{% endblock %}
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                        {% block footer %}{% endblock %}
                    </div>
                    <!-- /.box-footer-->
                </div>
                <!-- /.box -->
                {% endblock %}
            </section>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
    </div>
    <!-- ./wrapper -->
    {% include 'partials/footer.tpl' %}
</body>
</html>
