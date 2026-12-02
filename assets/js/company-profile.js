(function () {
    const btnUnggahLogo =
        document.getElementById('btnUnggahLogo');

    const quickLogoInput =
        document.getElementById('quickLogoInput');

    const quickLogoForm =
        document.getElementById('quickLogoForm');

    if (btnUnggahLogo && quickLogoInput && quickLogoForm) {
        btnUnggahLogo.addEventListener('click', () => {
            quickLogoInput.click();
        });

        quickLogoInput.addEventListener('change', () => {
            if (
                quickLogoInput.files &&
                quickLogoInput.files.length > 0
            ) {
                quickLogoForm.submit();
            }
        });
    }

    const btnGantiFoto =
        document.getElementById('btnGantiFoto');

    const logoFileInput =
        document.getElementById('logoFileInput');

    const editSquarePreview =
        document.getElementById('editSquarePreview');

    if (btnGantiFoto && logoFileInput) {
        btnGantiFoto.addEventListener('click', () => {
            logoFileInput.click();
        });

        logoFileInput.addEventListener('change', () => {
            const file = logoFileInput.files &&
                logoFileInput.files[0];

            if (!file || !editSquarePreview) {
                return;
            }

            const reader = new FileReader();

            reader.onload = (ev) => {
                editSquarePreview.innerHTML =
                    '<img src="' +
                    ev.target.result +
                    '" alt="Preview Logo">';
            };

            reader.readAsDataURL(file);
        });
    }

    const btnPilihDokumen =
        document.getElementById('btnPilihDokumen');

    const verificationDocInput =
        document.getElementById('verificationDocInput');

    const selectedDocName =
        document.getElementById('selectedDocName');

    if (btnPilihDokumen && verificationDocInput) {
        btnPilihDokumen.addEventListener('click', () => {
            verificationDocInput.click();
        });

        verificationDocInput.addEventListener('change', () => {
            const file = verificationDocInput.files &&
                verificationDocInput.files[0];

            if (file && selectedDocName) {
                selectedDocName.textContent = file.name;
            }
        });
    }
})();