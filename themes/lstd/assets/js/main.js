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
$(window).load(function() {

});
