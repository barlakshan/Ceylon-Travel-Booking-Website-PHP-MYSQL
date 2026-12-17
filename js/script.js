let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .navbar');

if (menu && navbar) {
  const closeMenu = () => {
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');
  };

  menu.onclick = () => {
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
  };

  window.addEventListener('scroll', closeMenu);
  navbar.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
}

if (document.querySelector('.home-slider')) {
  new Swiper('.home-slider', {
    loop: true,
    autoplay: { delay: 6000, disableOnInteraction: true },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
  });
}

if (document.querySelector('.reviews-slider')) {
  new Swiper('.reviews-slider', {
    spaceBetween: 20,
    grabCursor: true,
    pagination: { el: '.swiper-pagination', clickable: true },
    breakpoints: {
      0: { slidesPerView: 1 },
      768: { slidesPerView: 2 },
      991: { slidesPerView: 3 },
    },
  });
}

// "Load more" on the packages page: CSS shows the first 6 boxes, each click reveals 3 more.
let loadMoreBtn = document.querySelector('.packages .load-more .btn');

if (loadMoreBtn) {
  let currentItem = 6;
  let boxes = [...document.querySelectorAll('.packages .box-container .box')];

  if (boxes.length <= currentItem) {
    loadMoreBtn.style.display = 'none';
  }

  loadMoreBtn.onclick = () => {
    for (let i = currentItem; i < currentItem + 3 && i < boxes.length; i++) {
      boxes[i].style.display = 'flex';
    }
    currentItem += 3;
    if (currentItem >= boxes.length) {
      loadMoreBtn.style.display = 'none';
    }
  };
}

// Date pairs (home search + booking form): leaving can't be before arrival.
[['#search-arrivals', '#search-leaving'], ['#arrivals', '#leaving']].forEach(([from, to]) => {
  let arrival = document.querySelector(from);
  let leaving = document.querySelector(to);
  if (!arrival || !leaving) return;

  const sync = () => {
    if (!arrival.value) return;
    leaving.min = arrival.value;
    if (leaving.value && leaving.value < arrival.value) {
      leaving.value = arrival.value;
    }
  };
  arrival.addEventListener('change', sync);
  sync();
});
