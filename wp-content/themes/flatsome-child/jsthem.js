jQuery(document).ready(function($) {

    $('.slider-for').slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      arrows: false,
      fade: true,
      asNavFor: '.slider-nav',
    	autoplay: true,
	responsive: [
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 800,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,

                }
            },
            {
                breakpoint:549,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
 			dots: true,
                }
            }        
	]

    });
    $('.slider-nav').slick({
        slidesToShow: 5,
        slidesToScroll: 1,
        asNavFor: '.slider-for',
        dots: false,
        arrows: false,
        focusOnSelect: true,
    });
  
      $('.list_video_home').slick({
        slidesToShow: 1,
         arrows: false,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 800,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 340,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                }
            }
        ]
    });
 
});
jQuery(document).ready(function($) {
    $('.owl-carousel').owlCarousel({
            dots: false,
            nav: false,
            items: 1,
            margin:30,
            autoplay:true,
            autoplayTimeout:3000, 
            smartSpeed:500,
            loop: true,
            navText:['<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>'],
            responsive:{
                640: {
                    items: 2,
                },
                768: {
                    items: 3,
                    center:true,
                }
            }
        });


});



