function showMessage(message) {
    const messageElement = document.getElementById("message");
    if (messageElement) {
        messageElement.textContent = message;
    }
}

// Toggle provider fields on registration page
const roleButtons = document.getElementsByName("role");
const providerFields = document.getElementById("providerFields");

function updateProviderFields() {
    if (!providerFields) {
        return;
    }

    const isProvider = Array.from(roleButtons).some(
        (button) => button.value === "provider" && button.checked
    );
    providerFields.classList.toggle("hidden", !isProvider);
}

for (const button of roleButtons) {
    button.addEventListener("change", updateProviderFields);
}
updateProviderFields();

// Show / hide password inputs
const toggleButtons = document.querySelectorAll(".toggle-pass");

for (const button of toggleButtons) {
    button.addEventListener("click", function () {
        const target = document.getElementById(this.dataset.target);
        if (!target) {
            return;
        }

        const showPassword = target.type === "password";
        target.type = showPassword ? "text" : "password";
        this.textContent = showPassword ? "Hide" : "Show";
    });
}

// Update password strength bar
const passwordInput = document.getElementById("password");
const strengthBar = document.getElementById("strengthBar");

if (passwordInput && strengthBar) {
    passwordInput.addEventListener("input", function () {
        if (this.value.length < 4) {
            strengthBar.style.width = "20%";
        } else if (this.value.length < 8) {
            strengthBar.style.width = "50%";
        } else {
            strengthBar.style.width = "100%";
        }
    });
}

// Handle login submission
const loginForm = document.getElementById("loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const identifier = document.getElementById("identifier").value.trim();
        const password = document.getElementById("password").value;

        if (identifier === "" || password === "") {
            showMessage("Please enter your email or phone and password.");
            return;
        }

        const loginButton = loginForm.querySelector("button[type='submit']");
        loginButton.disabled = true;
        loginButton.textContent = "Logging in...";

        try {
            const response = await fetch("php/login.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ identifier, password })
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                showMessage(result.message || "Login failed.");
                return;
            }

            window.location.href = "shops.html";
        } catch (error) {
            showMessage("Unable to connect to the server.");
            console.error("Login error:", error);
        } finally {
            loginButton.disabled = false;
            loginButton.textContent = "Log in";
        }
    });
}
