const photoInput = document.getElementById("photo");
const preview = document.getElementById("photo-preview");
const photoName = document.getElementById("photo-name");

if (photoInput && preview && photoName) {
    photoInput.addEventListener("change", function () {
        if (!this.files.length) return;

        const file = this.files[0];

        if (
            !["image/jpeg", "image/png"].includes(file.type) ||
            file.size > 2 * 1024 * 1024
        ) {
            alert("Foto harus JPG atau PNG dengan ukuran maksimal 2 MB.");
            this.value = "";
            photoName.textContent = "";
            return;
        }

        photoName.textContent = file.name;

        const reader = new FileReader();

        reader.onload = (e) => {
            preview.innerHTML = "";

            const img = document.createElement("img");
            img.src = e.target.result;
            img.alt = "Pratinjau foto profil";

            preview.appendChild(img);
        };

        reader.readAsDataURL(file);
    });
}
