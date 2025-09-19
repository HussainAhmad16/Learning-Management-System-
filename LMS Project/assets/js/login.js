function showHomeConfirmation() {
    Swal.fire({
        icon: 'question',
        title: 'Go to Home Page?',
        text: 'Are you sure you want to go to the home page?',
        showCancelButton: true,
        confirmButtonText: 'Yes, go to home!',
        cancelButtonText: 'No, stay here',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            goToHomePage();
        }
    });
}

function goToHomePage() {
    // Replace 'home.php' with the actual URL of your home page
    window.location.href = '././home.php';
}


function showValidationAlert(message) {
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        text: message
    });
}



function validateForm() {
    var userField = document.getElementById("user");
    var passwordField = document.getElementById("password");
    var userValue = userField.value.trim();
    var passwordValue = passwordField.value.trim();

    if (passwordValue === "" && userValue === "") {
        showValidationAlert("Please fill in the Required fields.");
        return false; // Prevent form submission
    } else if (userValue === "") {
        showValidationAlert("Please fill in the User ID / Registration ID field.");
        return false; // Prevent form submission
    } else if (passwordValue === "") {
        showValidationAlert("Please fill in the Password field.");
        return false; // Prevent form submission
    }

    return true; // Allow form submission
}