function toggleStatus(button) {
  const userId = button.getAttribute('data-user-id');
  const currentStatus = button.classList.contains('status-on') ? 0 : 1;
  // Update the status in the database using AJAX
  $.ajax({
    url: 'users/update_status.php',
    method: 'POST',
    data: { userId: userId, status: currentStatus },
    success: function (response) {
      console.log('AJAX Response:', response);
      try {
        var parsedResponse = JSON.parse(response);
        if (parsedResponse.status === 'success') {
          console.log('Status update successful');
          updateButtonAppearance(button, currentStatus);
          showStatusChangeAlert(currentStatus);
        } else {
          console.log('Error updating status');
        }
      } catch (error) {
        console.log('Error parsing JSON:', error);
      }
    },
    error: function (xhr, status, error) {
      console.log('AJAX Error:', error);
    }
  });
}
function updateButtonAppearance(button, status) {
  console.log('Updating button appearance with status:', status);
  const iconElement = button.querySelector('i');
  const originalTitle = (status === 1) ? 'Currently Active' : 'Currently Inactive';
  if (status === 1) {
    button.classList.remove('status-off');
    button.classList.add('status-on');
    iconElement.classList.remove('fa-toggle-off');
    iconElement.classList.add('fa-toggle-on');
  } else {
    button.classList.remove('status-on');
    button.classList.add('status-off');
    iconElement.classList.remove('fa-toggle-on');
    iconElement.classList.add('fa-toggle-off');
  }
  button.setAttribute('data-original-title', originalTitle);
}



$(document).ready(function () {
  // Show the slide-in alert
  // $(".slide-alert").slideDown();

  // // Automatically close the alert after 5 seconds
  // setTimeout(function() {
  //     $(".slide-alert").slideUp();
  // }, 5000);

  // $('[data-toggle="tooltip"]').tooltip();

  // const editIcon = document.getElementById('editIcon');
  const updateButton = document.getElementById('updateButton');
  const updateForm = document.getElementById('updateForm'); // Add this line
  // let isEditMode = false;

  const originalFormData = new FormData(updateForm); // Store original form data

  // function toggleEditMode() {
  //     const formFields = document.querySelectorAll('.form-control');

  //     formFields.forEach(field => {
  //       if (field.tagName === 'INPUT' || field.tagName === 'SELECT') {
  //           if (field.type === 'date') {
  //               if (isEditMode) {
  //                   field.readOnly = true; // Prevent date picker
  //               } else {
  //                   field.readOnly = false; // Allow date picker
  //               }
  //           } else {
  //               field.readOnly = !field.readOnly;
  //           }
  //           field.classList.toggle('muted');
  //       }
  //   });
  //     // Handle role selection field by ID
  //     const roleSelect = document.getElementById('role');
  //     if (isEditMode) {
  //         roleSelect.removeAttribute('disabled');
  //     } else {
  //         roleSelect.disabled = true;
  //     }
  //     roleSelect.classList.toggle('muted');

  //     // Handle language selection field by ID
  //     const languageSelect = document.getElementById('language');
  //     if (isEditMode) {
  //         languageSelect.removeAttribute('disabled');
  //     } else {
  //         languageSelect.disabled = true;
  //     }
  //     languageSelect.classList.toggle('muted');

  //     const Toast = Swal.mixin({
  //         toast: true,
  //         position: 'bottom-end',
  //         background: '#4477CE',
  //         color: 'white',
  //         showConfirmButton: false,
  //         timer: 3000,
  //         timerProgressBar: true,
  //         didOpen: (toast) => {
  //             toast.addEventListener('mouseenter', Swal.stopTimer);
  //             toast.addEventListener('mouseleave', Swal.resumeTimer);
  //         }
  //     });

  //     if (isEditMode) {
  //         editIcon.classList.remove('text-green');
  //         editIcon.classList.add('text-grey');
  //         updateButton.style.display = 'none'; 
  //         console.log('Editing disabled');
  //         Toast.fire({
  //             icon: 'success',
  //             title: 'Editing disabled'
  //         });
  //     } else {
  //         console.log('Editing Enabled');
  //         editIcon.classList.remove('text-grey');
  //         editIcon.classList.add('text-green');
  //         updateButton.style.display = 'inline-block'; 
  //         Toast.fire({
  //             icon: 'success',
  //             title: 'Editing enabled'
  //         });
  //     }

  //     isEditMode = !isEditMode;
  // }

  // updateForm.addEventListener('submit', function (event) {
  //     const currentFormData = new FormData(updateForm);

  //     if (isEditMode && areFormDataEqual(originalFormData, currentFormData)) {
  //         event.preventDefault();
  //         console.log('No changes made. Submission prevented.');
  //     }
  // });

  // function areFormDataEqual(formData1, formData2) {
  //     for (let pair of formData1.entries()) {
  //         if (formData2.get(pair[0]) !== pair[1]) {
  //             return false;
  //         }
  //     }
  //     return true;
  // }

  editIcon.addEventListener('click', toggleEditMode);

  const formFields = document.querySelectorAll('.form-control');
  formFields.forEach(field => {
      field.addEventListener('input', () => {
          let anyFieldHasValue = Array.from(formFields).some(field => field.value.trim() !== '');
          updateButton.disabled = !anyFieldHasValue;
      });
  });
});
