
	    $(document).ready(function() {

	      var owl = $("#owl-demo1");

	      owl.owlCarousel({

	      items : 3, //10 items above 1000px browser width
	      itemsDesktop : [1000,2], //5 items between 1000px and 901px
	      itemsDesktopSmall : [900,2], // 3 items betweem 900px and 601px
	      itemsTablet: [600,1], //2 items between 600 and 0;
	      itemsMobile : false, // itemsMobile disabled - inherit from itemsTablet option
	      autoPlay : 5000,
	      stopOnHover: true
	      });

	      // Custom Navigation Events
	      $(".next1").click(function(){
	        owl.trigger('owl.next');
	      })
	      $(".prev1").click(function(){
	        owl.trigger('owl.prev');
	      })
	    });
	    