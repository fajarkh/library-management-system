document.addEventListener('alpine:init', function () {
	Alpine.data('catalogGrid', function () {
		return {
			activeFilter: 'all',
			sortBy: 'default',
			matchesFilter(item) {
				return this.activeFilter !== 'popular' || Number(item.dataset.popularCount) > 0;
			},
			setFilter(filter) {
				this.activeFilter = filter;
				this.sortBy = filter === 'latest' || filter === 'popular' ? filter : 'default';
				this.sortBooks();
			},
			setSort(sortBy) {
				this.sortBy = sortBy;
				this.activeFilter = sortBy === 'latest' || sortBy === 'popular' ? sortBy : 'all';
				this.sortBooks();
			},
			sortBooks() {
				const grid = this.$refs.grid;
				const items = Array.from(grid.children);
				const oldPositions = new Map(items.map((item) => [item, item.getBoundingClientRect()]));
				const originalIndex = (item) => Number(item.dataset.originalIndex);

				items.sort((first, second) => {
					let comparison = 0;

					switch (this.sortBy) {
						case 'popular':
							comparison = Number(second.dataset.popularCount) - Number(first.dataset.popularCount);
							break;
						case 'title-asc':
							comparison = first.dataset.title.localeCompare(second.dataset.title, undefined, { sensitivity: 'base' });
							break;
						case 'title-desc':
							comparison = second.dataset.title.localeCompare(first.dataset.title, undefined, { sensitivity: 'base' });
							break;
						case 'author-asc':
							comparison = first.dataset.author.localeCompare(second.dataset.author, undefined, { sensitivity: 'base' });
							break;
						case 'quantity-desc':
							comparison = Number(second.dataset.quantity) - Number(first.dataset.quantity);
							break;
						case 'latest':
							comparison = Number(second.dataset.createdAt) - Number(first.dataset.createdAt);
							break;
					}

					return comparison || originalIndex(first) - originalIndex(second);
				});

				items.forEach((item) => grid.appendChild(item));

				requestAnimationFrame(() => {
					items.forEach((item) => {
						const previousPosition = oldPositions.get(item);

						if (!previousPosition || item.style.display === 'none' || typeof item.animate !== 'function') {
							return;
						}

						const currentPosition = item.getBoundingClientRect();
						const offsetX = previousPosition.left - currentPosition.left;
						const offsetY = previousPosition.top - currentPosition.top;

						if (offsetX !== 0 || offsetY !== 0) {
							item.animate(
								[
									{ transform: `translate(${offsetX}px, ${offsetY}px)` },
									{ transform: 'translate(0, 0)' },
								],
								{ duration: 250, easing: 'ease-out' }
							);
						}
					});
				});
			},
		};
	});
});

