
document.addEventListener("DOMContentLoaded", function () {

    var modal = document.getElementById("deleteModal");
    var savedIdInput = document.getElementById("deleteSavedId");
    var deleteButtons = document.querySelectorAll(".delete-button");
    var cancelButton = document.getElementById("cancelDeleteButton");

    // Pastikan elemen modal tersedia
    if (!modal || !savedIdInput) {
        return;
    }

    // Membuka modal ketika ikon tempat sampah diklik
    deleteButtons.forEach(function (button) {

        button.addEventListener("click", function (event) {

            event.preventDefault();

            var savedId = this.getAttribute("data-saved-id");

            savedIdInput.value = savedId;

            modal.classList.add("show");

            document.body.classList.add("modal-open");

        });

    });

    // Menutup modal
    function closeDeleteModal() {

        modal.classList.remove("show");

        document.body.classList.remove("modal-open");

        savedIdInput.value = "";

    }

    // Tombol batal
    if (cancelButton) {

        cancelButton.addEventListener("click", function () {

            closeDeleteModal();

        });

    }

    // Klik area luar modal untuk menutup
    modal.addEventListener("click", function (event) {

        if (event.target === modal) {

            closeDeleteModal();

        }

    });

    // Tombol Escape untuk menutup modal
    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            closeDeleteModal();

        }

    });

});
