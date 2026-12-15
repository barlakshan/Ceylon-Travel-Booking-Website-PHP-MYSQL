let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .navbar');

if (menu && navbar) {
  menu.onclick = () => {
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
  };

  window.onscroll = () => {
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');
  };
}

if (document.querySelector('.home-slider')) {
  new Swiper('.home-slider', {
    loop: true,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
  });
}

if (document.querySelector('.reviews-slider')) {
  new Swiper('.reviews-slider', {
    loop: true,
    spaceBetween: 20,
    autoHeight: true,
    grabCursor: true,
    breakpoints: {
      640: {
        slidesPerView: 1,
      },
    },
  });
}

// "Load more" on the packages page: CSS shows the first 6 boxes, each click reveals 3 more.
let loadMoreBtn = document.querySelector('.packages .load-more .btn');

if (loadMoreBtn) {
  let currentItem = 6;

  loadMoreBtn.onclick = () => {
    let boxes = [...document.querySelectorAll('.packages .box-container .box')];
    for (let i = currentItem; i < currentItem + 3 && i < boxes.length; i++) {
      boxes[i].style.display = 'inline-block';
    }
    currentItem += 3;
    if (currentItem >= boxes.length) {
      loadMoreBtn.style.display = 'none';
    }
  };
}
