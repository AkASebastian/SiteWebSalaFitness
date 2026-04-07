const menuIcon = document.getElementById("menu-icon");
const slideoutMenu = document.getElementById("slideout-menu");
const searchIcon = document.getElementById("search-icon");
const searchBox = document.getElementById("searchbox");
const Input = document.querySelectorAll(".input");
for (let i = 0; i< Input.length; i++) {
    let currentLabel = Input[i]
    .parentElement.firstElementChild;

    if (Input[i].value !== "") {
        currentLabel.classList.add("move-up");
    }
    Input[i].addEventListener("focus", function(){
        currentLabel.classList.add("move-up");
    })

    Input[i].addEventListener("blur", function (){
        if (Input[i].value === "") {
        currentLabel.classList.remove("move-up");
        }
    })
}