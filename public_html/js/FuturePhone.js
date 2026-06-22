let phones = [];
let start = 0;

async function loadPhones() {
  const response = await fetch("api/FuturePhone.php");
  phones = await response.json();
  render();
}

function render() {
  if (phones.length === 0) return;

  const container = document.getElementById("productContainer");
  container.innerHTML = "";

  for (let i = 0; i < 5; i++) {
    let index = (start + i) % phones.length;
    let p = phones[index];

    container.innerHTML += `
            <div class="product-card">
                <img src="${p.image}" alt="${p.name}">
                <h4>${p.name}</h4>
                <p>Ngày ra mắt: ${p.date}</p>
                <a href="pages/Phone_detail.php?phone=${p.id}" class="btn btn-sm btn-danger">Xem chi tiết</a>
            </div>
        `;
  }

  // Update dots
  updateDots();
}

function updateDots() {
  const dots = document.querySelectorAll(".dot-item");
  dots.forEach((dot, index) => {
    dot.classList.remove("active");
    if (index === start) {
      dot.classList.add("active");
    }
  });
}

function nextSlide() {
  start = (start + 1) % phones.length;
  render();
}

function prevSlide() {
  start = (start - 1 + phones.length) % phones.length;
  render();
}

// Handle dot clicks
document.addEventListener("DOMContentLoaded", function () {
  const dots = document.querySelectorAll(".dot-item");
  dots.forEach((dot, index) => {
    dot.addEventListener("click", function () {
      start = index;
      render();
    });
  });

  // Handle username click for admin
  const usernameEl = document.querySelector(".username");
  if (usernameEl) {
    usernameEl.style.cursor = "pointer";
    usernameEl.addEventListener("click", function () {
      const role = usernameEl.getAttribute("data-role");
      if (role === "admin") {
        window.location.href = "pages/Admin.php";
      }
    });
  }

  // Handle phone list items click
  const phoneItems = document.querySelectorAll("#phoneList .dropdown-item");
  phoneItems.forEach((item) => {
    item.addEventListener("click", function (e) {
      e.preventDefault();
      const brand = item.getAttribute("data-brand");
      window.location.href = `pages/Brands.php?brand=${brand}`;
    });
  });

  loadPhones();
});

// ======================
// SEARCH / AUTOCOMPLETE
// ======================
const searchInput = document.getElementById("productSearch");
const suggestionsEl = document.getElementById("searchSuggestions");

function showSuggestions(list) {
  suggestionsEl.innerHTML = "";
  if (!list.length) {
    suggestionsEl.innerHTML = '<div class="empty">Không tìm thấy kết quả</div>';
    suggestionsEl.style.display = "block";
    return;
  }
  list.forEach((p) => {
    const div = document.createElement("div");
    div.className = "item";
    div.innerText = `${p.name} (${p.id})`;
    div.addEventListener("click", () => {
      window.location.href = `pages/Phone_detail.php?phone=${encodeURIComponent(p.id)}`;
    });
    suggestionsEl.appendChild(div);
  });
  suggestionsEl.style.display = "block";
}

function hideSuggestions() {
  suggestionsEl.innerHTML = "";
  suggestionsEl.style.display = "none";
}

if (searchInput) {
  searchInput.addEventListener("input", function () {
    const q = this.value.trim().toLowerCase();
    if (!q) return hideSuggestions();

    // filter by id or name
    const matches = phones.filter(
      (p) => p.name.toLowerCase().includes(q) || p.id.toLowerCase().includes(q),
    );
    showSuggestions(matches.slice(0, 10));
  });

  searchInput.addEventListener("keydown", function (e) {
    if (e.key === "Escape") hideSuggestions();
  });

  document.addEventListener("click", function (e) {
    if (!e.target.closest(".search-box")) hideSuggestions();
  });
}
