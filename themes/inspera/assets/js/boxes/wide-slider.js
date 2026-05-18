(function ($) {
  $(document).ready(function () {
      const sliderImagesContainer = document.querySelector('.slider-images');
      if (sliderImagesContainer) {
          const swiperWrapper = sliderImagesContainer.querySelector('.swiper-wrapper');
          const sliderNav = document.querySelector('.slider-nav');

          function isVisible(element) {
              return element.offsetWidth > 0 || element.offsetHeight > 0;
          }
          const visibleSlides = Array.from(swiperWrapper.children).filter(slide => isVisible(slide));

          if (visibleSlides.length > 1) {
              var sliderimages = new Swiper(sliderImagesContainer, {
                  spaceBetween: 0,
                  autoplay: {
                      delay: 9500,
                      disableOnInteraction: false,
                  },
                  navigation: {
                      nextEl: '.button-next',
                      prevEl: '.button-prev',
                  },
                  breakpoints: {
                      360: {
                          direction: 'horizontal',
                      },
                      768: {
                          draggable: false,
                          direction: 'vertical',
                          touchRatio: 0,
                      },
                  },
                  pagination: {
                      el: '.swiper-fraction',
                      type: 'fraction',
                  },
                  loop: true,
                  loopedSlides: 1,
              });
          } else if (visibleSlides.length === 1) {
              var sliderimages = new Swiper(sliderImagesContainer, {
                  breakpoints: {
                      360: {
                          direction: 'horizontal',
                          draggable: false
                      },
                      768: {
                          direction: 'vertical',
                          draggable: false,
                          touchRatio: 0,
                      },
                  },
                  loop: false,
              });
              if (sliderNav) {
                  sliderNav.style.display = 'none';
              }
          }
      }
  });
})(jQuery);