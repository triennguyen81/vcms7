$( document ).ready(function() {

    var swiper = new Swiper('.swiper-container', {
        pagination: '.swiper-pagination',
        paginationClickable: '.swiper-pagination',
        nextButton: '.swiper-button-next',
        prevButton: '.swiper-button-prev',
        spaceBetween: 30,
        effect: 'fade',
        autoplay: 4000,
        autoplayDisableOnInteraction: true,
        loop: true
    });

    var swiper = new Swiper('.swiper-container-project', {
        pagination: '.swiper-pagination',
        paginationClickable: '.swiper-pagination',
        nextButton: '.swiper-button-next',
        prevButton: '.swiper-button-prev',
        spaceBetween: 30,
        effect: 'fade',
        autoplay: 4000,
        autoplayDisableOnInteraction: true,
        loop: true
    });


    $("#owl-list-product-home").owlCarousel({
      items: 4,
      navigation: true,
      pagination : false,
      // autoplay: 4000,
        slideSpeed : 3000,
        paginationSpeed : 2000,
        itemsCustom : [
        [0, 1],
        [450, 2],
        [600, 3],
        [700, 3],
        [1000, 3],
        [1100, 4],
          ],
    });
    $("#owl-list-news").owlCarousel({
      items: 3,
      navigation: true,
      pagination : false,
      // autoplay: 4000,
        slideSpeed : 3000,
        paginationSpeed : 2000,
        itemsCustom : [
        [0, 1],
        [450, 2],
        [600, 2],
        [700, 2],
        [1000, 3],
        [1100, 3],
          ],
    });
    $("#owl-list-project").owlCarousel({
      items: 1,
      navigation: true,
      pagination : false,
      // autoplay: 4000,
        slideSpeed : 3000,
        paginationSpeed : 2000,
         singleItem:true

    });

    $("#owl-list-project-concern").owlCarousel({
      items: 4,
      navigation: true,
      pagination : false,
      // autoplay: 4000,
        slideSpeed : 3000,
        paginationSpeed : 2000,
        itemsCustom : [
        [0, 1],
        [450, 2],
        [600, 2],
        [700, 3],
        [1000, 3],
        [1100, 4],
          ],
    });

    $("#scroller").simplyScroll({
      pauseOnHover: true,
      // autoMode: true
    });
    $("#owl-list-question").owlCarousel({
      items: 4,
      navigation: true,
      pagination : false,
      // autoplay: 4000,
        slideSpeed : 3000,
        paginationSpeed : 2000,
        itemsCustom : [
        [0, 1],
        [450, 2],
        [600, 2],
        [700, 3],
        [1000, 3],
        [1100, 4],
          ],
    });
    $('[data-toggle="tooltip"]').tooltip();

    $("#owl-list-product-concern").owlCarousel({
      items: 2,
      navigation: true,
      pagination : false,
      autoplay: 4000,
        slideSpeed : 3000,
        paginationSpeed : 2000,
        itemsCustom : [
        [0, 1],
        [450, 2],
        [600, 2],
        [700, 4],
        [1000, 2],
        [1100, 2],
          ],
    });

    $("#max-menu-page > ul.lv1 > li:nth-child(3)").hover(function(){
        $("#sub-menu-sp").css("display", "block");
        }, function(){
        $("#sub-menu-sp").css("display", "none");
    });
    $("#sub-menu-sp").hover(function(){
        $("#sub-menu-sp").css("display", "block");
        }, function(){
        $("#sub-menu-sp").css("display", "none");
    });

    //  $(".current").hover(function(){
    //     $(this).find(".sub2-menu").css("display", "block");
    //     }, function(){
    //     $(".sub2-menu").css("display", "none");
    // });
    // $("#sub-menu-sp").hover(function(){
    //     $("#sub-menu-sp").css("display", "block");
    //     }, function(){
    //     $("#sub-menu-sp").css("display", "none");
    // });
    // $(function() {
    //   $( '#dl-menu' ).dlmenu();
    // });


  //   var thumbs = jQuery('#thumbnails').slippry({
  // // general elements & wrapper
  //     slippryWrapper: '<div class="slippry_box thumbnails" />',
  //     // options
  //     transition: 'horizontal',
  //     pager: false,
  //     auto: true,
  //     onSlideBefore: function (el, index_old, index_new) {
  //       jQuery('.thumbs a img').removeClass('active');
  //       jQuery('img', jQuery('.thumbs a')[index_new]).addClass('active');
  //     }
  //   });

  //   jQuery('.thumbs a').click(function () {
  //     thumbs.goToSlide($(this).data('slide'));
  //     return false;
  //   });

    // $('.kwicks').kwicks({
    //       maxSize : 250,
          // spacing : 1,
          // behavior: 'menu',
          // duration: 200
        // });
    // jQuery(document).ready(function() {
    //   jQuery('ul.sf-menu').superfish();
    // });

  //   $('.product-item').hover(function(){
  //     var contentHhtml = $(this).find('.info').html();
  //     $('.product-menu-detail').html('');
  //     $(this).parents('.wrap-cate').find('.product-menu-detail').html(contentHhtml);
  //   });



});

// ---------------- Check size web ----------------

$(document).ready(function(){
    // Max menu page //
    $('#max-menu-page > ul > li').each(function(index){
        if ($(this).find('.active').length) {
            $(this).addClass('active');
        }
    });
  // ---------------- Min menu page ----------------
  $('#min-menu-page li.have-child > a').click(function(){
    $(this).parent().find('ul:first').slideToggle(function(){
            if(!$(this).is(":hidden")){ // Open
                $(this).parent('.have-child').addClass('expand');
            }else{
                $(this).parent('.have-child').removeClass('expand');
            }
        });
    return false;
  });

  // ---------------- Filter ----------------
  $('#filter header .expand').click(function(){
    $('#filter main').slideToggle(300);
  });
});

// document.getElementById("footer").onchange = function() {
//     if (this.selectedIndex!==0) {
//         window.open(this.value);
//     }
// };


    // $(document).ready(function(){
    //     var url = window.location;
    //     $("ul.lv1 li a").filter(function(){
    //            return this.href == url;
    //     }).parent().addClass('active');

    //     $("ul.lv2 li > a").filter(function(){
    //            return this.href == url;
    //     }).parents().addClass('active');
    //     $('.main-menu').parents().removeClass('active');
    // });
