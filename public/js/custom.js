$(document).ready(function () {
    $('.flexslider').flexslider({
        animation: 'fade',
        controlNav: false,
        slideshowSpeed: 10000, // Set as needed
        animationSpeed: 600, // Set as needed
        start: function (slider) {
            $('body').removeClass('loading');
        }
    });

    $('.exp-boxes').on('mouseenter', function () {
        //$('.content-hover-show').children('.exp-captions').fadeOut();
   const bgImage = $(this).data('image');
        const expContent = $(this).find('a').children(' .exp-captions').html();
        $('.content-hover-show').css('background-image', 'url(' + bgImage + ')');
        $('.content-hover-show .exp-captions').html(expContent).show();

    });




    const expertiseSlider = $(".expertise-carousel");
    expertiseSlider
        .slick({
            dots: true,
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,

        });





    // var $progressBar = $('.progress-scroll');

    // slider.on('beforeChange', function (event, slick, currentSlide, nextSlide) {
    //     var calc = ((nextSlide) / (slick.slideCount - 1)) * 100;

    //     $progressBar
    //         .css('background-size', calc + '% 100%')
    //         .attr('aria-valuenow', calc);

    // });

    if ($('.brand-logos-scroll').length > 0) {
        new SimpleBar(document.querySelector('.brand-logos-scroll'), { autoHide: false });
        //new SimpleBar(document.querySelector('.blog-carousel'), { autoHide: false });
    }


    if ($('.brand-logos-scroll-2').length > 0) {
        new SimpleBar(document.querySelector('.brand-logos-scroll-2'), { autoHide: false });
    }


    if ($('.blog-home').length > 0) {
        new SimpleBar(document.querySelector('.blog-home'), { autoHide: false });
    }

    const ma_carousel = $(".ma-carousel");
    ma_carousel
        .slick({
            dots: false,
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            vertical: true,
            verticalSwiping: true,
            autoplay: true,
            autoplaySpeed: 3000,
            pauseOnHover: false,
            adaptiveHeight: true,
            // rows: 2,
            // slidesPerRow: 1,

            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        infinite: false,
                        slidesToShow: 3,
                    }

                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: $('.ma-carousel').children().length,
                        slidesToScroll: 1,
                    }
                },
            ],
        });
    const value_carousel = $(".our-values-carousel");
    value_carousel
        .slick({
            dots: false,
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            vertical: true,
            verticalSwiping: true,
            autoplay: true,
            autoplaySpeed: 3000,
            pauseOnHover: false,
            adaptiveHeight: true,
            // rows: 2,
            // slidesPerRow: 1,
            responsive: [
                {
                    breakpoint: 1024,
                    settings: {
                        infinite: false,
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: $('.our-values-carousel').children().length,
                        slidesToScroll: 1,
                    }
                },
            ],
        });

    const MediaCarouselInner = $(".media-carousel-inner");
    MediaCarouselInner
        .slick({
            dots: false,
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1280,
                    settings: {
                        slidesToShow: 1
                    }
                },
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 1
                    }
                },
                {
                    breakpoint: 991,
                    settings: {
                        slidesToShow: 1
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                },
                {
                    breakpoint: 640,
                    settings: {
                        slidesToShow: 1
                    }
                },

            ],
        });
    const blogCarouselInner = $(".blog-carousel-inner");
    blogCarouselInner
        .slick({
            dots: false,
            infinite: true,
            slidesToShow: 3,
            slidesToScroll: 1,
            arrows: true,
            responsive: [
                {
                    breakpoint: 1280,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 991,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 640,
                    settings: {
                        slidesToShow: 1
                    }
                },

            ],
        });


    $('.timeline-carousel-years').slick({
        slidesToShow: 4.8,
        slidesToScroll: 1,
        asNavFor: '.timeline-carousel',
        centerMode: true,
        accessibility: true,
        variableWidth: false,
        initialSlide: 0,
        focusOnSelect: true,
        infinite: false,
        dots: false,
        arrows: false,
  responsive: [
            {
                breakpoint: 768,
                settings: {
	 				slidesToShow: 1,
                    dots: false,
                    fade: false,
                }
            },
        ],
    });

    $('.timeline-carousel').slick({
        arrows: false,
        fade: true,
        autoplay: false,
        dots: false,
        speed: 800,
        asNavFor: '.timeline-carousel-years',
        responsive: [
            {
                breakpoint: 768,
                settings: {
                    dots: false,
                    fade: false,
                }
            },
        ],
        customPaging: function (slider, i) {
            var thumb = $(slider.$slides[i]).find('.year-for-tumbs');
            return thumb;
        }
    });
    $('.timeline-carousel').on('beforeChange', function (event, slick, currentSlide, nextSlide) {

        $('.timeline-caption').addClass('remove-anim');
        setTimeout(() => {
            $(".timeline-caption").removeClass('anim');
        }, 500);
    });
    $('.timeline-carousel').on('afterChange', function (event, slick, direction) {
        $('.slick-active .timeline-caption').addClass('anim');
        setTimeout(() => {
            $('.timeline-caption').removeClass('remove-anim');
        }, 500);
    });
    if ($('.slick-slide').hasClass('slick-active')) {
        $('.timeline-caption').addClass('anim');
        //$('.timeline-caption').removeClass('remove-anim');
    } else {
        $(".timeline-caption").removeClass('anim');
        //$('.timeline-caption').addClass('remove-anim');
    }

});
var scrollSpy = new bootstrap.ScrollSpy(document.body, {
    target: '#navbar-example'
})
// const lenis = new Lenis()
// lenis.on('scroll', (e) => {
//     console.log(e)
// })
// function raf(time) {
//     lenis.raf(time)
//     requestAnimationFrame(raf)
// }
// requestAnimationFrame(raf)

new WOW().init();



$(window).scroll(function () {
    var scroll = $(window).scrollTop();
    if (scroll >= 60) {
        $('body').addClass("bg-header");
    } else {
        $('body').removeClass("bg-header");
    }
});

