$(document).ready(function(){
	// ---------------- Fix height product item ---------------- 
	// Limit text
	$('.product-item .desc').succinct({
        size: 120,
    });
	// Balance height
	balanceHeight('.product-item .info .desc');
});

// ---------------- Filter price ---------------- 
var slider = document.getElementById('slider-filter');
noUiSlider.create(slider, {
    start: [0, 5000000],
    connect: false,
    step: 500000,
    range: {
        'min': 0,
        'max': 5000000
    }
});

// Init var
var domLower = '#filter-price .price .lower';
var domUpper = '#filter-price .price .upper';
// Set init value
slider.noUiSlider.set([$(domLower).val(),$(domUpper).val()]);
// Change value when slide change
slider.noUiSlider.on('update', function( values, handle ) {
	if (!handle) {
		// Change lower value
		$('#filter-price .price .left span').html(values[handle]);
		formatPrice('#filter-price .price .left span');
		$(domLower).val(values[handle]);
	}else{
		// Change Upper value
		$('#filter-price .price .right span').html(values[handle]);
		formatPrice('#filter-price .price .right span');
		$(domUpper).val(values[handle]);	
	}
});