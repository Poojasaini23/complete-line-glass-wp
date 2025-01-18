jQuery(document).ready(function () {

    if (jQuery("#back-to-top").length) {
        var scrollTrigger = 100, // px
            backToTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("#back-to-top").addClass("show");
                } else {
                    jQuery("#back-to-top").removeClass("show");
                }
            };
        backToTop();
        jQuery(window).on("scroll", function () {
            backToTop();
        });
        jQuery("#back-to-top").on("click", function (e) {
            e.preventDefault();
            jQuery("html,body").animate({
                scrollTop: 0,
            },
                700
            );
        }); 
    }

    if (jQuery("header").length) {
        var scrollTrigger = 100, // px
            activeTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("header").addClass("active");
                } else {
                    jQuery("header").removeClass("active");
                }
            };
        activeTop();
        jQuery(window).on("scroll", function () {
            activeTop();
        });
    }

    jQuery(".header-slider").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        fade: true,
        dots: false,
        autoplay: true,
        infinite: true,
        arrows: false,
        autoplaySpeed: 2000,
    });

    jQuery(".testimonial-section-repeater").slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        dots: false,
        autoplay: true,
        infinite: true,
        arrows: false,
        autoplaySpeed: 2000,
        centerMode: true,
        centerPadding: '50px',
        responsive: [
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }
            },
              {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    centerMode: false
                }
            }
        ],
    });
    
    
    
     jQuery('.Projects-section-for').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        fade: true,
        adaptiveHeight: true,
        asNavFor: '.Projects-section-nav',
        prevArrow: '<div class="slick-nav prev-arrow"><i></i><svg><use xlink:href="#circle"></svg></div>',
        nextArrow: '<div class="slick-nav next-arrow"><i></i><svg><use xlink:href="#circle"></svg></div>',
    });
    
    jQuery('.Projects-section-nav').slick({
        slidesToShow: 9,
        slidesToScroll: 1,
        asNavFor: '.Projects-section-for',
        dots: false,
        focusOnSelect: true,
        arrows: false,
        infinite: true,
        responsive: [
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 7,
                },
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 5,
                    slidesToScroll: 1,
                    infinite: true,
                },
            },

            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    infinite: true,
                },
            },
        ],
    });
    
    
    
    

});