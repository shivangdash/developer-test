const EMAIL_INVALID_MESSAGE = "Please provide a valid e-mail address";
const EMAIL_REQUIRED_MESSAGE = "Email address is required";
const PASSWORD_CONFIRM_MESSAGE = 'This field value must be the same as "Password".';

const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

const getMessageNode = (input) => {
    if (!input) return null;

    const targetId = input.getAttribute("id");
    const field = input.closest(".field");

    if (targetId) {
        const matchingNode = document.querySelector(`[data-message-for="${targetId}"]`);
        if (matchingNode) {
            return matchingNode;
        }
    }

    return field?.querySelector(".field-message") || null;
};

const setMessage = (input, message) => {
    const node = getMessageNode(input);

    if (node) {
        node.textContent = message;
    }

    input.classList.toggle("input-error", Boolean(message));
    input.setAttribute("aria-invalid", message ? "true" : "false");
};

const validateEmail = (input) => {
    if (!input) return true;

    const value = input.value.trim();

    if (!value) {
        setMessage(input, EMAIL_REQUIRED_MESSAGE);
        return false;
    }

    if (!emailPattern.test(value)) {
        setMessage(input, EMAIL_INVALID_MESSAGE);
        return false;
    }

    setMessage(input, "");
    return true;
};

const validatePasswordConfirmation = (passwordInput, confirmationInput) => {
    if (!passwordInput || !confirmationInput) return true;

    const passwordValue = passwordInput.value.trim();
    const confirmationValue = confirmationInput.value.trim();

    if (!passwordValue && !confirmationValue) {
        setMessage(confirmationInput, "");
        return true;
    }

    if (!confirmationValue || passwordValue !== confirmationValue) {
        setMessage(confirmationInput, PASSWORD_CONFIRM_MESSAGE);
        return false;
    }

    setMessage(confirmationInput, "");
    return true;
};

document.addEventListener("DOMContentLoaded", () => {
    const loginForm = document.getElementById("customer-login-form");
    const registerForm = document.getElementById("customer-register-form");

    const loginEmail = document.getElementById("login_email");
    const registerEmail = document.getElementById("register_email");
    const registerPassword = document.getElementById("register_password");
    const registerPasswordConfirmation = document.getElementById("register_password_confirmation");

    if (loginEmail) {
        loginEmail.addEventListener("blur", () => validateEmail(loginEmail));
        loginEmail.addEventListener("input", () => validateEmail(loginEmail));
    }

    if (registerEmail) {
        registerEmail.addEventListener("blur", () => validateEmail(registerEmail));
        registerEmail.addEventListener("input", () => validateEmail(registerEmail));
    }

    if (registerPassword && registerPasswordConfirmation) {
        registerPassword.addEventListener("input", () => {
            validatePasswordConfirmation(registerPassword, registerPasswordConfirmation);
        });

        registerPasswordConfirmation.addEventListener("blur", () => {
            validatePasswordConfirmation(registerPassword, registerPasswordConfirmation);
        });

        registerPasswordConfirmation.addEventListener("input", () => {
            validatePasswordConfirmation(registerPassword, registerPasswordConfirmation);
        });
    }

    if (loginForm) {
        loginForm.addEventListener("submit", (event) => {
            let valid = true;

            if (loginEmail && !validateEmail(loginEmail)) {
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
    }

    if (registerForm) {
        registerForm.addEventListener("submit", (event) => {
            let valid = true;

            if (registerEmail && !validateEmail(registerEmail)) {
                valid = false;
            }

            if (
                registerPassword &&
                registerPasswordConfirmation &&
                !validatePasswordConfirmation(registerPassword, registerPasswordConfirmation)
            ) {
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
    }
});
