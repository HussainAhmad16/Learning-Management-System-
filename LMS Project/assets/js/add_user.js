function showValidationAlert(message) {
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        text: message
    });
}
function validateForm() {
    var NameField = document.getElementById("name");
  

    var passwordField = document.getElementById("password");
    var registrationNumberField = document.getElementById("registration_number");
    var languageField = document.getElementById("language");
    var passwordConfirmField = document.getElementById("confirm_password");
    var NameValue = NameField.value.trim();
    
  
    var passwordValue = passwordField.value.trim();
    var registrationNumberValue = registrationNumberField.value.trim();
    var languageValue = languageField.value.trim();
    var passwordConfirmValue = passwordConfirmField.value.trim();
    var passwordError = document.getElementById("passwordError");
    if (
        NameValue === "" ||
  
        passwordValue === "" ||
        registrationNumberValue === "" ||
        languageValue === ""
    ) {
        showValidationAlert("Please fill in all required fields.");
        return false; // Prevent form submission
    }
    if (passwordValue !== passwordConfirmValue) {
        passwordError.textContent = "Passwords do not match !";
        return false; // Prevent form submission
    }

    return true; // Allow form submission
}
function showHomeConfirmation() {
    Swal.fire({
        icon: 'question',
        title: 'Go Back ?',
        text: 'Are you sure you want to leave and cancel the registration process?',
        showCancelButton: true,
        confirmButtonText: 'Yes, go Back',
        cancelButtonText: 'No, stay here',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            goToHomePage();
        }
    });
}
function goToHomePage() {
    window.location.href = 'users/users.php';
}