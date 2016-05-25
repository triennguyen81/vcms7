<script type="text/javascript">
var baseURL			= "{{ BASE_URL }}";
var lang 			= "{{ BASE_LANG }}";
</script>
<script src="{{ PUBLIC_ASSETS_URL }}js/jquery-1.11.3.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/owl.carousel.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/bootstrap.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/bootstrap-toolkit.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/html5lightbox.js"></script>
<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/m-extend/jquery.mobile-events.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/m-extend/m-extend.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/slipry/slippry.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/fotorama/fotorama.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/jquery-migrate-1.2.1.min.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/slick.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/main.js"></script>
<script>
// $( "scrolltop" ).scrollTop( 5000 );
$(document).ready(function(){
	$('#scrolltop').click(function() {
        $('html,body').animate({
            scrollTop: $('#test').css('top')
        }, 800, function() {

            $('html, body').animate({
                scrollTop: 0
            }, 800);

        });
    });
});
</script>