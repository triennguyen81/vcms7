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

    $('#category-menu').smartmenus()
});
	// ---------------- Footer link ----------------
$(".sidebar-top .title").click(function(){
    $(".content-sidebar-top").toggle();
});
// $('#menu-main-product').tabify();
// $('#menu-sidebar').tabify();
// $('#menu-pro-detail').tabify();
$(".list-item-news").mCustomScrollbar({
    // setHeight:340,
    theme:"dark-3"
});
$("#select-checkbox").mCustomScrollbar({
    // setHeight:340,
    theme:"dark-3"
});

$(".list-product").owlCarousel({
    items: 4,
    navigation: true,
    pagination : false,
    autoplay: 4000,
    slideSpeed : 300,
    paginationSpeed : 2000,
    itemsCustom : [
    [0, 1],
    [450, 2],
    [600, 2],
    [700, 3],
    [1000, 4],
    [1100, 4],
      ],
});
$("#owl-list-news-concern").owlCarousel({
    items: 3,
    navigation: true,
    pagination : false,
    autoplay: 4000,
    slideSpeed : 300,
    paginationSpeed : 2000,
    itemsCustom : [
    [0, 1],
    [450, 2],
    [600, 2],
    [700, 3],
    [1000, 3],
    [1100, 3],
      ],
});

$(".thumbs").owlCarousel({
    items: 4,
    navigation: true,
    pagination : false,
    autoplay: 4000,
    slideSpeed : 300,
    paginationSpeed : 2000,
    itemsCustom : [
    [0, 1],
    [450, 2],
    [600, 2],
    [700, 3],
    [1000, 4],
    [1200, 5],
      ],
});

// var thumbs = jQuery('#thumbnails-pro').slippry({
//   // general elements & wrapper
//   slippryWrapper: '<div class="slippry_box thumbnails col-md-10" />',
//   // options
//   transition: 'horizontal',
//   pager: false,
//   auto: false,
//   onSlideBefore: function (el, index_old, index_new) {
//     jQuery('.thumbs-pro a .content').removeClass('active');
//     jQuery('.content', jQuery('.thumbs-pro a')[index_new]).addClass('active');
//   }
// });

// jQuery('.thumbs-pro a').click(function () {
//   thumbs.goToSlide($(this).data('slide'));
//   return false;
// });




