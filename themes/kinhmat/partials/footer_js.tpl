<!-- #### Import JS File #### -->
<script src="{{ PUBLIC_ASSETS_URL }}js/jquery-1.11.3.min.js"></script>
<!-- <script src="js/jquery.min.1.7.js"></script> -->
<!-- Boostrap -->
<script src="{{ PUBLIC_ASSETS_URL }}js/bootstrap.min.js"></script>
<!-- Toolkit boostrap -->
<script src="{{ PUBLIC_ASSETS_URL }}js/bootstrap-toolkit.min.js"></script>
<!-- succinct -->
<script src="{{ PUBLIC_ASSETS_URL }}js/jQuery.succinct.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/jquery.tabify.js"></script>
<!-- fix extend -->
<script src="{{ PUBLIC_ASSETS_URL }}js/m-extend/jquery.mobile-events.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/m-extend/m-extend.js"></script>
<!-- Carousel -->
<script src="{{ PUBLIC_ASSETS_URL }}js/owl.carousel.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/html5lightbox.js"></script>

<script src="{{ PUBLIC_ASSETS_URL }}js/slippry.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/slick/slick.min.js"></script>


<!-- main -->
<script src="{{ PUBLIC_ASSETS_URL }}js/main.js"></script>
<!-- bootstrap switch -->
<script src="{{ PUBLIC_ASSETS_URL }}js/highlight.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/bootstrap-switch.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/main-switch.js"></script>
<!-- Require js php file ( No delete ) -->
<!--Google Analytics-->

{% set google_analytics = SETTING.s('global_google_analytics','') %}
{% if google_analytics is defined %}
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', '{{ google_analytics }}', 'auto');
  ga('send', 'pageview');

</script>
{% endif %}

{% set google_analytics = SETTING.s('global_google_analytics','') %}
{% if google_analytics is defined %}
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', '{{ google_analytics }}', 'auto');
  ga('send', 'pageview');

</script>
{% endif %}