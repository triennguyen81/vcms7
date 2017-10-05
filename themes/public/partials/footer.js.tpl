<script type="text/javascript" src="{{ PUBLIC_ASSETS_URL }}js/global.js"></script>
<script type="text/javascript" src="{{ GLOBAL_ASSETS_URL }}js/vcms.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    {% for alertGroup in ALERT.groups(true) %}
        $.alert({
        {% if alertGroup.title is not empty %}
            title: '{{ alertGroup.title }}',
        {% endif %}
            content: '{% for message in alertGroup.messages %}<p>{{ message|e("js") }}</p>{% endfor %}',
            icon: 'fa fa-{{ alertGroup.icon }}',
            closeIcon: true,
            closeIconClass: 'fa fa-close',
            type: '{{ alertGroup.label == 'error' ? 'red' : 'green' }}',
            typeAnimated: true,
            theme: 'bootstrap'
        });
    {% endfor %}
});
</script>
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