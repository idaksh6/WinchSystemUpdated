// This is all you.
import Splide from '@splidejs/splide';
import $ from 'jquery';

window.Splide = Splide;
window.$ = $;

$(document).ready(function () {
    $('#open-nav').on('click', function () {
        $('#mobile-nav').addClass('-translate-x-full');
        $('#close-nav').removeClass('hidden');
    });
    $('#close-nav').on('click', function () {
        $('#mobile-nav').removeClass('-translate-x-full');
        $('#close-nav').addClass('hidden');
    });
});

$(document).on("scroll", function () {
    if ($(document).scrollTop() > 100) {
        $(".nav-link").removeClass('py-5 px-4').addClass('py-3 px-3');
        $(".nav-search").removeClass('py-2');
    } else {
        $(".nav-link").removeClass('py-3 px-3').addClass('py-5 px-4');
        $(".nav-search").addClass('py-2');
    }
});

$(document).ready(function () {
    $(window).scroll(function () {
        $('.fade-in').each(function (i) {

            var bottom_of_element = $(this).offset().top + 150;
            var bottom_of_window = $(window).scrollTop() + $(window).height();

            if (bottom_of_window > bottom_of_element) {
                $(this).animate({'opacity': '1'}, 500);
            }

        });
    });
});

$(window).on("load", function () {
    $(window).scroll(function () {
        var windowBottom = $(this).scrollTop() + $(this).innerHeight();
        $(".fade-in-out").each(function () {
            var objectBottom = $(this).offset().top + $(this).outerHeight();

            if (objectBottom < windowBottom) {
                if ($(this).css("opacity") === 0) {
                    $(this).fadeTo(500, 1);
                }
            } else {
                if ($(this).css("opacity") === 1) {
                    $(this).fadeTo(500, 0);
                }
            }
        });
    }).scroll();
});
