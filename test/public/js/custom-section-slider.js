const imgArray = [
    "slider-image-1.jpg",
    "slider-image-2.jpg"
];

let counter = 1;
let interval = "";
let buttonNavId = 1;
const sliderContent = document.querySelector(".slider__content");
const sliderImages = sliderContent.querySelector(".slider__images");
const buttonNav = document.querySelectorAll(".slider__button");

for (n = 0; n < imgArray.length; n++) {
    let img = document.createElement("img");
    img.className = "slider__image";
    img.src = "./assets/slider/" + imgArray[n];
    sliderImages.appendChild(img);
}

let slides = sliderImages.querySelectorAll("img");
let dotNav = document.querySelector(".slider__dots");
let sliderContentWidth = sliderContent.clientWidth;
let slideWidth = slides[0].clientWidth;
let dots = "";
let firstClone = `<img class="slider__image" src = "${slides[0].src}" id='firstClone'>`;
let lastClone = `<img class="slider__image" src = "${slides[slides.length - 1].src}" id='lastClone'>`;

sliderImages.innerHTML = lastClone + sliderImages.innerHTML + firstClone;
slides = sliderImages.querySelectorAll("img");

slides.forEach((slides1) => {
    slides1.draggable = false;
});

buttonNav.forEach((buttonNav1) => {
    buttonNav1.onclick = () => {
        if (buttonNav1.id == 1 && counter + 1 < slides.length) {
            counter++;
        } else if (buttonNav1.id == 0 && counter > 0) {
            counter--;
        }

        sliderImages.style.transition = "transform 0.8s ease-in-out";
        buttonNavId = buttonNav1.id;
        buttonNav1.disabled = true;
        increament();
    };
});

sliderImages.addEventListener("transitionend", transitionEnd);

function transitionEnd() {
    if (slides[counter].id == "lastClone") {
        sliderImages.style.transition = "none";
        counter = slides.length - 2;
        increament();
    } else if (slides[counter].id == "firstClone") {
        sliderImages.style.transition = "none";
        counter = slides.length - counter;
        increament();
    }

    dots.forEach((dot1) => {
        dot1.classList.remove("clicked");
    });

    dots[counter - 1].classList.add("clicked");
    buttonNav[buttonNavId].disabled = false;
}

function increament() {
    sliderImages.style.transform = `translateX(${(sliderContentWidth - slideWidth) * 0.5 - slideWidth * counter}px)`;
    clearInterval(interval);

    interval = setInterval(() => {
        buttonNav[1].click();
    }, 3000);
}

increament();

window.addEventListener("resize", () => {
    increament();
});

for (i = 1; i <= slides.length - 2; i++) {
    let dot = document.createElement("span");
    dot.id = "dot" + i;
    dot.setAttribute("onclick", `dotClick(${i})`);
    dotNav.appendChild(dot);
}

dots = dotNav.querySelectorAll("span");
dots[0].classList.add("clicked");

function dotClick(c) {
    counter = c;
    sliderImages.style.transition = "transform 0.8s ease-in-out";
    increament(counter);
    dots.forEach((dot1) => {
        dot1.classList.remove("clicked");
    });
    dots[c - 1].classList.add("clicked");
}

window.oncontextmenu = (e) => {
    e.preventDefault();
};

window.onkeyup = (e) => {
    if (e.keyCode == 37) buttonNav[0].click();
    else if (e.keyCode == 39) buttonNav[1].click();
};