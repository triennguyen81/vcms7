<!DOCTYPE html>
<html class="lockscreen">
<head>
    <meta charset="UTF-8">
    <title>{{ Theme::getTitle() }}</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <meta name="_token" content="{{ csrf_token() }}"/>
    {{ Theme::asset()->styles() }}
    {{ Theme::asset()->scripts() }}
    <script type="text/javascript">
        jQuery(function ($) {
            $.ajaxSetup({
                headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
            });
            $(document).ajaxStart().ajaxStop();
        });
    </script>
</head>
<body>
    {{ Theme::partial('js') }}
    {{ Theme::partial('notifications') }}
    <div class="center">
        {{ Theme::content() }}
    </div>
    {{ Theme::asset()->container('footer')->scripts() }}
</body>
</html>