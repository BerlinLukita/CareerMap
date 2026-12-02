(function () {
    
    const faqDataElement = document.getElementById("faqData");
    const faqData = faqDataElement
        ? JSON.parse(faqDataElement.textContent)
        : {};

    const searchInput = document.getElementById("helpSearchInput");
    const searchBtn = document.getElementById("helpSearchBtn");
    const topicCards = document.querySelectorAll(".topic-card");
    const faqPanel = document.getElementById("faqPanel");
    const faqPanelTitle = document.getElementById("faqPanelTitle");
    const faqPanelList = document.getElementById("faqPanelList");

    function openTopicFaq(key) {
        if (!faqPanel || !faqData[key]) return;

        const item = faqData[key];

        faqPanelTitle.textContent = item.title;
        faqPanelList.innerHTML = "";

        (item.faqs || []).forEach(function (faq) {
            const faqItem = document.createElement("div");
            faqItem.className = "faq-item";

            const question = document.createElement("div");
            question.className = "faq-q";
            question.textContent = faq.q;

            const answer = document.createElement("div");
            answer.className = "faq-a";
            answer.textContent = faq.a;

            faqItem.appendChild(question);
            faqItem.appendChild(answer);
            faqPanelList.appendChild(faqItem);
        });

        faqPanel.classList.add("open");
    }

    topicCards.forEach(function (card) {
        card.addEventListener("click", function () {
            const isAlreadyActive = card.classList.contains("active");

            topicCards.forEach(function (item) {
                item.classList.remove("active");
            });

            if (!isAlreadyActive) {
                card.classList.add("active");
                openTopicFaq(card.dataset.topicKey);
            } else if (faqPanel) {
                faqPanel.classList.remove("open");
            }
        });
    });

    function filterTopics() {
        if (!searchInput) return;

        const query = searchInput.value.trim().toLowerCase();

        topicCards.forEach(function (card) {
            const text = card.dataset.searchText || "";

            card.style.display =
                query === "" || text.includes(query) ? "flex" : "none";
        });
    }

    if (searchInput) {
        searchInput.addEventListener("input", filterTopics);
    }

    if (searchBtn) {
        searchBtn.addEventListener("click", filterTopics);
    }

    const descArea = document.getElementById("description");
    const charCount = document.getElementById("charCount");

    if (descArea && charCount) {
        function updateCounter() {
            charCount.textContent = String(descArea.value.length);
        }

        descArea.addEventListener("input", updateCounter);
        updateCounter();
    }

    const dropzone = document.getElementById("uploadDropzone");
    const fileInput = document.getElementById("attachmentInput");
    const uploadMainText = document.getElementById("uploadMainText");

    if (dropzone && fileInput) {
        dropzone.addEventListener("click", function () {
            fileInput.click();
        });

        fileInput.addEventListener("change", function () {
            const file = fileInput.files && fileInput.files[0];

            if (file && uploadMainText) {
                uploadMainText.textContent = "File dipilih: " + file.name;
            }
        });
    }

    const helpSearchForm = document.getElementById("helpSearchForm");

    if (helpSearchForm) {
        helpSearchForm.addEventListener("submit", function (event) {
            event.preventDefault();
            filterTopics();
        });
    }
})();
