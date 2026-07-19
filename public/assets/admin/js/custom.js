(function ($) {
    "use strict";

    /*===========================================================================
     *
     *  FULL SCREEN TOGGLE BUTTON
     *
     *============================================================================*/
    $("#fullscreen-button").on("click", function toggleFullScreen() {
        if (
            (document.fullScreenElement !== undefined &&
                document.fullScreenElement === null) ||
            (document.msFullscreenElement !== undefined &&
                document.msFullscreenElement === null) ||
            (document.mozFullScreen !== undefined && !document.mozFullScreen) ||
            (document.webkitIsFullScreen !== undefined &&
                !document.webkitIsFullScreen)
        ) {
            $("#fullscreen-icon").removeClass("fa-expand");
            $("#fullscreen-icon").addClass("fa-compress");
            if (document.documentElement.requestFullScreen) {
                document.documentElement.requestFullScreen();
            } else if (document.documentElement.mozRequestFullScreen) {
                document.documentElement.mozRequestFullScreen();
            } else if (document.documentElement.webkitRequestFullScreen) {
                document.documentElement.webkitRequestFullScreen(
                    Element.ALLOW_KEYBOARD_INPUT
                );
            } else if (document.documentElement.msRequestFullscreen) {
                document.documentElement.msRequestFullscreen();
            }
        } else {
            $("#fullscreen-icon").addClass("fa-expand");
            $("#fullscreen-icon").removeClass("fa-compress");
            if (document.cancelFullScreen) {
                document.cancelFullScreen();
            } else if (document.mozCancelFullScreen) {
                document.mozCancelFullScreen();
            } else if (document.webkitCancelFullScreen) {
                document.webkitCancelFullScreen();
            } else if (document.msExitFullscreen) {
                document.msExitFullscreen();
            }
        }
    });

    /*===========================================================================
     *
     *  PAGE LOADING EFFECT
     *
     *============================================================================*/
    $(window).on("load", function (e) {
        $("#preloader").delay(0).fadeOut("slow");
    });

    /*===========================================================================
     *
     *  SCROLL TO TOP BUTTON
     *
     *============================================================================*/
    $(window).on("scroll", function (e) {
        if ($(this).scrollTop() > 0) {
            $("#back-to-top").fadeIn("slow");
        } else {
            $("#back-to-top").fadeOut("slow");
        }
    });
    $("#back-to-top").on("click", function (e) {
        $("html,body").animate({ scrollTop: 0 }, "fast");
    });

    /*===========================================================================
     *
     *  GLOBAL SEARCH
     *
     *============================================================================*/
    $(document).on("click", "[data-toggle='search']", function (e) {
        var body = $("body");

        if (body.hasClass("search-gone")) {
            body.addClass("search-gone");
            body.removeClass("search-show");
        } else {
            body.removeClass("search-gone");
            body.addClass("search-show");
        }
    });
    var toggleSidebar = function () {
        var w = $(window);
        if (w.outerWidth() <= 1024) {
            $("body").addClass("sidebar-gone");
            $(document)
                .off("click", "body")
                .on("click", "body", function (e) {
                    if (
                        $(e.target).hasClass("sidebar-show") ||
                        $(e.target).hasClass("search-show")
                    ) {
                        $("body").removeClass("sidebar-show");
                        $("body").addClass("sidebar-gone");
                        $("body").removeClass("search-show");
                    }
                });
        } else {
            $("body").removeClass("sidebar-gone");
        }
    };
    toggleSidebar();
    $(window).resize(toggleSidebar);

    /*===========================================================================
     *
     *  NOTIFICATION ALERTS
     *
     *============================================================================*/
    window.setTimeout(function () {
        $(".alert")
            .fadeTo(500, 0)
            .slideUp(4000, function () {
                $(this).remove();
            });
    }, 7000);

    /*===========================================================================
     *
     *  SIMPLEBAR INITIALIZATION
     *
     *============================================================================*/
    $(document).ready(function () {
        if (document.getElementById("scrollbar")) {
            var scrollbar = document.getElementById("scrollbar");
            new SimpleBar(scrollbar);
        }
    });

    /*===========================================================================
     *
     *  Menu change icon
     *
     *============================================================================*/

    $(document).ready(function () {
        var itemsMainDiv = ('.MultiCarousel');
        var itemsDiv = ('.MultiCarousel-inner');
        var itemWidth = "";
    
        $('.leftLst, .rightLst').click(function () {
            var condition = $(this).hasClass("leftLst");
            if (condition)
                click(0, this);
            else
                click(1, this)
        });
    
        ResCarouselSize();
    
        $(window).resize(function () {
            ResCarouselSize();
        });
    
        //this function define the size of the items
        function ResCarouselSize() {
            var incno = 0;
            var dataItems = ("data-items");
            var itemClass = ('.item');
            var id = 0;
            var btnParentSb = '';
            var itemsSplit = '';
            var sampwidth = $(itemsMainDiv).width();
            var bodyWidth = $('body').width();
            $(itemsDiv).each(function () {
                id = id + 1;
                var itemNumbers = $(this).find(itemClass).length;
                btnParentSb = $(this).parent().attr(dataItems);
                itemsSplit = btnParentSb.split(',');
                $(this).parent().attr("id", "MultiCarousel" + id);
    
    
                if (bodyWidth >= 1200) {
                    incno = itemsSplit[3];
                    itemWidth = sampwidth / incno;
                    itemWidth = itemWidth - 40;
                }
                else if (bodyWidth >= 992) {
                    incno = itemsSplit[2];
                    itemWidth = sampwidth / incno;
                    itemWidth = itemWidth - 40;
                }
                else if (bodyWidth >= 768) {
                    incno = itemsSplit[1];
                    itemWidth = sampwidth / incno;
                    itemWidth = itemWidth - 30;
                }
                else if (bodyWidth >= 425) {
                    incno = itemsSplit[0];
                    itemWidth = sampwidth / incno;
                    itemWidth = itemWidth - 200;
                }
                else if (bodyWidth >= 375) {
                    incno = itemsSplit[0];
                    itemWidth = sampwidth / incno;
                    itemWidth = itemWidth - 150;
                }
                else {
                    incno = itemsSplit[0];
                    itemWidth = sampwidth / incno;
                    
                }

                $(this).css({ 'transform': 'translateX(0px)', 'width': itemWidth * itemNumbers });
                $(this).find(itemClass).each(function () {
                    // $(this).outerWidth(itemWidth);
                });
    
                $(".leftLst").addClass("over");
                $(".rightLst").removeClass("over");
    
            });
        }
    
    
        //this function used to move the items
        function ResCarousel(e, el, s) {
            var leftBtn = ('.leftLst');
            var rightBtn = ('.rightLst');
            var translateXval = '';
            var divStyle = $(el + ' ' + itemsDiv).css('transform');
            var values = divStyle.match(/-?[\d\.]+/g);
            var xds = Math.abs(values[4]);
            if (e == 0) {
                translateXval = parseInt(xds) - parseInt(itemWidth * s);
                $(el + ' ' + rightBtn).removeClass("over");
    
                if (translateXval <= itemWidth / 2) {
                    translateXval = 0;
                    $(el + ' ' + leftBtn).addClass("over");
                }
            }
            else if (e == 1) {
                var itemsCondition = $(el).find(itemsDiv).width() - $(el).width();
                translateXval = parseInt(xds) + parseInt(itemWidth * s);
                $(el + ' ' + leftBtn).removeClass("over");
    
                if (translateXval >= itemsCondition - itemWidth / 2) {
                    translateXval = itemsCondition;
                    $(el + ' ' + rightBtn).addClass("over");
                }
            }
            $(el + ' ' + itemsDiv).css('transform', 'translateX(' + -translateXval + 'px)');
        }
    
        //It is used to get some elements from btn
        function click(ell, ee) {
            var Parent = "#" + $(ee).parent().attr("id");
            var slide = $(Parent).attr("data-slide");
            ResCarousel(ell, Parent, slide);
        }
    });


    $(document).ready(function () {

        $(".menuopenclosenewicon").hover(
            function () {
                $(".menuopenclosenewicon")
                    .children()
                    .eq(0)
                    .toggleClass("d-none");
                if ($(".app-sidebar").width() > 100) {
                    $(".menuopenclosenewicon")
                        .children()
                        .eq(1)
                        .toggleClass("d-none");
                } else {
                    $(".menuopenclosenewicon")
                        .children()
                        .eq(2)
                        .toggleClass("d-none");
                }
            },

            function () {
                $(".menuopenclosenewicon").children().eq(2).addClass("d-none");
                $(".menuopenclosenewicon").children().eq(1).addClass("d-none");
                $(".menuopenclosenewicon")
                    .children()
                    .eq(0)
                    .removeClass("d-none");
            }
        );

        let colors = [
            "rgb(73, 149, 87)",
            "rgb(239, 65, 76)",
            "rgb(242, 155, 24)",
            "rgb(242, 124, 14)",
            "rgb(128, 81, 255)",
            "rgba(0, 0, 0, 0.87)",
            "rgb(0, 103, 197)",
            "rgb(49, 157, 255)",
        ];

        $(".side-menu__icon").each((i, e) => {
            $(e).css(
                "background-color",
                colors[Math.floor(Math.random() * colors.length)]
            );
        });

        const listItems = $(".slide");

        listItems.each((i, e) => {
            if ($(e).hasClass("active")) {
                $(e).css(
                    "border-left",
                    `4px solid ${$(e)
                        .find("span.side-menu__icon")
                        .first()
                        .css("background-color")}`
                );
            }
        });

        listItems.hover(
            function () {
                $(this).css(
                    "border-left",
                    `4px solid ${$(this)
                        .find("span.side-menu__icon")
                        .first()
                        .css("background-color")}`
                );
            },
            function () {
                if ($(this).hasClass("active")) {
                    $(this).css(
                        "border-left",
                        `4px solid ${$(this)
                            .find("span.side-menu__icon")
                            .first()
                            .css("background-color")}`
                    );
                } else {
                    $(this).css("border-left", `none`);
                }
            }
        );
    });

    /*===========================================================================
     *
     *  PROMOCODE APPLY AT CHECKOUT
     *
     *============================================================================*/
    $("#prepaid-promocode-apply").on("click", function (e) {
        e.preventDefault();

        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "POST",
            url: $("#payment-form").attr("promocode"),
            data: $("#payment-form").serialize(),

            success: function (data) {
                if (data["error"]) {
                    document
                        .getElementById("promocode-error")
                        .classList.remove("d-none");
                    document.getElementById("promocode-error").innerHTML =
                        data["error"];
                } else {
                    document
                        .getElementById("promocode-error")
                        .classList.add("d-none");
                    document
                        .getElementById("voucher-result")
                        .classList.remove("d-none");
                    document.getElementById("total_payment").innerHTML =
                        data["total"];
                    document.getElementById("total_discount").innerHTML =
                        data["discount"];
                    document.getElementById("hidden_value").value =
                        data["total"];
                }
            },
            error: function (data) {
                console.log(data);
            },
        }).done(function (data) {});
    });
})(jQuery);
