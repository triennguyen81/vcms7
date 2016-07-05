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
	//$('#md-register').modal();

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

	// ---------------- Footer link ----------------
	$('#ft-link').change(function(){
		var url = $(this).val();
		window.open(url, '_blank');
	});



 	// ---------------- Editor ----------------
    // -------- Table --------
    // add responsive table
    $(".editor table").addClass('table');
    $(".editor table").wrap('<div class="table-responsive"></div>');
});

$(window).load(function(){

});

// ---------------- Check size web ----------------
(function($, viewport){
    $(document).ready(function(){
        if( viewport.is('sm') ) {
           	balanceHeight('#header .wrap-balance');
        }

        if( viewport.is('>=sm') ) {
        	// News item
        	balanceHeight('.news-item .title');
           	balanceHeight('.news-item .space');

           	// News item type 2
           	balanceHeight('.news-item-2 .title');

           	// News item type 3
        	balanceHeight('.news-item-3 .title');
           	balanceHeight('.news-item-3 .balance');

           	// News item type 4
        	balanceHeight('.news-item-4 .info');

        	// News item type 5
        	balanceHeight('.news-item-5 .balance');
        }
    });

    $(window).load(function(){
    	if( viewport.is('sm') ) {
           	balanceHeight('#header .wrap-balance');
        }

        // News item
        if( viewport.is('>=sm') ) {
        	// News item
        	balanceHeight('.news-item .title');
           	balanceHeight('.news-item .space');

           	// News item type 2
           	balanceHeight('.news-item-2 .title');

           	// News item type 3
        	balanceHeight('.news-item-3 .title');
           	balanceHeight('.news-item-3 .balance');

           	// News item type 4
        	balanceHeight('.news-item-4 .info');

        	// News item type 5
        	balanceHeight('.news-item-5 .balance');
        }
	});
})(jQuery, ResponsiveBootstrapToolkit);

// ---------------- Check size web ----------------
	(function($, viewport){
	    $(document).ready(function(){
            if( viewport.is('<=md') ) {
               	//
            }
	    });
	})(jQuery, ResponsiveBootstrapToolkit);

//Hover menu


$(document).ready(function(){
    $('.special-slick').slick({
        vertical: true,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2500,
    });

    var url = window.location;

    $('#max-menu-page ul.lv1 > li').each(function(index){
        if ($(this).find('a[href="' + url + '"]').length) {
            $(this).addClass('activemenu');
        }
    });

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
