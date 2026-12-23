// swiper slider
const projectSwiper = new Swiper(".project-swiper", {
  slidesPerView: 2,
  spaceBetween: 24,
  speed: 700,
  loop: false,
  grabCursor: true,

  breakpoints: {
    0: { slidesPerView: 1 },
    768: { slidesPerView: 2 },
    1024: { slidesPerView: 2.5 },
  },

  on: {
    init: function () {
      updateProgress(this);
    },
    slideChange: function () {
      updateProgress(this);
    },
  },
});

// slider progress
function updateProgress(swiper) {
  const current = document.querySelector("[data-current]");
  const bar = document.querySelector("[data-bar]");
  const total = swiper.slides.length;

  if (current) {
    current.textContent = String(swiper.realIndex + 1).padStart(2, "0");
  }

  if (bar) {
    const progress = total > 1 ? (swiper.realIndex + 1) / total : 1;

    bar.style.transform = `scaleX(${progress})`;
  }
}

// slider navigation
document.querySelector("[data-prev]")?.addEventListener("click", () => {
  projectSwiper.slidePrev();
});

document.querySelector("[data-next]")?.addEventListener("click", () => {
  projectSwiper.slideNext();
});
document.addEventListener("DOMContentLoaded", function () {
  const cursor = document.querySelector(".cursor");

  if (!cursor) return;

  let cx = window.innerWidth / 2;
  let cy = window.innerHeight / 2;
  let tx = cx;
  let ty = cy;

  window.addEventListener("pointermove", (e) => {
    tx = e.clientX;
    ty = e.clientY;
    cursor.classList.add("is-visible");
  });

  document.addEventListener("pointerleave", () => {
    cursor.classList.remove("is-visible");
  });

  document.addEventListener("pointerover", (e) => {
    const target = e.target.closest("[data-cursor]");
    cursor.classList.toggle("is-big", !!target);
  });

  function cursorAnimation() {
    cx += (tx - cx) * 0.2;
    cy += (ty - cy) * 0.2;

    cursor.style.transform = `translate(${cx}px, ${cy}px)`;

    requestAnimationFrame(cursorAnimation);
  }

  cursorAnimation();
});
