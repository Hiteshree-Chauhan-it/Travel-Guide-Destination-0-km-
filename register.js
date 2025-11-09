document.addEventListener("DOMContentLoaded", function () {

    const registerForm = document.getElementById("registerForm");

    const nameInput = document.getElementById("registerusername"); // Your Name
    const emailInput = document.getElementById("registeremail");
    const passwordInput = document.getElementById("registerpassword");
    const confirmInput = document.getElementById("registerconfirm");

    const nameError = document.getElementById("usernameError");
    const emailError = document.getElementById("emailError");
    const passwordError = document.getElementById("passwordError");
    const confirmError = document.getElementById("confirmError");

    const strengthBar = document.getElementById("strengthBar");
    const strengthText = document.getElementById("strengthText");

    const popup = document.getElementById("popup");
    const closePopup = document.getElementById("close-popup");

    // Password Strength Checker
    passwordInput.addEventListener("input", function () {
        let password = passwordInput.value;
        let strength = 0;

        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        switch (strength) {
            case 0:
                strengthBar.style.width = "0%";
                strengthBar.style.background = "transparent";
                strengthText.textContent = "";
                break;
            case 1:
                strengthBar.style.width = "25%";
                strengthBar.style.background = "red";
                strengthText.textContent = "Weak";
                strengthText.style.color = "red";
                break;
            case 2:
                strengthBar.style.width = "50%";
                strengthBar.style.background = "orange";
                strengthText.textContent = "Fair";
                strengthText.style.color = "orange";
                break;
            case 3:
                strengthBar.style.width = "75%";
                strengthBar.style.background = "blue";
                strengthText.textContent = "Strong";
                strengthText.style.color = "blue";
                break;
            case 4:
                strengthBar.style.width = "100%";
                strengthBar.style.background = "green";
                strengthText.textContent = "Very Strong";
                strengthText.style.color = "green";
                break;
        }
    });

    // Form Submission
    registerForm.addEventListener("submit", function (event) {
        let valid = true;

        // Clear previous errors
        nameError.textContent = "";
        emailError.textContent = "";
        passwordError.textContent = "";
        confirmError.textContent = "";

        const name = nameInput.value.trim();
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        const confirmPassword = confirmInput.value;

        // Name validation
        if (!/^[A-Za-z]+ [A-Za-z]+$/.test(name)) {
            nameError.textContent = "Please enter your full name (first and last)";
            valid = false;
        }

        // Email validation
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            emailError.textContent = "Please enter a valid email";
            valid = false;
        }

        // Password validation
        if (password.length < 8) {
            passwordError.textContent = "Password must be at least 8 characters";
            valid = false;
        }

        if (password !== confirmPassword) {
            confirmError.textContent = "Passwords do not match";
            valid = false;
        }

        if (!valid) {
            event.preventDefault(); // Stop submission
            return;
        }

        // Show popup for UX
        popup.querySelector("p").textContent = "Registered Successfully!";
        popup.classList.remove("hidden");
        popup.style.display = "block";

        // Close popup and submit form after user clicks
        closePopup.addEventListener("click", function () {
            popup.classList.add("hidden");
            popup.style.display = "none";
            registerForm.submit(); // Submit to PHP
        });

        event.preventDefault(); // Prevent auto-submit to show popup first
    });

});
