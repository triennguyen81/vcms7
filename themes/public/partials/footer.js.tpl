<script type="text/javascript" src="{{ VENDOR_THEME_URL }}jquery/jquery-3.3.1.min.js"></script>
<script type="text/javascript" src="{{ PUBLIC_ASSETS_URL }}bootstrap/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="{{ GLOBAL_ASSETS_URL }}js/vcms.js"></script>

{% if SESSION.get('email_subscribe_success_message') is not empty %}
    <script type="text/javascript">
        $.alert({
            title: '{% lang emai_user_content = 'Chúc mừng' %}',
            content: '{% lang email_content = 'Đăng Kí Thành Công' %}',
            type: 'green',
            icon: 'fa fa-check'
        });
    </script>
   {{ SESSION.forget('email_subscribe_success_message') }}
{% endif %}
{% if SESSION.get('email_subscribe_error_message') is not empty %}
   <script type="text/javascript">
        $.alert({
            title: '{% lang email_content_error = 'Đăng Kí Thất Bại ' %}',
            content: '{% for message in SESSION.get("email_subscribe_error_message") %}<p>{{ message|e("js") }}</p>{% endfor %}',
            type: 'red',
            typeAnimated: true,
            icon: 'fa fa-warning'
        });
    </script>
    {{ SESSION.forget('email_subscribe_error_message') }}
{% endif %}

{% if SETTING.s('global_google_analytics_code') %}
<script type="text/javascript">
(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
})(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

ga('create', '{{ SETTING.s('global_google_analytics_code') }}', 'auto');
ga('send', 'pageview');
</script>
{% endif %}
{% if SETTING.s('global_talkto_script') %}
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='{{ SETTING.s('global_talkto_script') }}';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
{% endif %}