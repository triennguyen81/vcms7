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
$("#click-icon-cart").click(function(){
    $(".content-icon-cart").toggle();
});

$('#after').bootstrapNumber();
$('#input-select').bootstrapNumber();
// $('#menu').tabify();
// $('#menu-register').tabify();
$('#modal_users').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget) // Button that triggered the modal
    var tab = button.data('tab') // Extract info from data-* attributes

    $('#menu-register a[href="#' + tab + '"]').tab('show');
})

$("#owl-list-product-concern").owlCarousel({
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

$("#owl-list-news-concern").owlCarousel({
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
    [700, 4],
    [1000, 3],
    [1100, 4],
      ],
});
$("#owl-list-sys-concern").owlCarousel({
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
    [700, 2],
    [1000, 3],
    [1100, 3],
      ],
});
$("#owl-list-library-concern").owlCarousel({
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
    [700, 2],
    [1000, 3],
    [1100, 3],
      ],
});
