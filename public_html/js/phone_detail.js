let phonedetail = [];

async function loadPhones() {
    const response = await fetch("../api/get_phone_detail.php");
    phonedetail = await response.json();

    const params = new URLSearchParams(window.location.search);
    const phone = params.get("phone");
    const data = phonedetail.find(p => p.id === phone);

    if (!data) return;

    // Hiển thị thông tin điện thoại
    document.getElementById("image").src = data.image;
    document.getElementById("name").innerText = data.name;
    document.getElementById("brand").innerText = data.brand;
    document.getElementById("price").innerText = data.price;
    document.getElementById("date").innerText = data.date;
    document.getElementById("quantity").innerText = data.soluong; // hiển thị tồn kho thật

    // Mô tả
    const ul = document.getElementById("description");
    ul.innerHTML = "";
    let desc = [
        "Màn hình: " + data.screen,
        "Công nghệ màn hình: " + data.screenTech,
        "Camera: " + data.camera,
        "Chip: " + data.chip,
        "Bộ nhớ trong: " + data.storage,
        "RAM: " + data.ram,
        "Pin: " + data.battery,
        "Độ phân giải: " + data.screenRes,
        "Tính năng màn hình: " + data.screenFeatures
    ];
    desc.forEach(d => {
        let li = document.createElement("li");
        li.innerText = d;
        ul.appendChild(li);
    });

    // Khởi tạo nút tăng/giảm số lượng
    initQuantity(data.soluong);

    const addBtn = document.querySelector("button[onclick='registerCustomer()']");
    addBtn.onclick = async function () {
        const quantityInput = document.getElementById("order-quantity");
        const quantity = parseInt(quantityInput.value);

        if (quantity <= 0) {
            alert("Vui lòng chọn số lượng lớn hơn 0!");
            return;
        }

        // Lấy productId
        const productId = phone;

        const formData = new FormData();
        formData.append("productId", productId);
        formData.append("quantity", quantity);

        try {
            const response = await fetch("../api/add_to_cart.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (result.status === "success") {
                alert("Đã thêm vào giỏ hàng!");

                // Reset input
                quantityInput.value = 0;

                // Cập nhật maxQuantity cho nút tăng/giảm
                maxQuantity = result.remaining;

                document.getElementById("increase").disabled = maxQuantity <= 0;
            } else {
                alert(result.message);
            }

        } catch (err) {
            console.error(err);
            alert("Có lỗi xảy ra, vui lòng thử lại!");
        }
    };
}

loadPhones();