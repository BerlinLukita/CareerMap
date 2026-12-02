(function () {
    
    const description = document.getElementById("deskripsi");
    const counter = document.getElementById("cm-count");

    if (description && counter) {
        description.addEventListener("input", function () {
            counter.textContent = this.value.length;
        });
    }

    const fileInput = document.getElementById("lampiran");
    const fileLabel = document.getElementById("cm-file-label");

    if (fileInput && fileLabel) {
        fileInput.addEventListener("change", function () {
            if (!this.files.length) return;

            const file = this.files[0];

            const allowedTypes = [
                "image/jpeg",
                "image/png",
                "application/pdf"
            ];

            const maxSize = 5 * 1024 * 1024;

            if (
                !allowedTypes.includes(file.type) ||
                file.size > maxSize
            ) {
                alert(
                    "File harus JPG, PNG, atau PDF dengan ukuran maksimal 5 MB."
                );

                this.value = "";

                fileLabel.textContent =
                    "Unggah file pendukung (screenshot, dokumen, dll.)";

                return;
            }

            fileLabel.textContent = file.name;
        });
    }
})();