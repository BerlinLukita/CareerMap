const cvInput = document.getElementById("cv");
const cvSubmit = document.getElementById("cv-submit");

if (cvInput && cvSubmit) {
    cvInput.addEventListener("change", function () {
        if (!this.files.length) {
            cvSubmit.hidden = true;
            return;
        }

        const file = this.files[0];

        if (
            file.type !== "application/pdf" ||
            file.size > 5 * 1024 * 1024
        ) {
            alert("Pilih file PDF dengan ukuran maksimal 5 MB.");

            this.value = "";
            cvSubmit.hidden = true;
            return;
        }

        cvSubmit.hidden = false;
    });
}