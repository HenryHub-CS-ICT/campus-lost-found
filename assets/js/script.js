
//// Password Validation (Registration Page)

const regForm = document.querySelector("form");

if (regForm && document.getElementById("confirm_password")) { // not every page has the registration form 
// or confirm password input; also avoiding page breaks in case of multiple forms

    regForm.addEventListener("submit", function(e) {

        const password =
            document.querySelector('input[name="password"]').value;

        const confirm =
            document.getElementById("confirm_password").value;

        if (password !== confirm) {
            alert("Passwords do not match.");
            e.preventDefault();
        }

    });

}

//// Claim Message Character Counter (Browse Found Items Page)

if (document.querySelector("textarea[name='message']")) { // not every page has the claim form

    document.querySelectorAll("textarea[name='message']").forEach(function(textarea) {

        const counter =
            textarea.parentElement.querySelector(".counter");

        textarea.addEventListener("input", function() {

            if (counter) {
                counter.textContent = textarea.value.length + " / 200";
            }

        });

    });

}


//// Image Preview (Lost and Found Item Posting Forms)

const imageInput = document.getElementById("image");

if (imageInput) {

    imageInput.addEventListener("change", function() {

        const file = this.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function(e) {

                const preview = document.getElementById("preview");

                preview.src = e.target.result;
                preview.style.display = "block";

            };

            reader.readAsDataURL(file);

        }

    });

}


//// Pending Claims Notification (Dashboard Page)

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

            });

    }

    loadCount();
    setInterval(loadCount, 5000); // AJAX + timer = “live updating system”
}


//// Image Modal

const modal = document.getElementById("imageModal");
const modalImage = document.getElementById("modalImage");
const closeModal = document.getElementById("closeModal");

if (modal && modalImage) {

    document.querySelectorAll(".item-card img").forEach(img => {

        img.addEventListener("click", function() {

            modal.style.display = "flex";
            modalImage.src = this.src;

        });

    });

    closeModal?.addEventListener("click", () => { // Optional chaining, 
    // reducing risk of termination due to missing elements.

        modal.style.display = "none";

    });

    modal.addEventListener("click", function(e) {

        if (e.target === modal) {

            modal.style.display = "none";

        }

    });

}


//// Toggle Sidebar

const toggle = document.getElementById("sidebarToggle");

const sidebar = document.querySelector(".sidebar");

toggle?.addEventListener("click", () => { 

    sidebar.classList.toggle("collapsed");

});


//// Universal Loading Spinner (All Pages with Forms or AJAX)

function showSpinner() {
    const spinner = document.getElementById("spinner");
    if (spinner) spinner.style.display = "block";
}

function hideSpinner() {
    const spinner = document.getElementById("spinner");
    if (spinner) spinner.style.display = "none";
}

// Example usage: Show spinner during AJAX operations
/*
showSpinner();

xhr.onload = function () {
    document.getElementById("results").innerHTML = this.responseText;
    hideSpinner();
};
*/

// Show spinner on form submissions

document.querySelectorAll("form").forEach(function(form) { // Not only the 1st form of the page
    form.addEventListener("submit", function() {
        showSpinner();
    });
});

//////////////////////////////////////////////////////



