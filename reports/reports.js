function clearSearchResults() {
      
    document.getElementById('student_search').value = '';


    var datalist = document.getElementById('student_list');
    while (datalist.firstChild) {
        datalist.removeChild(datalist.firstChild);
    }
}



$('#student_search').on('input', function () {
    var selectedOption = $('#student_list option[value="' + $(this).val() + '"]');
    var tabId = selectedOption.data("tabid");
    var regNumber = selectedOption.data("regnumber");
    var learnPermit = selectedOption.data("learnpermit");
    console.log("Selected Tab ID:", tabId);
    if (tabId) {
        $('#user_id').val(tabId);
    }
    if (regNumber) {
        $('#registration_number').val(regNumber);
    }
    if (learnPermit) {
        $('#learning_permit').val(learnPermit);
    }
});

$('#course_filter').on('input', function () {
    var selectedOption = $('#course_list option[value="' + $(this).val() + '"]');
    var courseId = selectedOption.data("courseid");
    console.log("Selected Course ID:", courseId);
    if (courseId) {
        $('#course_id').val(courseId);
    }
});


// Function to toggle visibility of filter input fields based on selected method
function toggleFilterInputs(selectedMethod) {
    $('.filter-input').css('display', 'none');
    if (selectedMethod === 'student') {
        $('#student_search_input').css('display', 'block');
        hideDatesAndAttributes(); 
    } else if (selectedMethod === 'course') {
        $('#course_filter_input').css('display', 'block');
        showDatesAndAttributes(); 
    } else if (selectedMethod === 'date') {
        showDatesAndAttributes(); 
    }
}

function hideDatesAndAttributes() {
    
    $('#start_date_input, #end_date_input').css('display', 'none');

    
    $('#start_date, #end_date').removeAttr('required');
}

function showDatesAndAttributes() {
  
    $('#start_date_input, #end_date_input').css('display', 'block');


    $('#start_date, #end_date').attr('required', 'required');
}

// Function to save and retrieve the selected filter method
function saveSelectedFilterMethod(selectedMethod) {
localStorage.setItem('selectedFilterMethod', selectedMethod);
}

function retrieveSelectedFilterMethod() {
return localStorage.getItem('selectedFilterMethod');
}

// Function to initialize the filter input visibility and set the selected method
function initializeFilterInputs() {
var selectedMethod = retrieveSelectedFilterMethod();
if (selectedMethod) {
    $('#filter_method').val(selectedMethod);
    toggleFilterInputs(selectedMethod);
}
}

// Attach change event listener to filter_method select
$('#filter_method').on('change', function () {
var selectedMethod = $(this).val();
saveSelectedFilterMethod(selectedMethod);
toggleFilterInputs(selectedMethod);
});

// On page load, initialize the filter input visibility and set the selected method
$(document).ready(function () {
initializeFilterInputs();
});

// Create copies of the datalist options when the page loads
var studentDatalistCopy = document.getElementById('student_list').cloneNode(true);
var courseDatalistCopy = document.getElementById('course_list').cloneNode(true);

function clearSearchParameters() {
// Clear the search input field
document.getElementById('student_search').value = '';
document.getElementById('course_filter').value = '';

// Restore the original datalist options
var studentDatalist = document.getElementById('student_list');
studentDatalist.parentNode.replaceChild(studentDatalistCopy, studentDatalist);

var courseDatalist = document.getElementById('course_list');
courseDatalist.parentNode.replaceChild(courseDatalistCopy, courseDatalist);
}

// Attach the clearSearchParameters function to the filter_method change event
document.getElementById('filter_method').addEventListener('change', function() {
clearSearchParameters();
});
