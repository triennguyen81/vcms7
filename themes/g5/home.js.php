<!-- Swiper -->
<script type="text/javascript" src="js/swiper/swiper.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    var thumbs = jQuery('#thumbnails-pro').slippry({
  // general elements & wrapper
      slippryWrapper: '<div class="slippry_box thumbnails col-md-10" />',
      // options
      transition: 'horizontal',
      pager: false,
      auto: false,
      onSlideBefore: function (el, index_old, index_new) {
        jQuery('.thumbs-pro a img').removeClass('active');
        jQuery('img', jQuery('.thumbs-pro a')[index_new]).addClass('active');
      }
    });

    jQuery('.thumbs-pro a').click(function () {
      thumbs.goToSlide($(this).data('slide'));
      return false;
    });
});

$('.your-class').slick({
  slidesToShow: 9,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000,
  arrows: true,
});


</script>
