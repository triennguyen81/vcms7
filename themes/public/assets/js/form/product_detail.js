$(document).ready(function(){
    $("#qty").on("change", function() {
        this.value = Math.abs(parseInt(this.value, 10) || 1);
    });
	// ---------------- List image product ----------------
	$('#list-img-product').fotorama({
		nav : 'thumbs',
		width: '100%',
		fit : 'contain',
		minheight: '150',
		maxheight: '400',
        ratio: 4/3,
        thumbwidth : 80,
        thumbmargin :10,
        thumbborderwidth :2,
        allowfullscreen: true,
	});

    // ---------------- Product other ----------------
    $("#combo-product .list-item").owlCarousel({
        items:2,
        itemsDesktopSmall:[991,2],
        itemsTablet:[768,2],
        itemsMobile:[767,2],
        pagination:false,
        navigation:false,
        stopOnHover:true,
    });
    var comboField = $("#combo-product .list-item").data('owlCarousel');

    $('#combo-product .next').click(function(){
        comboField.next();
        return false;
    });

    $('#combo-product .prev').click(function(){
        comboField.prev();
        return false;
    });

    // ---------------- Countdown time ----------------
    if(!isNaN(new Date(time_gold))){
        $('#coutdown').countdown(time_gold, function(event) {
            //event.strftime('%D <div class="fm-price">300000</div> %H:%M:%S')
            $(this).find('.day span').html(event.strftime('%D'));
            $(this).find('.hour span').html(event.strftime('%H'));
            $(this).find('.minute span').html(event.strftime('%M'));
            $(this).find('.second span').html(event.strftime('%S'));
        }).on('finish.countdown', function(event) {
            window.location.reload();
        });
    }

	// ---------------- Product other ----------------
	$(".other-field .list-item").owlCarousel({
        items:3,
        itemsDesktopSmall:[991,3],
        itemsTablet:[768,2],
        itemsMobile:[767,1],
        pagination:false,
        navigation:false,
        stopOnHover:true,
    });
    var otherField = $(".other-field .list-item").data('owlCarousel');

    $('.other-field .next').click(function(){
        otherField.next();
        return false;
    });

    $('.other-field .prev').click(function(){
        otherField.prev();
        return false;
    });

    // ---------------- Fix height product item ---------------- 
	// Limit text
	$('.product-item .desc').succinct({
        size: 120,
    });
	// Balance height
	balanceHeight('.product-item .info .desc');
});