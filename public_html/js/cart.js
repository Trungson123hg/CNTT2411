let cartData = [];

document.addEventListener("DOMContentLoaded", () => {
    loadCart();
});

/* =========================
   LOAD CART
========================= */
function loadCart() {
    fetch("../api/get_cart.php")
        .then(res => res.json())
        .then(data => {

            const tbody = document.getElementById("cart-body");
            const totalEl = document.getElementById("total-price");

            tbody.innerHTML = "";

            // ❌ lỗi hoặc chưa login
            if (data.status === "error") {
                tbody.innerHTML = "<tr><td colspan='4'>Lỗi tải giỏ hàng</td></tr>";
                totalEl.innerText = "0đ";
                return;
            }

            // 🛒 giỏ trống
            if (data.status === "empty") {
                tbody.innerHTML = "<tr><td colspan='4'>Giỏ hàng trống</td></tr>";
                totalEl.innerText = "0đ";
                return;
            }

            // ✅ có dữ liệu
            cartData = data.data;

            renderCart();

            totalEl.innerText = formatMoney(data.total) + "đ";
        })
        .catch(() => {
            document.getElementById("cart-body").innerHTML =
                "<tr><td colspan='4'>Lỗi server</td></tr>";
        });
}

/* =========================
   RENDER CART
========================= */
function renderCart() {

    const tbody = document.getElementById("cart-body");
    tbody.innerHTML = "";

    cartData.forEach(item => {

        const tr = document.createElement("tr");

        tr.innerHTML = `
            <td>${item.TenSP}</td>
            <td>${formatMoney(item.Gia)}đ</td>
            <td>${item.SoLuong}</td>
            <td>${item.NgayDat}</td> <!-- hiển thị ngày đặt -->
            <td>
                <button class="btn-delete" data-id="${item.IdCTDH}">
                    Xóa
                </button>
            </td>
        `;

        tbody.appendChild(tr);
    });

    addDeleteEvents();
}

/* =========================
   DELETE ITEM
========================= */
function addDeleteEvents() {
    document.querySelectorAll(".btn-delete").forEach(btn => {
        btn.onclick = function () {
            const id = this.dataset.id;
            deleteItem(id);
        };
    });
}

function deleteItem(idCTDH) {

    if (!confirm("Bạn có chắc muốn xóa?")) return;

    fetch("../api/get_cart.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `action=delete&idCTDH=${idCTDH}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            // ✅ chỉ xóa chi tiết đơn hàng, không thay đổi kho
            loadCart(); // reload giỏ
        } else {
            alert("Xóa thất bại");
        }
    })
    .catch(() => {
        alert("Lỗi server khi xóa");
    });
}

/* =========================
   FORMAT TIỀN
========================= */
function formatMoney(number) {
    return Number(number).toLocaleString("vi-VN");
}

/* =========================
   THANH TOÁN
========================= */
document.querySelector(".btn-pay").onclick = function () {

    const addressInput = document.getElementById("address");

    if (!addressInput) {
        alert("Chưa có ô nhập địa chỉ!");
        return;
    }

    const address = addressInput.value.trim();

    if (address === "") {
        alert("Vui lòng nhập địa chỉ giao hàng!");
        return;
    }

    if (!confirm("Xác nhận thanh toán?")) return;

    fetch("../api/checkout.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `address=${encodeURIComponent(address)}`
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === "success") {
            alert("Thanh toán thành công!");

            // reset input
            addressInput.value = "";

            // reload giỏ → sẽ trống
            loadCart();
        } else {
            alert("Thanh toán thất bại");
        }
    })
    .catch(() => {
        alert("Lỗi server khi thanh toán");
    });
};