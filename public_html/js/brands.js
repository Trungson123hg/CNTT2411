let phones = [];
let start = 0;

// Lấy brand từ query string
function getBrandFromURL() {
  const params = new URLSearchParams(window.location.search);
  return params.get("brand") || "";
}

// Load điện thoại theo brand
async function loadPhones() {
  const brand = getBrandFromURL();
  const url = brand
    ? `../api/getbrand.php?brand=${brand}`
    : "../api/getbrand.php";
  const response = await fetch(url);
  phones = await response.json();
  start = 0; // reset slide
  render();
}

// Render slide
function render() {
  if (phones.length === 0) return;

  const container = document.getElementById("productContainer");
  container.innerHTML = "";

  for (let i = 0; i < 5; i++) {
    const index = (start + i) % phones.length;
    const p = phones[index];

    container.innerHTML += `
      <div class="product-card">
        <img src="${p.image}" alt="${p.name}">
        <h4>${p.name}</h4>
        <p>Ngày ra mắt: ${p.date}</p>
        <a href="Phone_detail.php?phone=${p.id}">Xem chi tiết</a>
      </div>
    `;
  }
}

// Slide next/prev
function nextSlide() {
  start = (start + 1) % phones.length;
  render();
}

function prevSlide() {
  start = (start - 1 + phones.length) % phones.length;
  render();
}

// Khởi chạy
loadPhones();
