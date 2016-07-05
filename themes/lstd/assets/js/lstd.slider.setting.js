/*
 * Slider Settings
 */
jQuery(document).ready(function(){
   jQuery('.slides').bxSlider({
      mode: 'fade',
      speed: 1500,
      auto: true,
      pause: 5000,
      adaptiveHeight: true,
      nextText: '',
      prevText: '',
      nextSelector: '.slide-next',
      prevSelector: '.slide-prev',
      pager: true,
      tickerHover: true
   });
   jQuery('.service-slides').bxSlider({
    slideWidth: 230,
    minSlides: 2,
    maxSlides: 4,
    slideMargin: 10,
    pager: false,
  });
});
