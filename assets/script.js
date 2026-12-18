document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("registrationForm");
    const errorBox = document.getElementById("formError");

    if (!form || !errorBox) {
        return;
    }

    form.addEventListener("submit", function (event) {
        const fullName = document.getElementById("full_name").value.trim();
        const usn = document.getElementById("usn").value.trim();
        const email = document.getElementById("email").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const department = document.getElementById("department").value;
        const semester = document.getElementById("semester").value;
        const address = document.getElementById("address").value.trim();
        const gender = form.querySelector('input[name="gender"]:checked');

        let message = "";

        if (!fullName || !usn || !email || !phone || !department || !semester || !gender || !address) {
            message = "Please complete all required fields.";
        } else if (email.indexOf("@") === -1 || email.indexOf(".") === -1) {
            message = "Please enter a valid email address.";
        } else if (!/^[0-9]{10}$/.test(phone)) {
            message = "Phone number must be exactly 10 digits.";
        }

        if (message !== "") {
            event.preventDefault();
            errorBox.textContent = message;
        } else {
            errorBox.textContent = "";
        }
    });
});