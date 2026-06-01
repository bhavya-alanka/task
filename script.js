const button = document.querySelector(".btn");

const firstName = document.getElementById("firstName");
const lastName = document.getElementById("lastName");
const email = document.getElementById("email");
const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirmPassword");
const captcha = document.querySelector(".captcha input");

function showError(input, message) {
    const inputBox = input.parentElement;
    const error = inputBox.querySelector(".error");

    error.innerText = message;
}

function clearError(input) {
    const inputBox = input.parentElement;
    const error = inputBox.querySelector(".error");

    error.innerText = "";
}

button.addEventListener("click", function () {

    let isValid = true;

    
    if (firstName.value.trim() === "") {
        showError(firstName, "First name is required");
        isValid = false;
    } else {
        clearError(firstName);
    }


    if (lastName.value.trim() === "") {
        showError(lastName, "Last name is required");
        isValid = false;
    } else {
        clearError(lastName);
    }


    if (email.value.trim() === "") {
        showError(email, "Email is required");
        isValid = false;
    } else if (
        !email.value.includes("@") ||
        !email.value.includes(".")
    ) {
        showError(email, "Enter a valid email");
        isValid = false;
    } else {
        clearError(email);
    }


    if (password.value.trim() === "") {
        showError(password, "Password is required");
        isValid = false;
    } else if (password.value.length < 6) {
        showError(password, "Minimum 6 characters");
        isValid = false;
    } else {
        clearError(password);
    }

    
    if (confirmPassword.value.trim() === "") {
        showError(confirmPassword, "Confirm your password");
        isValid = false;
    } else if (password.value !== confirmPassword.value) {
        showError(confirmPassword, "Passwords do not match");
        isValid = false;
    } else {
        clearError(confirmPassword);
    }


    if (!captcha.checked) {
        alert("Please verify you are not a robot");
        isValid = false;
    }

    
    if (isValid) {
        alert("Registration Successful!");
    }

});