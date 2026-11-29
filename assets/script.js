/* login sayfasında şifre gösterme */
document.addEventListener("DOMContentLoaded", function () {
    const passwordInput = document.getElementById("password");
    const togglePassword = document.getElementById("togglePassword");

    togglePassword.addEventListener("click", function () {
        if (passwordInput.type === "password") {

            passwordInput.type = "text";
            togglePassword.textContent = "🔓";
        } 
        else {

            passwordInput.type = "password";
            togglePassword.textContent = "🔒";
        }
    });
});

/* ilac_list sayfasında serach bar */
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const tableRows = document.querySelectorAll("table tr");

    searchInput.addEventListener("keyup", function () {
        const value = this.value.toLowerCase();

        tableRows.forEach((row, index) => {
            if (index === 0) return; // skip table header

            const rowText = row.textContent.toLowerCase();

            row.style.display = rowText.includes(value) ? "" : "none";
        });
    });
});

/* recete_pdf yazdırma */
document.addEventListener("DOMContentLoaded", function () {
    const btnPrint = document.getElementById("btnPrint");

    if (btnPrint) {
        btnPrint.addEventListener("click", function (e) {
            e.preventDefault();
            window.print();
        });
    }
});
