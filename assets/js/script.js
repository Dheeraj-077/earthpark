let menu = document.querySelector('.menu_icon');
let navbar = document.querySelector('.nav_items');
let lists = document.querySelectorAll('.nav_items li');

menu.addEventListener('click', () => {
    navbar.classList.toggle('active');
});

lists.forEach((list) => {
    list.addEventListener('click', () => {
        navbar.classList.remove('active');
    })
})

function myFunction() {
  var dots = document.getElementById("dots");
  var moreText = document.getElementById("more");
  var btnText = document.getElementById("myBtn");

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    btnText.innerHTML = "Read more"; 
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    btnText.innerHTML = "Read less"; 
    moreText.style.display = "inline";
  }
}
function myFunctionDisc() {
  var dots = document.getElementById("dotsdisc");
  var moreText = document.getElementById("readmore");
  var btnText = document.getElementById("myBtndisc");

  if (dots.style.display === "none") {
    dots.style.display = "inline";
    btnText.innerHTML = "Read more"; 
    moreText.style.display = "none";
  } else {
    dots.style.display = "none";
    btnText.innerHTML = "Read less"; 
    moreText.style.display = "inline";
  }
}



function removeClass(){
  document.querySelectorAll(".nav-item").forEach(e=>{e.classList.remove("active")})
}

let navItem = document.querySelectorAll(".nav-item");

navItem.forEach((item)=>{
  item.addEventListener("click", function(event){
    removeClass();
    let selectedNav = event.currentTarget;
    selectedNav.classList.add("active")
    console.log(selectedNav)
  })
})

// button


const btnExplore = document.querySelector(".menu-body");




function handledScroll() {
  let scrollPosition = window.scrollY;

  let scrollTo = 100;

  if (scrollPosition > scrollTo) {
    btnExplore.classList.add("show");
  } else {
    btnExplore.classList.remove("show");
  }
}

if(btnExplore){
  window.addEventListener("scroll", handledScroll);
}

const list = document.querySelectorAll('.list');

	function activeLink() {
		list.forEach((item) =>
			item.classList.remove('active'));
		this.classList.add('active');
	}
	list.forEach((item) =>
		item.addEventListener('click', activeLink));
	$(document).ready(function() {
		$("#whatsapp").click(function(event) {
			event.preventDefault(); //stops the browser from following the link
			$(".wwwa__cta").click(); //opens contact form
		});
	});
	$(document).ready(function() {
		$("#button-whatsapp").click(function(event) {
			event.preventDefault(); //stops the browser from following the link
			$(".wwwa__cta").click(); //opens contact form
		});
	});
	var listi = document.querySelectorAll('.listi');
	for (let i = 0; i < listi.length; i++) {
		listi[i].onmouseover = function() {
			let j = 0;
			while (j < listi.length) {
				listi[j++].className = 'listi';
			}
			listi[i].className = 'listi active';
		}
	}