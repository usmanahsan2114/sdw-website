(function ($) {
    "use strict";

    const $documentOn = $(document);
    const $windowOn = $(window);

    $documentOn.ready(function () {

        /* ================================
         Mobile Menu Js Start
      ================================ */

        $('#mobile-menu').meanmenu({
            meanMenuContainer: '.mobile-menu',
            meanScreenWidth: "1199",
            meanExpand: ['<i class="far fa-plus"></i>'],
        });

        /* ================================
          Sidebar Toggle Js Start
       ================================ */

        $(".offcanvas__close,.offcanvas__overlay").on("click", function () {
            $(".offcanvas__info").removeClass("info-open");
            $(".offcanvas__overlay").removeClass("overlay-open");
        });
        $(".sidebar__toggle").on("click", function () {
            $(".offcanvas__info").addClass("info-open");
            $(".offcanvas__overlay").addClass("overlay-open");
        });

        /* ================================
        Body Overlay Js Start
     ================================ */

        $(".body-overlay").on("click", function () {
            $(".offcanvas__area").removeClass("offcanvas-opened");
            $(".df-search-area").removeClass("opened");
            $(".body-overlay").removeClass("opened");
        });

        /* ================================
         Sticky Header Js Start
      ================================ */

        $windowOn.on("scroll", function () {
            if ($(this).scrollTop() > 250) {
                $("#header-sticky").addClass("sticky");
            } else {
                $("#header-sticky").removeClass("sticky");
            }
        });

        /* ================================
        Video & Image Popup Js Start
     ================================ */

        $(".img-popup").magnificPopup({
            type: "image",
            gallery: {
                enabled: true,
            },
        });

        $(".video-popup").magnificPopup({
            type: "iframe",
            callbacks: {},
        });

        /* ================================
         Counterup Js Start
      ================================ */

        $(".gt-count").counterUp({
            delay: 15,
            time: 4000,
        });

        /* ================================
         Wow Animation Js Start
      ================================ */

        // Register ScrollTrigger
        gsap.registerPlugin(ScrollTrigger);

        // Animate elements with .wow class
        const wowElements = document.querySelectorAll('.wow');
        wowElements.forEach((element) => {
            // Get animation class (e.g., fadeInUp, fadeInDown)
            const animationClass = Array.from(element.classList).find(cls => cls.startsWith('fadeIn') || cls.startsWith('slideIn') || cls.startsWith('zoomIn') || cls.startsWith('bounceIn'));

            // Default animation if no specific class found
            let animationProps = { opacity: 0, y: 50 };

            if (animationClass) {
                if (animationClass.includes('Up')) animationProps = { opacity: 0, y: 50 };
                else if (animationClass.includes('Down')) animationProps = { opacity: 0, y: -50 };
                else if (animationClass.includes('Left')) animationProps = { opacity: 0, x: -50 };
                else if (animationClass.includes('Right')) animationProps = { opacity: 0, x: 50 };
                else if (animationClass.includes('zoom')) animationProps = { opacity: 0, scale: 0.8 };
            }

            // Get delay and duration from data attributes
            const delay = element.getAttribute('data-wow-delay') ? parseFloat(element.getAttribute('data-wow-delay')) : 0;
            const duration = element.getAttribute('data-wow-duration') ? parseFloat(element.getAttribute('data-wow-duration')) : 1;

            gsap.fromTo(element,
                animationProps,
                {
                    opacity: 1,
                    x: 0,
                    y: 0,
                    scale: 1,
                    duration: duration,
                    delay: delay,
                    ease: "power2.out",
                    scrollTrigger: {
                        trigger: element,
                        start: "top 85%", // Trigger when top of element hits 85% of viewport height
                        toggleActions: "play none none reverse"
                    }
                }
            );
        });

        // Handle Splitting Text Animations (.splt-txt)
        // These rely on the 'animated' class to trigger CSS animations on .char elements
        const splitTextElements = document.querySelectorAll('.splt-txt');
        splitTextElements.forEach((element) => {
            ScrollTrigger.create({
                trigger: element,
                start: "top 85%",
                onEnter: () => element.classList.add('animated'),
                // Optional: remove class when scrolling back up to replay animation
                // onLeaveBack: () => element.classList.remove('animated')
            });
        });

        /* ================================
         Nice Select Js Start
      ================================ */

        if ($('.single-select').length) {
            $('.single-select').niceSelect();
        }

        //>> Hero-1 Slider Start <<//
        const sliderActive2 = ".hero-slider";
        const sliderInit2 = new Swiper(sliderActive2, {
            loop: true,
            slidesPerView: 1,
            effect: "fade",
            speed: 3000,
            autoplay: {
                delay: 7000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".array-prev",
                prevEl: ".array-next",
            },
        });

        function animated_swiper(selector, init) {
            const animated = function animated() {
                $(selector + " [data-animation]").each(function () {
                    let anim = $(this).data("animation");
                    let delay = $(this).data("delay");
                    let duration = $(this).data("duration");
                    $(this)
                        .removeClass("anim" + anim)
                        .addClass(anim + " animated")
                        .css({
                            webkitAnimationDelay: delay,
                            animationDelay: delay,
                            webkitAnimationDuration: duration,
                            animationDuration: duration,
                        })
                        .one("animationend", function () {
                            $(this).removeClass(anim + " animated");
                        });
                });
            };
            animated();
            init.on("slideChange", function () {
                $(sliderActive2 + " [data-animation]").removeClass("animated");
            });
            init.on("slideChange", animated);
        }
        animated_swiper(sliderActive2, sliderInit2);
        //>> Banner Animation <<//

        /* ================================
         Magnetic Button Effect Js Start
      ================================ */

        const magneticButtons = document.querySelectorAll('.gt-theme-btn, .gt-theme-btn-2, .video-btn');

        magneticButtons.forEach((btn) => {
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;

                gsap.to(btn, {
                    duration: 0.3,
                    x: x * 0.3,
                    y: y * 0.3,
                    ease: "power2.out"
                });

                // Move inner text/icon slightly more for depth effect
                const innerSpan = btn.querySelector('span');
                if (innerSpan) {
                    gsap.to(innerSpan, {
                        duration: 0.3,
                        x: x * 0.2,
                        y: y * 0.2,
                        ease: "power2.out"
                    });
                }
            });

            btn.addEventListener('mouseleave', () => {
                gsap.to(btn, {
                    duration: 0.5,
                    x: 0,
                    y: 0,
                    ease: "elastic.out(1, 0.3)"
                });

                const innerSpan = btn.querySelector('span');
                if (innerSpan) {
                    gsap.to(innerSpan, {
                        duration: 0.5,
                        x: 0,
                        y: 0,
                        ease: "elastic.out(1, 0.3)"
                    });
                }
            });
        });

        /* ================================
           3D Tilt Effect Js Start
        ================================ */
        const tiltElements = document.querySelectorAll('.gt-xriders-item, .gt-team-image-4');

        tiltElements.forEach((element) => {
            element.addEventListener('mousemove', (e) => {
                const rect = element.getBoundingClientRect();
                const x = e.clientX - rect.left; // x position within the element.
                const y = e.clientY - rect.top;  // y position within the element.

                const centerX = rect.width / 2;
                const centerY = rect.height / 2;

                const rotateX = ((y - centerY) / centerY) * -10; // Max rotation 10deg
                const rotateY = ((x - centerX) / centerX) * 10;

                gsap.to(element, {
                    duration: 0.5,
                    rotateX: rotateX,
                    rotateY: rotateY,
                    transformPerspective: 1000,
                    ease: "power2.out"
                });
            });

            element.addEventListener('mouseleave', () => {
                gsap.to(element, {
                    duration: 0.5,
                    rotateX: 0,
                    rotateY: 0,
                    ease: "power2.out"
                });
            });
        });

        /* ================================
          Brand Slider Js Start
       ================================ */

        if ($('.gt-brand-slider').length > 0) {
            const gtBrandSlider = new Swiper(".gt-brand-slider", {
                slidesPerView: 'auto',
                spaceBetween: 100,
                freemode: true,
                centeredSlides: true,
                loop: true,
                speed: 4000,
                allowTouchMove: false,
                autoplay: {
                    delay: 1,
                    disableOnInteraction: true,
                },
            });
        }

        if ($('.brand-slider-3').length > 0) {
            const brandSlider3 = new Swiper(".brand-slider-3", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                centeredSlides: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
                breakpoints: {
                    1199: {
                        slidesPerView: 7,
                    },
                    991: {
                        slidesPerView: 5,
                    },
                    767: {
                        slidesPerView: 4,
                    },
                    575: {
                        slidesPerView: 3,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }


        /* ================================
            Instagram Slider Js Start
         ================================ */

        if ($('.gt-instagram-slider').length > 0) {
            const gtInstagramSlider = new Swiper(".gt-instagram-slider", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                centeredSlides: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },

                breakpoints: {
                    1199: {
                        slidesPerView: 5,
                    },
                    991: {
                        slidesPerView: 4,
                    },
                    767: {
                        slidesPerView: 3,
                    },
                    575: {
                        slidesPerView: 2,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }

        if ($('.gt-instagram-slider-2').length > 0) {
            const gtInstagramSlider2 = new Swiper(".gt-instagram-slider-2", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },

                breakpoints: {
                    1399: {
                        slidesPerView: 6,
                    },
                    1199: {
                        slidesPerView: 5,
                    },
                    991: {
                        slidesPerView: 4,
                    },
                    767: {
                        slidesPerView: 3,
                    },
                    575: {
                        slidesPerView: 2,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }

        if ($('.gt-instagram-slider-3').length > 0) {
            const gtInstagramSlider3 = new Swiper(".gt-instagram-slider-3", {
                spaceBetween: 10,
                speed: 1300,
                loop: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },

                breakpoints: {
                    1399: {
                        slidesPerView: 7,
                    },
                    1199: {
                        slidesPerView: 6,
                    },
                    991: {
                        slidesPerView: 5,
                    },
                    767: {
                        slidesPerView: 4,
                    },
                    575: {
                        slidesPerView: 3,
                    },
                    400: {
                        slidesPerView: 2,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }

        /* ================================
            Testimonial Sliders Js Start
         ================================ */

        if ($('.gt-testimonial-slider-thumb').length > 0 && $('.gt-testimonial-content-slider').length > 0) {

            // First, initialize the thumbnail swiper
            const gtTestimonialSliderThumb = new Swiper(".gt-testimonial-slider-thumb", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                centeredSlides: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                // slidesPerView: 7,
                breakpoints: {
                    575: { slidesPerView: 7 },
                    0: { slidesPerView: 1 },
                },
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
            });

            // Then, initialize the main content swiper and link the thumbnails
            const gtTestimonialContentSlider = new Swiper(".gt-testimonial-content-slider", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                centeredSlides: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                slidesPerView: 1,
                thumbs: {
                    swiper: gtTestimonialSliderThumb,
                },
                breakpoints: {
                    1199: { slidesPerView: 3 },
                    991: { slidesPerView: 2 },
                    767: { slidesPerView: 2 },
                    575: { slidesPerView: 1 },
                    0: { slidesPerView: 1 },
                },
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
            });
        }

        if ($('.gt-testimonial-slider-thumb2').length > 0 && $('.gt-testimonial-content-slider2').length > 0) {

            // First, initialize the thumbnail swiper
            const gtTestimonialSliderThumb2 = new Swiper(".gt-testimonial-slider-thumb2", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                centeredSlides: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                // slidesPerView: 7,
                breakpoints: {
                    575: { slidesPerView: 7 },
                    0: { slidesPerView: 1 },
                },
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
            });

            // Then, initialize the main content swiper and link the thumbnails
            const gtTestimonialContentSlider2 = new Swiper(".gt-testimonial-content-slider2", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                centeredSlides: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                slidesPerView: 1,
                thumbs: {
                    swiper: gtTestimonialSliderThumb2,
                },
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
            });
        }

        if ($('.gt-testimonial-slider-2').length > 0) {
            const gtTestimonialSlider2 = new Swiper(".gt-testimonial-slider-2", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },

                navigation: {
                    prevEl: ".array-next",
                },
                pagination: {
                    el: ".dot",
                    clickable: true,
                },

                breakpoints: {
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 1,
                    },
                    575: {
                        slidesPerView: 1,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }

        if ($('.gt-testimonial-slider-3').length > 0) {
            const gttestimonialslider3 = new Swiper(".gt-testimonial-slider-3", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    1199: {
                        slidesPerView: 2,
                    },
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 1,
                    },
                    575: {
                        slidesPerView: 1,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }

        if ($('.gt-rental-slider').length > 0) {
            const gtRentalSlider = new Swiper(".gt-rental-slider", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
                breakpoints: {
                    1199: {
                        slidesPerView: 3,
                    },
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 1,
                    },
                    575: {
                        slidesPerView: 1,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }

        /* ================================
          Shop Slider Js Start
       ================================ */

        if ($('.gt-shop-slider').length > 0) {
            const gtShopSlider = new Swiper(".gt-shop-slider", {
                spaceBetween: 30,
                speed: 1300,
                loop: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                navigation: {
                    nextEl: ".array-prev",
                    prevEl: ".array-next",
                },
                breakpoints: {
                    1199: {
                        slidesPerView: 3,
                    },
                    991: {
                        slidesPerView: 2,
                    },
                    767: {
                        slidesPerView: 1,
                    },
                    575: {
                        slidesPerView: 1,
                    },
                    0: {
                        slidesPerView: 1,
                    },
                },
            });
        }

        /* ================================
           Box Slider Js Start
        ================================ */

        if ($('.box-slider').length > 0) {
            const boxSlider = new Swiper(".box-slider", {
                loop: true,
                slidesPerView: 'auto',
                speed: 19000,
                freeMode: true,
                spaceBetween: 470,
                centeredSlides: true,
                autoplay: {
                    delay: 0,
                    disableOnInteraction: false,
                },
            });
        }

        /* ================================
           Dynamic Image Switch Js Start
        ================================ */

        // Image src and class add js area start here ***
        $(document).on("mouseenter", ".changeImage2", function () {
            let newImage = $(this).data("image");
            let fadeDuration = 200;

            $("#myImage2").fadeOut(fadeDuration, function () {
                $("#myImage2").attr("src", newImage);
                $("#myImage2").fadeIn(fadeDuration);
            });

            $(this).addClass("clicked");
            $(".changeImage2").not(this).removeClass("clicked");
        });
        // Image src and class add js area end here ***

        /* ================================
            Countdown Timer Js Start
         ================================ */

        (function () {
            const targetDate = new Date("2025-09-20T00:00:00").getTime();

            const countdownInterval = setInterval(() => {
                const currentDate = Date.now();
                const remainingTime = targetDate - currentDate;

                if (remainingTime <= 0) {
                    clearInterval(countdownInterval);
                    $("#countdown-container").text("Countdown has ended!");
                    return;
                }

                const days = Math.floor(remainingTime / (1000 * 60 * 60 * 24));
                const hours = Math.floor((remainingTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((remainingTime % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((remainingTime % (1000 * 60)) / 1000);

                $("#day").text(days.toString().padStart(2, "0"));
                $("#hour").text(hours.toString().padStart(2, "0"));
                $("#min").text(minutes.toString().padStart(2, "0"));
                $("#sec").text(seconds.toString().padStart(2, "0"));
            }, 1000);
        })();

        /* ================================
          Team Hover Interaction Js Start
       ================================ */

        const contentBoxes = document.querySelectorAll('.gt-content-box');
        const teamBoxes = document.querySelectorAll('.gt-team-box-items');

        contentBoxes.forEach((contentBox, index) => {
            const teamBox = teamBoxes[index];

            const addHover = () => {
                teamBox.classList.add('hovered');
            };

            const removeHover = (e) => {
                // If moving to contentBox or teamBox, do not remove
                const toElement = e.relatedTarget;
                if (contentBox.contains(toElement) || teamBox.contains(toElement)) {
                    return;
                }
                teamBox.classList.remove('hovered');
            };

            // Add event listeners to both content and team boxes
            contentBox.addEventListener('mouseenter', addHover);
            contentBox.addEventListener('mouseleave', removeHover);

            teamBox.addEventListener('mouseenter', addHover);
            teamBox.addEventListener('mouseleave', removeHover);
        });


        /* ================================
            Progress Bar Animation Js Start
         ================================ */

        $('.gt-progress-bar').waypoint(function () {
            $('.gt-progress-bar').css({
                animation: "animate-positive 2.6s",
                opacity: "1"
            });
        }, { offset: '75%' });

        /* ================================
            Custom Accordion Js Start
         ================================ */

        $(".accordion-single .header-area").on("click", function () {
            if ($(this).closest(".accordion-single").hasClass("active")) {
                $(this).closest(".accordion-single").removeClass("active");
                $(this).next(".content-area").slideUp();
            } else {
                $(".accordion-single").removeClass("active");
                $(this).closest(".accordion-single").addClass("active");
                $(".content-area").not($(this).next(".content-area")).slideUp();
                $(this).next(".content-area").slideToggle();
            }
        });

        /* ================================
            Quantity Increment/Decrement Js Start
        ================================ */
        const quantityButtons = document.querySelectorAll(".quantityIncrement, .quantityDecrement");
        if (quantityButtons.length) {
            quantityButtons.forEach((button) => {
                button.addEventListener("click", function () {
                    const input = button.parentElement.querySelector("input");
                    let value = parseInt(input.value, 10) || 0;

                    if (button.classList.contains("quantityIncrement")) {
                        input.value = value + 1;
                    } else if (button.classList.contains("quantityDecrement") && value > 1) {
                        input.value = value - 1;
                    }
                });
            });
        }


        /* ================================
          Payment Method Update Js Start
       ================================ */

        function updatePaymentMethod() {
            let paymentMethod = $("input[name='pay-method']:checked").val();
            $(".payment").html(paymentMethod);
        }

        // Initial load
        updatePaymentMethod();

        // On click of radio option
        $(".checkout-radio-single input[name='pay-method']").on("change", function () {
            updatePaymentMethod();
        });

        /* ================================
          Additional Quantity Controls Js Start
       ================================ */

        const inputs = document.querySelectorAll('#qty, #qty2, #qty3');
        const btnminus = document.querySelectorAll('.qtyminus');
        const btnplus = document.querySelectorAll('.qtyplus');

        if (inputs.length > 0 && btnminus.length > 0 && btnplus.length > 0) {

            inputs.forEach(function (input, index) {
                const min = Number(input.getAttribute('min'));
                const max = Number(input.getAttribute('max'));
                const step = Number(input.getAttribute('step'));

                function qtyminus(e) {
                    const current = Number(input.value);
                    const newval = (current - step);
                    if (newval < min) {
                        newval = min;
                    } else if (newval > max) {
                        newval = max;
                    }
                    input.value = Number(newval);
                    e.preventDefault();
                }

                function qtyplus(e) {
                    const current = Number(input.value);
                    const newval = (current + step);
                    if (newval > max) newval = max;
                    input.value = Number(newval);
                    e.preventDefault();
                }

                btnminus[index].addEventListener('click', qtyminus);
                btnplus[index].addEventListener('click', qtyplus);
            });
        }


        /* ================================
          Mouse Cursor Animation Js Start
       ================================ */

        if ($(".mouseCursor").length > 0) {
            function itCursor() {
                var myCursor = jQuery(".mouseCursor");
                if (myCursor.length) {
                    if ($("body")) {
                        const e = document.querySelector(".cursor-inner"),
                            t = document.querySelector(".cursor-outer");
                        let n,
                            i = 0,
                            o = !1;
                        (window.onmousemove = function (s) {
                            o ||
                                (t.style.transform =
                                    "translate(" + s.clientX + "px, " + s.clientY + "px)"),
                                (e.style.transform =
                                    "translate(" + s.clientX + "px, " + s.clientY + "px)"),
                                (n = s.clientY),
                                (i = s.clientX);
                        }),
                            $("body").on(
                                "mouseenter",
                                "button, a, .cursor-pointer",
                                function () {
                                    e.classList.add("cursor-hover"),
                                        t.classList.add("cursor-hover");
                                }
                            ),
                            $("body").on(
                                "mouseleave",
                                "button, a, .cursor-pointer",
                                function () {
                                    ($(this).is("a", "button") &&
                                        $(this).closest(".cursor-pointer").length) ||
                                        (e.classList.remove("cursor-hover"),
                                            t.classList.remove("cursor-hover"));
                                }
                            ),
                            (e.style.visibility = "visible"),
                            (t.style.visibility = "visible");
                    }
                }
            }
            itCursor();
        }

        /* ================================
           Search Popup Toggle Js Start
        ================================ */

        if ($(".search-toggler").length) {
            $(".search-toggler").on("click", function (e) {
                e.preventDefault();
                $(".search-popup").toggleClass("active");
                $("body").toggleClass("locked");
            });
        }

        /* ================================
           Color Picker Start
        ================================ */
        //>>  <<//
        document.querySelectorAll('input[type="color"][data-var]').forEach((picker) => {
            picker.addEventListener('input', function () {
                const targetVar = this.getAttribute('data-var');
                const selectedColor = this.value;

                if (targetVar) {
                    document.documentElement.style.setProperty(targetVar, selectedColor);
                }
            });
        });

        /* ================================
            Back To Top Button Js Start
         ================================ */

        $windowOn.on('scroll', function () {
            if ($(this).scrollTop() > 20) {
                $("#gt-back-top").addClass("show");
            } else {
                $("#gt-back-top").removeClass("show");
            }
        });

        $documentOn.on('click', '#gt-back-top', function () {
            $('html, body').animate({ scrollTop: 0 }, 800);
            return false;
        });


        /* ================================
          Preloader Start
       ================================ */
        function initPreloader() {
            const bike = document.querySelector('.bike');
            const preloader = document.getElementById('preloader');
            const mainContent = document.getElementById('main-content');

            // Animate bike after 0.3s
            setTimeout(() => {
                if (bike) bike.classList.add('animate');
            }, 300);

            // Hide preloader and show main content after 2s
            setTimeout(() => {
                if (preloader) preloader.style.display = 'none';
                if (mainContent) mainContent.style.display = 'block';
            }, 500);
        }

        // Run after small delay to ensure elements exist
        setTimeout(initPreloader, 10);

        // Observe all elements with scroll-in animations
        const animatedElements = document.querySelectorAll(
            ".scroll-in-left, .scroll-in-right, .gt-cta-image"
        );

        // Create a single intersection observer instance
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    // Toggle 'in-view' class based on intersection state
                    entry.target.classList.toggle("in-view", entry.isIntersecting);
                });
            },
            {
                threshold: 0.5, // Trigger when 50% visible
            }
        );

        // Observe each element
        animatedElements.forEach((el) => observer.observe(el));


    }); // End Document Ready Function

    /* ================================
         Price Range Slider Js Start
         ================================ */
    document.addEventListener("DOMContentLoaded", function () {
        const minSlider = document.getElementById("min-slider");
        const maxSlider = document.getElementById("max-slider");
        const amount = document.getElementById("amount");

        // Exit early if essential elements are missing
        if (!minSlider || !maxSlider || !amount) return;

        function updateAmount() {
            let minValue = parseInt(minSlider.value, 10);
            let maxValue = parseInt(maxSlider.value, 10);

            // Swap values if min is greater than max
            if (minValue > maxValue) {
                [minValue, maxValue] = [maxValue, minValue];
                minSlider.value = minValue;
                maxSlider.value = maxValue;
            }

            // Update amount input
            amount.value = `$${minValue} - $${maxValue}`;

            // Calculate percentages for gradient
            const minPercent = ((minValue - minSlider.min) / (minSlider.max - minSlider.min)) * 100;
            const maxPercent = ((maxValue - maxSlider.min) / (maxSlider.max - maxSlider.min)) * 100;

            const trackStyle = `linear-gradient(to right, #1D1D1D ${minPercent}%, #18bed2 ${minPercent}%, #18bed2 ${maxPercent}%, #1D1D1D ${maxPercent}%)`;

            minSlider.style.background = trackStyle;
            maxSlider.style.background = trackStyle;
        }

        // Initialize on page load
        updateAmount();

        // Add event listeners
        minSlider.addEventListener("input", updateAmount);
        maxSlider.addEventListener("input", updateAmount);
    });



})(jQuery); // End jQuery