<script src="{{ PUBLIC_ASSETS_URL }}js/jquery.min.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.min.js" type="text/javascript"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/jquery.magnific-popup.js" type="text/javascript"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/smartmenus/jquery.smartmenus.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('.popup-with-zoom-anim').magnificPopup({
        type: 'inline',
        fixedContentPos: false,
        fixedBgPos: true,
        overflowY: 'auto',
        closeBtnInside: true,
        preloader: false,
        midClick: true,
        removalDelay: 300,
        mainClass: 'my-mfp-zoom-in'
    });

    $('#main-menu').smartmenus();
});
</script>