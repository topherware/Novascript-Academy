//close button
var close = document.getElementsByClassName("close")[0];
var closecss = document.getElementsByClassName("close")[1];
var closejs = document.getElementsByClassName("close")[2];
var closepython = document.getElementsByClassName("close")[3];
var closejava = document.getElementsByClassName("close")[4];
var closeswift = document.getElementsByClassName("close")[5];

//html element
var htmlpop = document.getElementsByClassName("htmlpop")[0];
var html = document.getElementsByClassName("html")[0];

//css element
var csspop = document.getElementsByClassName("csspop")[0];
var css = document.getElementsByClassName("css")[0];

//javascript element
var jspop = document.getElementsByClassName("jspop")[0];
var js = document.getElementsByClassName("javascript")[0];

//python element
var pythonpop = document.getElementsByClassName("pythonpop")[0];
var python = document.getElementsByClassName("python")[0];

//java element
var javapop = document.getElementsByClassName("javapop")[0];
var java = document.getElementsByClassName("java")[0];

//swift element
var swiftpop = document.getElementsByClassName("swiftpop")[0];
var swift = document.getElementsByClassName("swift")[0];




//html popup
html.addEventListener("click", function(){
    htmlpop.classList.add("openpopup");
});

close.addEventListener('click', function(){
    htmlpop.classList.remove("openpopup");
});

//css popup
css.addEventListener("click", function(){
    csspop.classList.add("opencss");
});

closecss.addEventListener('click', function(){
    csspop.classList.remove("opencss");
});

//javascript popup
js.addEventListener("click", function(){
    jspop.classList.add("openjs");
});

closejs.addEventListener('click', function(){
    jspop.classList.remove("openjs");
});

//python popup
python.addEventListener("click", function(){
    pythonpop.classList.add("openpython");
});

closepython.addEventListener('click', function(){
    pythonpop.classList.remove("openpython");
});

//java popup
java.addEventListener("click", function(){
    javapop.classList.add("openjava");
});

closejava.addEventListener('click', function(){
    javapop.classList.remove("openjava");
});

//swift popup
swift.addEventListener("click", function(){
    swiftpop.classList.add("openswift");
});

closeswift.addEventListener('click', function(){
    swiftpop.classList.remove("openswift");
});

//paralax effect
var header = document.getElementsByClassName("header")[0];
var kiri = document.getElementsByClassName("kiri")[0];
var kanan = document.getElementsByClassName("kanan")[0];
var tulisanmateri = document.getElementsByClassName("tulisanmateri")[0];
var barissatu = document.getElementsByClassName("barissatu")[0];

window.addEventListener("load", () => {
    header.classList.add("headermuncul");
    kiri.classList.add("kirimuncul");
    kanan.classList.add("kananmuncul");
    tulisanmateri.classList.add("tulisanmuncul");
    barissatu.classList.add("barissatumuncul");
})

var barisdua = document.getElementsByClassName("barisdua")[0];

window.addEventListener("scroll", () => {
    let posisi = this.scrollY;
    if(posisi > 200) {
        barisdua.classList.add("barisduamuncul");
    }
})

var tulisanfitur = document.getElementsByClassName("tulisanfitur")[0];

window.addEventListener("scroll", () => {
    let posisi = this.scrollY;
    if(posisi > 450) {
        tulisanfitur.classList.add("tulisanfiturmuncul");
    }
})

var logofitur = document.getElementsByClassName("logofitur")[0];

window.addEventListener("scroll", () => {
    let posisi = this.scrollY;
    if(posisi > 650) {
        logofitur.classList.add("logofiturmuncul");
    }
})

var joinkiri = document.getElementsByClassName("kirijoin")[0];
var joinkanan = document.getElementsByClassName("kananjoin")[0];
var containerjoin = document.getElementsByClassName("containerjoin")[0];

window.addEventListener("scroll", () => {
    let posisi = this.scrollY;
    if(posisi > 900) {
        joinkiri.classList.add("kirijoinmuncul");
        joinkanan.classList.add("kananjoinmuncul");
        containerjoin.classList.add("containerjoinmuncul");
    }
})




