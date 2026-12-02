(function () {
    const modal = document.getElementById('cvModalBackdrop');
    const closeBtn = document.getElementById('cvCloseBtn');
    const downloadBtn = document.getElementById('cvDownloadBtn');

    
    document.querySelectorAll('[data-open-cv="1"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const pdfFrame = document.getElementById('cvPdfFrame');
            const pdfEmpty = document.getElementById('cvPdfEmpty');
            const cvUrl = btn.dataset.cvUrl || '';

            if (cvUrl !== '') {
                pdfFrame.src = cvUrl;
                pdfFrame.style.display = 'block';
                pdfEmpty.style.display = 'none';

                downloadBtn.href = cvUrl;
                downloadBtn.style.pointerEvents = 'auto';
                downloadBtn.style.opacity = '1';
            } else {
                pdfFrame.src = 'about:blank';
                pdfFrame.style.display = 'none';
                pdfEmpty.style.display = 'block';

                downloadBtn.href = '#';
                downloadBtn.style.pointerEvents = 'none';
                downloadBtn.style.opacity = '0.6';
            }

            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    function closeModal() {
        if (!modal) return;

        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }

    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });
    }

    const triggerBtn = document.getElementById('statusTriggerBtn');
    const dropdownMenu = document.getElementById('statusDropdownMenu');
    const triggerText = document.getElementById('statusTriggerText');
    const hiddenInput = document.getElementById('selectedStatusInput');

    if (triggerBtn && dropdownMenu && hiddenInput) {
        triggerBtn.addEventListener('click', (e) => {
            e.stopPropagation();

            const isOpen = dropdownMenu.classList.toggle('open');

            triggerBtn.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        });

        document.querySelectorAll('.status-option-btn').forEach((opt) => {
            opt.addEventListener('click', () => {
                document.querySelectorAll('.status-option-btn').forEach((o) => {
                    o.classList.remove('selected');
                });

                opt.classList.add('selected');
                hiddenInput.value = opt.dataset.value;
                triggerText.textContent = opt.dataset.label;
                triggerText.classList.remove('placeholder-text');

                dropdownMenu.classList.remove('open');

                triggerBtn.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('click', () => {
            dropdownMenu.classList.remove('open');
            triggerBtn.setAttribute('aria-expanded', 'false');
        });
    }
})();