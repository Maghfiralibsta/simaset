"use strict";

// Tampilkan notifikasi dari server dengan SweetAlert2. Fallback hanya bila CDN tidak dapat dimuat.
const noticeEl = document.getElementById("app-notice");
if (noticeEl) {
  try {
    const notice = JSON.parse(noticeEl.textContent);
    if (notice) {
      if (window.Swal) Swal.fire({ ...notice, confirmButtonColor: "#235b78" });
      else window.alert(notice.title + "\n" + notice.text);
    }
  } catch (error) { console.error("Notifikasi tidak dapat dibaca", error); }
}

// Konfirmasi interaktif sebelum POST. Batal tidak mengirimkan formulir.
document.querySelectorAll(".delete-form").forEach((form) => {
  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (form.dataset.confirming === "yes") return;
    form.dataset.confirming = "yes";
    const nama = form.dataset.nama || "data ini";
    let confirmed;
    try {
      if (window.Swal) {
        const result = await Swal.fire({
          title: "Hapus data?",
          text: 'Data "' + nama + '" akan dihapus permanen.',
          icon: "warning", showCancelButton: true,
          confirmButtonText: "Ya, Hapus!", cancelButtonText: "Batal",
          confirmButtonColor: "#bb2d3b", cancelButtonColor: "#657784",
          focusCancel: true
        });
        confirmed = result.isConfirmed;
      } else {
        confirmed = window.confirm('Hapus data "' + nama + '"?');
      }
      if (confirmed) HTMLFormElement.prototype.submit.call(form);
    } finally {
      form.dataset.confirming = "no";
    }
  });
});
