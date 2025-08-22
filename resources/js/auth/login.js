document.addEventListener("DOMContentLoaded", function () {
    // Add animation to form elements
    const formControls = document.querySelectorAll(".form-control");
    formControls.forEach((control) => {
        control.addEventListener("focus", function () {
            this.previousElementSibling.style.backgroundColor = "#e9ecef";
        });

        control.addEventListener("blur", function () {
            this.previousElementSibling.style.backgroundColor = "#f8f9fa";
        });
    });

    // Password visibility toggle (optional)
    const passwordInput = document.getElementById("password");
    const togglePassword = document.createElement("span");
    togglePassword.className = "input-group-text bg-light cursor-pointer";
    togglePassword.innerHTML = '<i class="fas fa-eye"></i>';
    togglePassword.addEventListener("click", function () {
        const type =
            passwordInput.getAttribute("type") === "password"
                ? "text"
                : "password";
        passwordInput.setAttribute("type", type);
        this.innerHTML =
            type === "password"
                ? '<i class="fas fa-eye"></i>'
                : '<i class="fas fa-eye-slash"></i>';
    });

    if (passwordInput) {
        passwordInput.parentNode.appendChild(togglePassword);
    }
});
