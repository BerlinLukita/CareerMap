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


// ========================================
// VALIDASI USERNAME DAN EMAIL REAL-TIME
// ========================================

const registerForm = document.getElementById("registerForm");
const emailRegister = document.getElementById("emailInput");
const roleRegister = document.getElementById("roleInput");

const registrationStatus = {
    email: true,
    username: true
};

function getUsernameInput() {
    return roleRegister.value === "company"
        ? document.getElementById("companyUsernameInput")
        : document.getElementById("studentUsernameInput");
}

function showAvailability(input, message, available) {
    let messageElement = input.parentElement.querySelector(
        ".availability-message"
    );

    if (!messageElement) {
        messageElement = document.createElement("small");
        messageElement.className = "availability-message";
        input.parentElement.appendChild(messageElement);
    }

    messageElement.textContent = message;
    messageElement.style.color = available ? "green" : "red";
}

async function checkAvailability(input, type) {
    const value = input.value.trim();

    if (value === "") {
        registrationStatus[type] = false;
        showAvailability(input, "Data wajib diisi.", false);
        return false;
    }

    if (type === "email" && !input.validity.valid) {
        registrationStatus[type] = false;
        showAvailability(input, "Format email tidak valid.", false);
        return false;
    }

    if (
        type === "username" &&
        !/^[a-zA-Z0-9._-]{3,30}$/.test(value)
    ) {
        registrationStatus[type] = false;
        showAvailability(input, "Username harus 3-30 karakter.", false);
        return false;
    }

    showAvailability(input, "Memeriksa...", true);

    try {
        const response = await fetch(
            "check-registration.php?type=" +
            encodeURIComponent(type) +
            "&value=" +
            encodeURIComponent(value)
        );

        if (!response.ok) {
            throw new Error("Gagal menghubungi server.");
        }

        const result = await response.json();

        if (input.value.trim() !== value) {
            return false;
        }

        registrationStatus[type] = result.available;

        showAvailability(
            input,
            result.message,
            result.available
        );

        return result.available;

    } catch (error) {
        registrationStatus[type] = false;
        showAvailability(
            input,
            "Gagal memeriksa data. Coba lagi.",
            false
        );

        return false;
    }
}

let emailTimer;
let usernameTimer;

emailRegister.addEventListener("input", function () {
    clearTimeout(emailTimer);

    emailTimer = setTimeout(function () {
        checkAvailability(emailRegister, "email");
    }, 400);
});

document.querySelectorAll(
    "#studentUsernameInput, #companyUsernameInput"
).forEach(function (input) {
    input.addEventListener("input", function () {
        clearTimeout(usernameTimer);

        usernameTimer = setTimeout(function () {
            if (input === getUsernameInput()) {
                checkAvailability(input, "username");
            }
        }, 400);
    });
});

registerForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    const usernameInput = getUsernameInput();

    const emailValid = await checkAvailability(
        emailRegister,
        "email"
    );

    const usernameValid = await checkAvailability(
        usernameInput,
        "username"
    );

    if (!emailValid || !usernameValid) {
        alert("Email atau username tidak tersedia. Silakan periksa kembali.");
        return;
    }

    registerForm.submit();
});
