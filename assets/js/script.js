/*************************************************
CAMPUS LOST & FOUND - ENHANCED SCRIPT & AJAX ENGINE
*************************************************/

document.addEventListener("DOMContentLoaded", function () {

    // ---------------------------------------------------
    // 1. DARK / LIGHT MODE THEME TOGGLE
    // ---------------------------------------------------
    const themeToggleBtn = document.getElementById("themeToggle");
    const currentTheme = localStorage.getItem("theme") || "light";

    document.documentElement.setAttribute("data-theme", currentTheme);
    updateThemeIcon(currentTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener("click", function () {
            const activeTheme = document.documentElement.getAttribute("data-theme");
            const newTheme = activeTheme === "dark" ? "light" : "dark";

            document.documentElement.setAttribute("data-theme", newTheme);
            localStorage.setItem("theme", newTheme);
            updateThemeIcon(newTheme);
        });
    }

    function updateThemeIcon(theme) {
        if (themeToggleBtn) {
            themeToggleBtn.textContent = theme === "dark" ? "☀️" : "🌙";
            themeToggleBtn.title = theme === "dark" ? "Switch to Light Mode" : "Switch to Dark Mode";
        }
    }

    // ---------------------------------------------------
    // 2. TOAST NOTIFICATION UTILITY
    // ---------------------------------------------------
    function showToast(message, type = "success") {
        let toast = document.querySelector(".toast-notification");
        if (!toast) {
            toast = document.createElement("div");
            toast.className = "toast-notification";
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.style.borderColor = type === "error" ? "#ef4444" : "#10b981";
        toast.classList.add("show");

        setTimeout(() => {
            toast.classList.remove("show");
        }, 3000);
    }

    // ---------------------------------------------------
    // 3. UNIVERSAL SPINNER
    // ---------------------------------------------------
    function showSpinner() {
        const spinner = document.getElementById("spinner");
        if (spinner) spinner.style.display = "block";
    }

    function hideSpinner() {
        const spinner = document.getElementById("spinner");
        if (spinner) spinner.style.display = "none";
    }

    // ---------------------------------------------------
    // 4. DEBOUNCE UTILITY FOR LIVE SEARCH
    // ---------------------------------------------------
    function debounce(func, delay = 300) {
        let timer;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => func.apply(this, args), delay);
        };
    }

    // ---------------------------------------------------
    // 5. LIVE SEARCH & PAGINATION AJAX ENGINE
    // ---------------------------------------------------
    const searchInputs = document.querySelectorAll('form.search-form input[name="search"], form[method="GET"] input[name="search"]');

    searchInputs.forEach(input => {
        const form = input.closest("form");

        // Prevent standard form submission on ENTER key if AJAX is active
        form?.addEventListener("submit", function (e) {
            e.preventDefault();
            performLiveSearch(input);
        });

        // Debounced typing listener for instant search
        input.addEventListener("input", debounce(function () {
            performLiveSearch(input);
        }, 300));
    });

    function performLiveSearch(inputElement) {
        const form = inputElement.closest("form");
        if (!form) return;

        const urlParams = new URLSearchParams(new FormData(form));
        urlParams.set("ajax", "1");
        urlParams.set("page", "1");

        const targetUrl = window.location.pathname + "?" + urlParams.toString();

        showSpinner();

        fetch(targetUrl, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
            .then(res => res.text())
            .then(html => {
                hideSpinner();

                // Check target container (ajax-container or users-table-container)
                const ajaxContainer = document.getElementById("ajax-container");
                const usersContainer = document.getElementById("users-table-container");

                const parser = new DOMParser();
                const doc = parser.parseFromString(html, "text/html");

                if (ajaxContainer) {
                    const newContent = doc.getElementById("ajax-container");
                    if (newContent) {
                        ajaxContainer.innerHTML = newContent.innerHTML;
                    }
                } else if (usersContainer) {
                    const newUsersContent = doc.getElementById("users-table-container");
                    if (newUsersContent) {
                        usersContainer.innerHTML = newUsersContent.innerHTML;
                    }
                }

                // Update browser URL
                urlParams.delete("ajax");
                history.pushState({}, "", window.location.pathname + "?" + urlParams.toString());

                // Re-bind dynamic listeners
                bindDynamicEvents();
            })
            .catch(err => {
                hideSpinner();
                console.error("AJAX Search Error:", err);
            });
    }

    // ---------------------------------------------------
    // 6. PAGINATION AJAX LINKS
    // ---------------------------------------------------
    document.addEventListener("click", function (e) {
        const pageLink = e.target.closest(".pagination a");
        if (pageLink) {
            e.preventDefault();
            const href = pageLink.getAttribute("href");

            const url = new URL(href, window.location.origin + window.location.pathname);
            url.searchParams.set("ajax", "1");

            showSpinner();

            fetch(url.toString(), {
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
                .then(res => res.text())
                .then(html => {
                    hideSpinner();
                    const ajaxContainer = document.getElementById("ajax-container");
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, "text/html");
                    const newContent = doc.getElementById("ajax-container");

                    if (ajaxContainer && newContent) {
                        ajaxContainer.innerHTML = newContent.innerHTML;
                    }

                    url.searchParams.delete("ajax");
                    history.pushState({}, "", url.pathname + url.search);
                    bindDynamicEvents();

                    // Scroll to top of list smoothly
                    ajaxContainer?.scrollIntoView({ behavior: "smooth" });
                })
                .catch(err => {
                    hideSpinner();
                    console.error("Pagination AJAX Error:", err);
                });
        }
    });

    // ---------------------------------------------------
    // 7. ACTION INTERCEPTORS (Delete, Claim, Approve, Reject, Promote, Demote)
    // ---------------------------------------------------
    function bindDynamicEvents() {
        // Re-bind image modal clicks
        bindImageModals();
        // Re-bind claim counters
        bindClaimCounters();
    }

    document.addEventListener("click", function (e) {
        // A) DELETE ACTION LINK
        const deleteLink = e.target.closest(".action-delete");
        if (deleteLink) {
            e.preventDefault();
            if (!confirm("Are you sure you want to delete this item?")) return;

            const href = deleteLink.getAttribute("href");
            const ajaxUrl = href + (href.includes("?") ? "&" : "?") + "ajax=1";
            const cardElement = deleteLink.closest(".item-card");

            showSpinner();

            fetch(ajaxUrl, { headers: { "X-Requested-With": "XMLHttpRequest" } })
                .then(res => res.json())
                .then(data => {
                    hideSpinner();
                    if (data.status === "success") {
                        showToast(data.message || "Item deleted successfully!");
                        if (cardElement) {
                            cardElement.classList.add("fade-out");
                            setTimeout(() => cardElement.remove(), 400);
                        }
                    } else {
                        showToast(data.message || "Error deleting item", "error");
                    }
                })
                .catch(err => {
                    hideSpinner();
                    console.error("Delete AJAX Error:", err);
                });
            return;
        }

        // B) APPROVE / REJECT CLAIM LINK
        const claimActionLink = e.target.closest(".action-approve, .action-reject");
        if (claimActionLink && (claimActionLink.href.includes("claims.php") || claimActionLink.href.includes("manage-claims.php"))) {
            e.preventDefault();
            const href = claimActionLink.getAttribute("href");
            const ajaxUrl = href + (href.includes("?") ? "&" : "?") + "ajax=1";
            const cardElement = claimActionLink.closest(".item-card");

            showSpinner();

            fetch(ajaxUrl, { headers: { "X-Requested-With": "XMLHttpRequest" } })
                .then(res => res.json())
                .then(data => {
                    hideSpinner();
                    if (data.status === "success") {
                        showToast(data.message);
                        if (cardElement) {
                            const statusBadge = cardElement.querySelector(".status-badge");
                            if (statusBadge) {
                                statusBadge.className = "status-badge status-" + data.action;
                                statusBadge.textContent = data.action;
                            }
                            // Toggle action buttons
                            const actionsContainer = cardElement.querySelector(".claim-actions") || cardElement;
                            if (data.action === "approved") {
                                actionsContainer.innerHTML = `
                                    <a href="${window.location.pathname}?action=rejected&claim_id=${data.claim_id}"
                                       class="action-link action-reject" data-claim-id="${data.claim_id}" data-action="rejected">
                                        Reject
                                    </a>
                                `;
                            } else {
                                actionsContainer.innerHTML = `
                                    <a href="${window.location.pathname}?action=approved&claim_id=${data.claim_id}"
                                       class="action-link action-approve" data-claim-id="${data.claim_id}" data-action="approved">
                                        Approve
                                    </a>
                                `;
                            }
                        }
                    } else {
                        showToast(data.message || "Error updating claim", "error");
                    }
                })
                .catch(err => {
                    hideSpinner();
                    console.error("Claim Action Error:", err);
                });
            return;
        }

        // C) PROMOTE / DEMOTE USER LINK
        const roleLink = e.target.closest(".action-promote, .action-demote");
        if (roleLink && roleLink.href.includes("users.php")) {
            e.preventDefault();
            const href = roleLink.getAttribute("href");
            const ajaxUrl = href + (href.includes("?") ? "&" : "?") + "ajax=1";
            const rowElement = roleLink.closest("tr");

            showSpinner();

            fetch(ajaxUrl, { headers: { "X-Requested-With": "XMLHttpRequest" } })
                .then(res => res.json())
                .then(data => {
                    hideSpinner();
                    if (data.status === "success") {
                        showToast(data.message);
                        if (rowElement) {
                            const roleBadge = rowElement.querySelector(".role-badge");
                            if (roleBadge) {
                                roleBadge.className = "role-badge role-" + data.new_role;
                                roleBadge.textContent = data.new_role;
                            }
                            const actionCell = roleLink.parentElement;
                            if (data.new_role === "admin") {
                                actionCell.innerHTML = `
                                    <a href="users.php?action=make_student&id=${data.user_id}"
                                       class="action-link action-demote" data-user-id="${data.user_id}">
                                        Demote
                                    </a>
                                `;
                            } else {
                                actionCell.innerHTML = `
                                    <a href="users.php?action=make_admin&id=${data.user_id}"
                                       class="action-link action-promote" data-user-id="${data.user_id}">
                                        Promote
                                    </a>
                                `;
                            }
                        }
                    } else {
                        showToast(data.message || "Error updating user role", "error");
                    }
                })
                .catch(err => {
                    hideSpinner();
                    console.error("Role Action Error:", err);
                });
            return;
        }
    });

    // ---------------------------------------------------
    // 8. CLAIM FORM SUBMISSION (BROWSE FOUND ITEMS)
    // ---------------------------------------------------
    document.addEventListener("submit", function (e) {
        const claimForm = e.target.closest(".claim-form");
        if (claimForm) {
            e.preventDefault();
            const formData = new FormData(claimForm);
            formData.append("ajax", "1");

            showSpinner();

            fetch("browse-found-items.php", {
                method: "POST",
                body: formData,
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
                .then(res => res.json())
                .then(data => {
                    hideSpinner();
                    if (data.status === "success") {
                        showToast(data.message);
                        const cardElement = claimForm.closest(".item-card");
                        if (cardElement) {
                            claimForm.replaceWith(Object.assign(document.createElement("span"), {
                                className: "status-badge status-approved",
                                textContent: "CLAIMED"
                            }));
                        }
                    } else {
                        showToast(data.message || "Could not submit claim.", "error");
                    }
                })
                .catch(err => {
                    hideSpinner();
                    console.error("Claim Form Error:", err);
                });
        }
    });

    // ---------------------------------------------------
    // 9. HELPER BINDINGS
    // ---------------------------------------------------
    function bindClaimCounters() {
        document.querySelectorAll("textarea[name='message']").forEach(function (textarea) {
            const counter = textarea.parentElement.querySelector(".counter");
            if (counter && !textarea.dataset.counterBound) {
                textarea.dataset.counterBound = "true";
                textarea.addEventListener("input", function () {
                    counter.textContent = textarea.value.length + " / 200";
                });
            }
        });
    }

    function bindImageModals() {
        const modal = document.getElementById("imageModal");
        const modalImage = document.getElementById("modalImage");
        const closeModal = document.getElementById("closeModal");

        if (modal && modalImage) {
            document.querySelectorAll(".item-card img, table img").forEach(img => {
                if (!img.dataset.modalBound) {
                    img.dataset.modalBound = "true";
                    img.addEventListener("click", function () {
                        modal.style.display = "flex";
                        modalImage.src = this.src;
                    });
                }
            });

            closeModal?.addEventListener("click", () => {
                modal.style.display = "none";
            });

            modal.addEventListener("click", function (e) {
                if (e.target === modal) {
                    modal.style.display = "none";
                }
            });
        }
    }

    // ---------------------------------------------------
    // 10. SIDEBAR TOGGLE
    // ---------------------------------------------------
    const toggle = document.getElementById("sidebarToggle");
    const sidebar = document.querySelector(".sidebar");

    toggle?.addEventListener("click", () => {
        sidebar?.classList.toggle("collapsed");
    });

    // Initial binding
    bindDynamicEvents();

    // Pending Claims counter polling for dashboard
    const claimCount = document.getElementById("claim-count");
    if (claimCount) {
        function loadCount() {
            fetch("/campus-lost-found/get-claim-count.php")
                .then(res => res.text())
                .then(data => {
                    const count = parseInt(data);
                    if (count > 0) {
                        claimCount.textContent = count;
                        claimCount.style.display = "inline-block";
                    } else {
                        claimCount.textContent = "";
                        claimCount.style.display = "none";
                    }
                })
                .catch(err => console.error("Claim count polling error:", err));
        }
        loadCount();
        setInterval(loadCount, 5000);
    }

});


// ---------------------------------------------------
// IMAGE PREVIEW
// ---------------------------------------------------

const imageInput = document.getElementById("image");
const preview = document.getElementById("preview");

if (imageInput && preview) {

    imageInput.addEventListener("change", function () {

        if (this.files && this.files[0]) {

            preview.src = URL.createObjectURL(this.files[0]);
            preview.style.display = "block";

        } else {

            preview.style.display = "none";

        }

    });

}