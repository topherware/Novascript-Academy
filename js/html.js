var header = document.getElementsByClassName("header")[0];
var video = document.getElementsByClassName("video")[0];
var documentation = document.getElementsByClassName("documentation")[0];
var judulmateri = document.getElementsByClassName("containerheader")[0];

window.addEventListener("load", () => {
    header.classList.add("headermuncul");
    video.classList.add("videomuncul");
    documentation.classList.add("documentationmuncul");
    judulmateri.classList.add("containerheadermuncul");
});

var community = document.getElementsByClassName("community")[0];

window.addEventListener("scroll", () => {
    let posisi = this.scrollY;
    if(posisi > 200) {
        community.classList.add("communitymuncul");
    }
});