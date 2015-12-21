<!DOCTYPE html>
<html>
<head>
    <title>{{ Theme::getTitle() }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <meta name="_token" content="{{ csrf_token() }}"/>
    {{ Theme::asset()->styles() }}
    {{ Theme::asset()->scripts() }}
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
    <script type="text/javascript">
        jQuery(function ($) {
            $.ajaxSetup({
                headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
            });
            $(document).ajaxStart().ajaxStop();
        });
    </script>
</head>
<body class="skin-blue">
    <!-- header logo: style can be found in header.less -->
    {{ Theme::partial('js') }}
    {{ Theme::partial('header') }}
    {{ Theme::partial('notifications') }}
    <div class="wrapper row-offcanvas row-offcanvas-left">
        <!-- Left side column. contains the logo and sidebar -->
        {{ Theme::partial('aside') }}
        <!-- Right side column. Contains the navbar and content of the page -->
        <section class="right-side">
            {{ Theme::content() }}
        </section><!-- /.right-side -->
    </div><!-- ./wrapper -->
    {{ Theme::asset()->container('footer')->scripts() }}
    @section('script')
    @show
</body>
</html>