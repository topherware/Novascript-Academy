const nextButton = document.getElementById("next");
const prevButton = document.getElementById("prev");
const slider = document.querySelector(".slider");
const slides = document.querySelectorAll(".slider img");
const indexItems = document.querySelectorAll(".index li");

let active = 0;
const itemLength = slides.length;
const slideWidth = 400;
nextButton.addEventListener("click", () => {
  active = (active + 1) % itemLength;
  if (active === 0) {
    slider.scrollTo({
      left: 0,
      behavior: "smooth",
    });
  } else {
    slider.scrollTo({
      left: slideWidth * active,
      behavior: "smooth",
    });
  }
  reloadSlider();
});

prevButton.addEventListener("click", () => {
  active = (active - 1 + itemLength) % itemLength;
  if (active === itemLength - 1) {
    slider.scrollTo({
      left: slideWidth * itemLength,
      behavior: "smooth",
    });
  } else {
    slider.scrollTo({
      left: slideWidth * active,
      behavior: "smooth",
    });
  }
  reloadSlider();
});

function reloadSlider() {
  indexItems.forEach((item) => {
    item.classList.remove("active");
  });
  indexItems[active].classList.add("active");
}

var header = document.getElementsByClassName("header")[0];
var sliders = document.getElementsByClassName("slider")[0];
var prev = document.getElementsByClassName("prev")[0];
var next = document.getElementsByClassName("next")[0];
var indexs = document.getElementsByClassName("index")[0];

window.addEventListener("load", () => {
  header.classList.add("headermuncul");
  sliders.classList.add("slidermuncul");
  prev.classList.add("prevmuncul");
  next.classList.add("nextmuncul");
  indexs.classList.add("indexmuncul");
});