(function ($) {
	
	"use strict";

	// Page loading animation
	$(window).on('load', function() {

        $('#js-preloader').addClass('loaded');

    });


	$(window).scroll(function() {
	  var scroll = $(window).scrollTop();
	  var box = $('.header-text').height();
	  var header = $('header').height();

	  if (scroll >= box - header) {
	    $("header").addClass("background-header");
	  } else {
	    $("header").removeClass("background-header");
	  }
	});
	
	var width = $(window).width();
		$(window).resize(function() {
			if (width > 992 && $(window).width() < 992) {
				location.reload();
			}
			else if (width < 992 && $(window).width() > 992) {
				location.reload();
			}
	})



	$(document).on("click", ".naccs .menu div", function() {
		var numberIndex = $(this).index();
	
		if (!$(this).is("active")) {
			$(".naccs .menu div").removeClass("active");
			$(".naccs ul li").removeClass("active");
	
			$(this).addClass("active");
			$(".naccs ul").find("li:eq(" + numberIndex + ")").addClass("active");
	
			var listItemHeight = $(".naccs ul")
				.find("li:eq(" + numberIndex + ")")
				.innerHeight();
			$(".naccs ul").height(listItemHeight + "px");
		}
	});

	$('.owl-features').owlCarousel({
		items:3,
		loop:true,
		dots: false,
		nav: true,
		autoplay: true,
		margin:30,
		responsive:{
			  0:{
				  items:1
			  },
			  800:{
				  items:2
			  },
			  1000:{
				  items:3
			  },
			  1800:{
				items:4
			}
		}
	})

	$('.owl-collection').owlCarousel({
		items:3,
		loop:true,
		dots: false,
		nav: true,
		autoplay: true,
		margin:30,
		responsive:{
			  0:{
				  items:1
			  },
			  800:{
				  items:2
			  },
			  1000:{
				  items:3
			}
		}
	})

	$('.owl-banner').owlCarousel({
		items:1,
		loop:true,
		dots: false,
		nav: true,
		autoplay: true,
		margin:30,
		responsive:{
			  0:{
				  items:1
			  },
			  600:{
				  items:1
			  },
			  1000:{
				  items:1
			}
		}
	})

	
	
	

	// Menu Dropdown Toggle
	if($('.menu-trigger').length){
		$(".menu-trigger").on('click', function() {	
			$(this).toggleClass('active');
			$('.header-area .nav').slideToggle(200);
		});
	}


	// Menu elevator animation
	$('.scroll-to-section a[href]').on('click', function (event) {
		var targetUrl = new URL(this.href, window.location.href);

		if (
			targetUrl.origin !== window.location.origin ||
			targetUrl.pathname !== window.location.pathname ||
			targetUrl.search !== window.location.search ||
			!targetUrl.hash ||
			targetUrl.hash === '#'
		) {
			return;
		}

		var targetElement = document.getElementById(targetUrl.hash.slice(1));

		if (!targetElement) {
			return;
		}

		event.preventDefault();

		if ($(window).width() < 991) {
			$('.menu-trigger').removeClass('active');
			$('.header-area .nav').slideUp(200);
		}

		$('.scroll-to-section a').removeClass('active');
		$(this).addClass('active');

		$('html, body').stop().animate({
			scrollTop: $(targetElement).offset().top - 80
		}, 700, function () {
			window.history.replaceState(null, '', targetUrl.hash);
		});
	});

	$(document).on('scroll', onScroll);

	function onScroll(event){
	    var scrollPos = $(document).scrollTop();
	    $('.nav a[href^="#"]').each(function () {
	        var currLink = $(this);
	        var targetId = this.hash.slice(1);
	        var targetElement = document.getElementById(targetId);

	        if (!targetId || !targetElement) {
	            return;
	        }

	        var refElement = $(targetElement);
	        if (refElement.position().top <= scrollPos && refElement.position().top + refElement.height() > scrollPos) {
	            $('.nav ul li a').removeClass("active");
	            currLink.addClass("active");
	        }
	        else{
	            currLink.removeClass("active");
	        }
	    });
	}


	// Page loading animation
	$(window).on('load', function() {
		if($('.cover').length){
			$('.cover').parallax({
				imageSrc: $('.cover').data('image'),
				zIndex: '1'
			});
		}

		$("#preloader").animate({
			'opacity': '0'
		}, 600, function(){
			setTimeout(function(){
				$("#preloader").css("visibility", "hidden").fadeOut();
			}, 300);
		});
	});

	

	const dropdownOpener = $('.main-nav ul.nav .has-sub > a');

    // Open/Close Submenus
    if (dropdownOpener.length) {
        dropdownOpener.each(function () {
            var _this = $(this);

            _this.on('tap click', function (e) {
                var thisItemParent = _this.parent('li'),
                    thisItemParentSiblingsWithDrop = thisItemParent.siblings('.has-sub');

                if (thisItemParent.hasClass('has-sub')) {
                    var submenu = thisItemParent.find('> ul.sub-menu');

                    if (submenu.is(':visible')) {
                        submenu.slideUp(450, 'easeInOutQuad');
                        thisItemParent.removeClass('is-open-sub');
                    } else {
                        thisItemParent.addClass('is-open-sub');

                        if (thisItemParentSiblingsWithDrop.length === 0) {
                            thisItemParent.find('.sub-menu').slideUp(400, 'easeInOutQuad', function () {
                                submenu.slideDown(250, 'easeInOutQuad');
                            });
                        } else {
                            thisItemParent.siblings().removeClass('is-open-sub').find('.sub-menu').slideUp(250, 'easeInOutQuad', function () {
                                submenu.slideDown(250, 'easeInOutQuad');
                            });
                        }
                    }
                }

                e.preventDefault();
            });
        });
    }


	


})(window.jQuery);