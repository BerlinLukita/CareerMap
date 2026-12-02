const cvInput = document.getElementById("cv");
const cvFileName = document.getElementById("cvFileName");

if (cvInput && cvFileName) {
    cvInput.addEventListener("change", function () {
        if (this.files.length > 0) {
            cvFileName.textContent = this.files[0].name;
        } else {
            cvFileName.textContent = "";
        }
    });
}
