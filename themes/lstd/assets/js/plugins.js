// Avoid `console` errors in browsers that lack a console.
(function() {
    var method;
    var noop = function() {};
    var methods = [
        'assert', 'clear', 'count', 'debug', 'dir', 'dirxml', 'error',
        'exception', 'group', 'groupCollapsed', 'groupEnd', 'info', 'log',
        'markTimeline', 'profile', 'profileEnd', 'table', 'time', 'timeEnd',
        'timeStamp', 'trace', 'warn'
    ];
    var length = methods.length;
    var console = (window.console = window.console || {});

    while (length--) {
        method = methods[length];

        // Only stub undefined methods.
        if (!console[method]) {
            console[method] = noop;
        }
    }
}());

// Place any jQuery/helper plugins in here.
/*function activemenu() {
    if (typeof(urlcate) == 'undefined') urlcate = document.location.href;
    $('.menu ul li a ').each(function() {
        if (this.href == urlcate)
            $(this).addClass("active");
    })

    $('.menu ul li a').click(function() {
        $('.menu ul li a').each(function() {
            $(this).removeClass('active');
        });
        $(this).addClass('active');
    });
}

$(document).ready(function() {
    activemenu();
});*/
