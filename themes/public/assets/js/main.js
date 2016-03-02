// ---------------- Check size web ---------------- 
(function($, viewport) {
    $(document).ready(function() {
        // ---------------- Reload page change tablet size ---------------- 
        // Init var
        var oldWidthWindow = $(window).width();
        var changeWindowWidth = false;

        // Check resize width
        $(window).resize(function(){
            if($(window).width() != oldWidthWindow){
                changeWindowWidth = true;
                oldWidthWindow = $(window).width();
            }else{
                changeWindowWidth = false;
            }
        });

        // Run reload
        $(window).resize(           
            viewport.changed(function(){    
                if(changeWindowWidth == true){
                    // Reload page with tablet change vertical or horizontal
                    if( viewport.is('<=md') ) {
                        location.reload(); 
                    }
                }
            })
        );
        // ---------------- /END Reload page change tablet size ---------------- 
        
        if (viewport.is(">sm")) {
            // ---------------- Stick menu cate ---------------- 
            $("#wrap-breadcrumb").sticky({
                topSpacing: 0
            });
        }

        if (viewport.is("lg")) {
            // ---------------- Nav user ---------------- 
            $('#nav-user').hover(function() {
                $(this).find('#max-menu-user').slideDown(100);
            }, function() {
                $(this).find('#max-menu-user').slideUp(100);
            });
        }

        if (viewport.is("<=md")) {
            // ---------------- Nav user ---------------- 
            $('#nav-user .user').click(function() {
                $(this).parent().find('#max-menu-user').slideToggle(100);
            });
        }
    });
})(jQuery, ResponsiveBootstrapToolkit);

// ---------------- balance height ---------------- 
function balanceHeight(domElement) {
    var maxHeight = 0;
    $(domElement).each(function() {
        if ($(this).height() > maxHeight) {
            maxHeight = $(this).height();
        }
    });
    $(domElement).height(maxHeight);
}

$(document).ready(function() {
    // ---------------- Max menu cate ---------------- 
    // -------- Hover menu -------- 
    $('#max-menu-cate').hover(function() {
        $('#mark').fadeIn(100);
    }, function() {
        $('#mark').fadeOut(100);
    });
    // -------- Lv2 -------- 
    calcCateSize();
    $('#max-menu-cate .lv1 > li.have-child').hover(function() {
        calcCateSize();
        $(this).find('.lv2').fadeIn(100);
    }, function() {
        $(this).find('.lv2').fadeOut(100);
    });
    // -------- Lv3 -------- 
    $('#max-menu-cate .lv2 > li.have-child').hover(function() {
        $(this).find('.lv3').fadeIn(100);
    }, function() {
        $(this).find('.lv3').fadeOut(100);
    });

    // ---------------- Min menu cate ---------------- 
    // Stick
    $("#nav-menu-cate").sticky({
        topSpacing: 0
    });
    // Toggle level cate
    $('#min-menu-cate li.have-child > a').click(function() {
        if (!$(this).parent().hasClass('expand')) {
            $(this).parent().addClass('expand');
        } else {
            $(this).parent().removeClass('expand');
        }
        $(this).parent().find('ul:first').slideToggle('fast');

        return false;
    });

    // ---------------- Init Format price ---------------- 
    formatPrice('.fm-price');
    $("#search").submit(function(){
	    if($('#title').val() == ''){
	    	swal({
                title: "Thông báo",
                text: "Chưa nhập từ cần tìm kiếm",
                type: "error",
                allowOutsideClick: true,
                confirmButtonText: "Cool",
                confirmButtonText: "Đồng ý",
                confirmButtonColor: "#01aef0",
            });
	    	$('#title').focus();
	    	return false;
	    }
	});
});


// ---------------- format price ---------------- 
function formatPrice(domElement) {
    $(domElement).each(function() {
        var price = parseInt($(this).html());
        if (price != 0) {
            var html = numeral(price).format('0,0');
            html = html + 'đ';
        } else {
            html = "0đ";
        }

        $(this).html(html);
    });
}



// Balance height cate lv2 and cate lv 3 with cate lv 1
function calcCateSize() {
    var lv1Width = $('#max-menu-cate .lv1').width();
    var lv1Height = $('#max-menu-cate .lv1').height() + 3; // +3 border bottom 
    $('#max-menu-cate .lv2').css({
        'width': lv1Width,
        'min-height': lv1Height,
    });
    $('#max-menu-cate .lv3').css({
        'width': lv1Width,
        'min-height': lv1Height,
    });
}

$(window).load(function() {

});
