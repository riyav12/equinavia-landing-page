document.addEventListener('DOMContentLoaded', function() {
  const swiperHero = new Swiper('.hero-slider-inner', {
    loop: true,
    autoplay: {
      delay: 5000,
      disableOnInteraction: false,
    },
    pagination: {
      el: '.hero-slider-pagination',
      clickable: true,
    },
  });

  const swiperBestsellers = new Swiper('.bestsellers-slider', {
    slidesPerView: 4,
    spaceBetween: 20,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    breakpoints: {
      320: {
        slidesPerView: 1.5,
        spaceBetween: 10
      },
      480: {
        slidesPerView: 2.5,
        spaceBetween: 15
      },
      768: {
        slidesPerView: 3.5,
        spaceBetween: 20
      },
      1024: {
        slidesPerView: 4,
        spaceBetween: 20
      }
    }
  });
});