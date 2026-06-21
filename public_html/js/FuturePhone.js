let phones = [];


async function loadPhones(){

const response = await fetch("api/FuturePhone.php");

phones = await response.json();

render();

}



let start = 0;

function render(){
if(phones.length === 0) return;

const container = document.getElementById("productContainer");

container.innerHTML="";

for(let i=0;i<5;i++){   

let index=(start+i)%phones.length;

let p=phones[index];

container.innerHTML+=`

<div class="card">

<img src="${p.image}">

<h4>${p.name}</h4>

<p>Ngày ra mắt: ${p.date}</p>

        <a href="pages/Phone_detail.php?phone=${p.id}">

</div>

`;

}

}

function nextSlide(){

start = (start + 1) % phones.length;

render();

}

function prevSlide(){

start = (start - 1 + phones.length) % phones.length;

render();

}

loadPhones();