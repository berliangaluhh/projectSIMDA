const notifBtn = document.getElementById("notifBtn");
const notifPopup = document.getElementById("notifPopup");
const closeNotif = document.getElementById("closeNotif");

// Buka popup
notifBtn.addEventListener("click", () => {
    notifPopup.style.display = "flex";

    fetch("/notifikasi/get")
        .then(res => res.json())
        .then(data => {
            let list = "";

            if (data.length === 0) {
                list = "<p class='text-center text-muted'>Tidak ada notifikasi baru</p>";
            } else {
                data.forEach(item => {
                    list += `
                        <div class="notif-item" onclick="openNotif(${item.id}, ${item.id_permintaan})">
                            <p><strong>${item.judul ?? 'Notifikasi'}</strong></p>
                            <small>${item.created_at}</small>
                        </div>
                    `;
                });
            }

            document.getElementById("notifList").innerHTML = list;
        });
});

// Tutup popup
closeNotif.addEventListener("click", () => {
    notifPopup.style.display = "none";
});

// Klik luar menutup popup
notifPopup.addEventListener("click", (e) => {
    if (e.target === notifPopup) {
        notifPopup.style.display = "none";
    }
});

// Klik notifikasi: update status → redirect
function openNotif(id_notif, id_permintaan) {

    // Ubah status menjadi sudah dibaca
    fetch("/notifikasi/read/" + id_notif, {
        method: "POST"
    })
    .then(() => {
        // Setelah status diperbarui → buka halaman validasi
        window.location.href = "/permintaan/validasi/" + id_permintaan;
    });
}
