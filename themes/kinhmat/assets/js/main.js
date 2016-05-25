

// ---------------- Check size web ---------------- 
(function($, viewport){
    $(document).ready(function(){
    	// ---------------- Reload page change tablet,mobile size ---------------- 
    	// Init var
    	var oldWidthWindow = $(window).width();
    	var changeWindowWidth = false;

    	// Check resize width
    	$(window).resize(function(){
    		if($(window).width() != oldWidthWindow){
    			changeWindowWidth = true;
    			oldWidthWindow = $(window).width();
    		}
    	});

    	// Run reload
        $(window).resize(        	
	        viewport.changed(function(){	
	        	if(changeWindowWidth == true){
	        		// Reload page with tablet,mobile change vertical or horizontal
		            if( viewport.is('<=md') ) {
		                location.reload(); 
		            }
		        }
	        })
	    );
	    // ---------------- /END Reload page change tablet,mobile size ---------------- 
    });
})(jQuery, ResponsiveBootstrapToolkit);

// ---------------- Balance Height ---------------- 
function balanceHeight(domElement){
    var maxHeight = 0;
    // Reset height
    $(domElement).height("auto");
    // Get max height to balance
    $(domElement).each(function(){
        if($(this).height() > maxHeight){
            maxHeight = $(this).height();
        }
    });
    // Set Height element
    $(domElement).height(maxHeight);
}


$(document).ready(function(){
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
	// ---------------- Footer link ---------------- 

  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  })

$("#button-show").click(function(){
    $(".main-popup").toggle();
});
$("#seemore-filter").click(function(){
    $(".seemore-filter").toggle();
});

$('#list-cat-sidebar').click(function() {
    $('.content-category-product').toggle();

});
$('#show-comment').click(function() {
    $('.form-notable').toggle();
    
});
$('#select-lens').click(function() {
    $('.detail-item-select-lens').toggle();
    
});
$('#select-lens-type').click(function() {
    $('.content-lens-type').toggle();
     $('#select-lens-type').addClass('active');
});
// $('#select-lens').click(function() {
//     $('.detail-item-select-lens').toggle();
//     $('#select-lens').addClass('active');

// });

$("#owl-main-partner").owlCarousel({
  items: 6,
  navigation: true,
  pagination : false,
  autoplay: 4000,
    slideSpeed : 3000,
    paginationSpeed : 2000,
    itemsCustom : [
    [0, 2],
    [450, 2],
    [600, 3],
    [700, 4],
    [1000, 5],
    [1100, 6],
      ],
});
    $(".list-product .owl-theme").owlCarousel({
      items: 4,
      navigation: true,
      pagination : false,
      autoplay: 4000,
        slideSpeed : 3000,
        paginationSpeed : 2000,
        itemsCustom : [
        [0, 1],
        [450, 2],
        [600, 7],
        [700, 3],
        [1000, 3],
        [1100, 4],
          ],
    });
$(".list-item-product-see .owl-carousel").owlCarousel({
  items: 6,
  navigation: true,
  pagination : false,
  autoplay: 4000,
    slideSpeed : 3000,
    paginationSpeed : 2000,
    itemsCustom : [
    [0, 1],
    [450, 2],
    [600, 3],
    [700, 2],
    [1000, 3],
    [1100, 4],
      ],
});
$("#owl-list-product-concern").owlCarousel({
  // items: 6,
    navigation: true,
    pagination : false,
    autoplay: 4000,
    slideSpeed : 3000,
    paginationSpeed : 2000,
    singleItem : true
});
$("#owl-list-logo").owlCarousel({
  items: 6,
  navigation: true,
  pagination : false,
  autoplay: 4000,
    slideSpeed : 3000,
    paginationSpeed : 2000,
    itemsCustom : [
    [0, 1],
    [450, 2],
    [600, 3],
    [700, 4],
    [1000, 9],
    [1100, 10],
      ],
});

// $('#myTabs a').click(function (e) {
//   e.preventDefault()
//   $(this).tab('show')
// })
$("#myTabs li").click(function(){
  $(this).parent().find('li').removeClass('active');
  $(this).addClass('active');
});

$('#title-info-account').tabify();
$('.tab-select-lens ul').tabify();


$('#list-promo-img').slick({
    arrows:false,
    slidesToShow: 4,
    slidesToScroll: 1,
    vertical:true,
    centerPadding: '15px',
    verticalSwiping:true,
    centerMode: true,
    focusOnSelect: true,
  // autoplay: true,
// autoplaySpeed: 5000,
});

$(window).load(function(){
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

$(window).load(function(){
  var thumbs = jQuery('#thumbnails-lenses').slippry({
  // general elements & wrapper
      slippryWrapper: '<div class="slippry_box thumbnails" />',
      // options
      transition: 'horizontal',
      pager: false,
      auto: false,
      onSlideBefore: function (el, index_old, index_new) {
        jQuery('.thumbs-lense a img').removeClass('active');
        jQuery('img', jQuery('.thumbs-lense a')[index_new]).addClass('active');
      }
    });

    jQuery('.thumbs-lense a').click(function () {
      thumbs.goToSlide($(this).data('slide'));
      return false;
    });
});

$("#owl-list-thumb").owlCarousel({
      items: 5,
      navigation: true,
      pagination : false,
      autoplay: 4000,
        slideSpeed : 600,
        paginationSpeed : 2000,
        itemsCustom : [
        [0, 3],
        [450, 2],
        [600, 7],
        [700, 4],
        [1000, 3],
        [1100, 5],
          ],
    });

$(".item-select-lens #select-lens").hover(function(){
        $(".detail-item-select-lens").css("opacity", "1").css("visibility", "visible");
        }, function(){
        $(".detail-item-select-lens").css("opacity", "0").css("visibility", "hidden");
    });
    // $("#sub-menu-sp").hover(function(){
    //     $("#sub-menu-sp").css("display", "block");
    //     }, function(){
    //     $("#sub-menu-sp").css("display", "none");
    // });

    //  $(".current").hover(function(){
    //     $(this).find(".sub2-menu").css("display", "block");
    //     }, function(){
    //     $(".sub2-menu").css("display", "none");
    // });


$('#select-color').on('change', function() {
  var val_change = $(this).val();
  // alert(val_change);
  $("#image-color-lens").html('<img src="img/'+val_change +'.jpg" alt=""/>');
    
})


//Change birthday Resgister
$( "#year" ).change(function(){
    var kq='';
     kq +="<select class='form-control' name='month' id='month' >";
          for (i = 1; i <= 12; i++) { 
              kq += "<option>"+ i +"</option>" ;
          }
      kq +="</select>";
     document.getElementById("div-month").innerHTML = kq;
     changeMonth();
});

function changeMonth(){
  $( "#month" ).change(function() {
    var month=Number($(this).val());
    var year=Number($("#year").val());
    var day;
    var kq='';
    if (!isNaN(year) && !isNaN(month))
    {
        switch(month)
        {
          case 1: case 3: case 5: case 7: case 8: case 10: case 12:
          day=31;
          break;
          case 4: case 6: case 9: case 11:
          day=30
          break;
          case 2:
            if(year%400==0 || (year%4==0 && year%100!=0))
            day=29;
            else
            day=28;
          break;
        }
        if(day)
        {
          kq +="<select class='form-control' name='day' id='day' >";
          for (i = 1; i <= day; i++) { 
              kq += "<option>"+ i +"</option>" ;
          }
          kq +="</select>";
        }
        document.getElementById("div-day").innerHTML = kq;
    }
    else{
      alert('Lỗi banh chành');
    }
});
}
//Button register

$("[name='my-checkbox']").bootstrapSwitch();