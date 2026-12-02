function selectRole(selectedRole) {
    document.getElementById("roleInput").value = selectedRole;

    document.querySelectorAll(".role-tab").forEach(tab => {
        const isSelected = tab.dataset.role === selectedRole;

        tab.classList.toggle("active", isSelected);
        tab.classList.toggle("inactive", !isSelected);
    });

    const isCompany = selectedRole === "company";

    document.getElementById("roleHelper").style.display =
        isCompany ? "block" : "none";

    document.getElementById("companyNote").style.display =
        isCompany ? "block" : "none";

    document.getElementById("nameLabel").textContent =
        isCompany ? "Nama Perusahaan" : "Nama Lengkap";

    document.getElementById("nameInput").placeholder =
        isCompany
            ? "Contoh: PT Teknologi Nusantara"
            : "Nama sesuai identitas";

    document.getElementById("emailLabel").textContent =
        isCompany ? "Email Perusahaan" : "Email UAJY / Email Aktif";

    document.getElementById("emailInput").placeholder =
        isCompany ? "hr@perusahaan.co.id" : "nama@email.com";

    document.getElementById("submitBtn").textContent =
        isCompany ? "Buat Akun Perusahaan" : "Buat Akun";

    document.querySelectorAll(".student-only").forEach(el => {
        el.style.display = isCompany ? "none" : "flex";
    });

    document.querySelectorAll(".company-only").forEach(el => {
        el.style.display = isCompany ? "flex" : "none";
    });

    document.getElementById("studentUsernameInput").required = !isCompany;
    document.getElementById("nimInput").required = !isCompany;
    document.getElementById("prodiInput").required = !isCompany;

    document.getElementById("phoneInput").required = isCompany;
    document.getElementById("industryInput").required = isCompany;
    document.getElementById("addressInput").required = isCompany;
    document.getElementById("companyUsernameInput").required = isCompany;
}

function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);

    input.type = input.type === "password" ? "text" : "password";

    btn.classList.toggle("active", input.type === "text");
}

const passwordInput = document.getElementById("passwordInput");
const confirmPasswordInput = document.getElementById("confirmPasswordInput");

const passwordError = document.getElementById("passwordError");
const confirmPasswordError = document.getElementById("confirmPasswordError");

function validatePasswords() {
    const pwd = passwordInput.value;
    const confirmPwd = confirmPasswordInput.value;

    if (pwd.length > 0 && pwd.length < 8) {
        passwordInput.classList.add("input-error");
        passwordError.textContent = "Kata sandi minimal 8 karakter.";
    } else {
        passwordInput.classList.remove("input-error");
        passwordError.textContent = "";
    }

    if (confirmPwd.length > 0 && pwd !== confirmPwd) {
        confirmPasswordInput.classList.add("input-error");
        confirmPasswordError.textContent = "Konfirmasi kata sandi tidak cocok.";
    } else {
        confirmPasswordInput.classList.remove("input-error");
        confirmPasswordError.textContent = "";
    }
}

passwordInput.addEventListener("input", validatePasswords);
confirmPasswordInput.addEventListener("input", validatePasswords);