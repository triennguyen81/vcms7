<script type="text/javascript">
var baseURL	= "{{ BASE_URL }}";
var lang 	= "{{ BASE_LANG }}";
</script>

<!-- #### Import JS File #### -->
<script src="{{ PUBLIC_ASSETS_URL }}js/jquery-1.11.3.min.js"></script>
<!-- <script src="js/jquery.min.1.7.js"></script> -->
<!-- Boostrap -->
<script src="{{ PUBLIC_ASSETS_URL }}js/bootstrap.min.js"></script>
<!-- Toolkit boostrap -->
<script src="{{ PUBLIC_ASSETS_URL }}js/bootstrap-toolkit.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/bootstrap-number-input.js" ></script>
<!-- fix extend -->
<script src="{{ PUBLIC_ASSETS_URL }}js/m-extend/jquery.mobile-events.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/m-extend/m-extend.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/m-extend/m-extend-pro.js"></script>

<script type="text/javascript" src="{{ PUBLIC_ASSETS_URL }}js/fotorama/fotorama.js"></script>

<!-- Carousel -->
<script src="{{ PUBLIC_ASSETS_URL }}js/owl.carousel.min.js"></script>
<script type="text/javascript" src="{{ PUBLIC_ASSETS_URL }}js/swiper/swiper.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.min.js"></script>

<!-- main -->
<script src="{{ PUBLIC_ASSETS_URL }}js/main.js"></script>
{% if SESSION.get('error_register_messages') %}
	<script type="text/javascript">
	$(document).ready(function(){
		$('#modal_users').modal('show');
		$('#menu-register a[href="#dang-ky"]').tab('show');
	});
	</script>
	{{ SESSION.forget('error_register_messages') }}
	{{ SESSION.forget('post_data') }}
{% endif %}

{% if SESSION.get('error_login_messages') %}
	<script type="text/javascript">
	$(document).ready(function(){
		$('#modal_users').modal('show');
		$('#menu-register a[href="#dang-nhap"]').tab('show');
	});
	</script>
	{{ SESSION.forget('error_login_messages') }}
	{{ SESSION.forget('post_data') }}
{% endif %}
