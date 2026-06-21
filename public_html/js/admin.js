document.addEventListener("DOMContentLoaded", () => {
    const addBtn = document.getElementById("btnAddPhone");
    const overlay = document.getElementById("addPhoneOverlay");
    const form = document.getElementById("addPhoneForm");

    // =========================
    // MỞ POPUP
    // =========================
    addBtn.onclick = () => {
        overlay.style.display = "flex";
        loadBrands();
    };

    // =========================
    // ĐÓNG POPUP
    // =========================
    window.closeAddPopup = () => {
        overlay.style.display = "none";
        form.reset();
    };

    overlay.onclick = (e) => {
        if(e.target === overlay){
            closeAddPopup();
        }
    };

    // =========================
    // LOAD DANH SÁCH HÃNG
    // =========================
    async function loadBrands() {
        const select = document.getElementById("brandSelect");
        select.innerHTML = '<option value="">-- Chọn Hãng --</option>';
        try {
            const res = await fetch("../api/getbrand.php?popup=true");
            const data = await res.json();
            if(data.status === "success" && data.brands){
                data.brands.forEach(b => {
                    const option = document.createElement("option");
                    option.value = b;
                    option.textContent = b;
                    select.appendChild(option);
                });
            }
        } catch(err){
            console.error("Lỗi tải danh sách hãng", err);
        }
    }

    // =========================
    // VALIDATE TRƯỚC KHI THÊM
    // =========================
    form.addEventListener("submit", async function(e){
        e.preventDefault();

        const gia = parseInt(form.gia.value);
        const soluong = parseInt(form.soluong.value);

        if(isNaN(gia) || gia < 3000000){
            alert("Giá phải là số và >= 3,000,000đ");
            form.gia.focus();
            return;
        }

        if(isNaN(soluong) || soluong <= 0){
            alert("Số lượng phải là số nguyên lớn hơn 0");
            form.soluong.focus();
            return;
        }

        // Nếu hợp lệ → gửi lên server
        const formData = new FormData(form);
        try{
            const res = await fetch("../api/add_phone.php", {
                method: "POST",
                body: formData
            });
            const data = await res.json();
            if(data.status === "success"){
                alert("Thêm điện thoại thành công");
                closeAddPopup();
                loadAdminData();
            } else {
                alert("Lỗi: " + data.message);
            }
        } catch(err){
            alert("Lỗi server khi thêm");
        }
    });

    // =========================
    // LOAD ADMIN DATA
    // =========================
    async function loadAdminData() {
        try{
            const res = await fetch("../api/get_admin.php");
            const data = await res.json();
            if(data.status !== "success"){
                alert("Lỗi tải dữ liệu Admin");
                return;
            }
            renderPhones(data.phones);
            renderDetails(data.details);
            renderOrders(data.orders);
        } catch(err){
            console.error(err);
            alert("Lỗi kết nối server");
        }
    }

    // =========================
    // RENDER PHONES
    // =========================
    function renderPhones(phones){
        const table = document.getElementById("phoneTable");
        table.innerHTML = "";
        phones.forEach(p=>{
            table.innerHTML += `
            <tr>
                <td>${p.id}</td>
                <td>${p.ten}</td>
                <td>${p.hang}</td>
                <td>${p.nam}</td>
                <td>${formatMoney(p.gia)}</td>
                <td>${p.soluong}</td>
                <td><button class="btn-delete" data-id="${p.id}" data-type="phone">Xóa</button></td>
            </tr>`;
        });
        addDeleteEvents();
    }

    // =========================
    // RENDER DETAILS
    // =========================
    function renderDetails(details){
        const table = document.getElementById("detailTable");
        table.innerHTML = "";
        details.forEach(d=>{
            table.innerHTML += `
            <tr>
                <td>${d.id}</td>
                <td>${d.manhinh}</td>
                <td>${d.congnghe}</td>
                <td>${d.camera}</td>
                <td>${d.chip}</td>
                <td>${d.bonho}</td>
                <td>${d.ram}</td>
                <td>${d.pin}</td>
                <td>${d.dophangiai}</td>
                <td>${d.tinhnang}</td>
            </tr>`;
        });
    }

    // =========================
    // RENDER ORDERS
    // =========================
    function renderOrders(orders){
        const table = document.getElementById("orderTable");
        table.innerHTML = "";
        orders.forEach(o=>{
            table.innerHTML += `
            <tr>
                <td>${o.idhd}</td>
                <td>${o.username}</td>
                <td>${o.sdt}</td>
                <td>${o.diachi}</td>
                <td>${o.ngaydat}</td>
            </tr>`;
        });
    }

    // =========================
    // FORMAT TIỀN
    // =========================
    function formatMoney(num){
        return Number(num).toLocaleString("vi-VN")+"đ";
    }

    // =========================
    // XÓA
    // =========================
    function addDeleteEvents(){
        document.querySelectorAll(".btn-delete").forEach(btn=>{
            btn.onclick = async function(){
                const id = btn.dataset.id;
                const type = btn.dataset.type;
                if(!confirm("Bạn có chắc muốn xóa?")) return;
                try{
                    const res = await fetch(`../api/delete_${type}.php`,{
                        method:"POST",
                        headers:{"Content-Type":"application/x-www-form-urlencoded"},
                        body:`id=${encodeURIComponent(id)}`
                    });
                    const data = await res.json();
                    if(data.status==="success"){
                        loadAdminData();
                    } else alert(data.message || "Xóa thất bại");
                } catch(err){
                    alert("Lỗi server khi xóa");
                }
            };
        });
    }

    // =========================
    // LOAD LẦN ĐẦU
    // =========================
    loadAdminData();
});