<?php
session_start();
include("../includes/head.php");
include_once("../includes/authentication.php");
$_SESSION['back_to']='';

// Retrieve the query parameters
$employee_id = isset($_GET['employee_id']) ? $_GET['employee_id'] : '';
$full_name = isset($_GET['full_name']) ? $_GET['full_name'] : '';
$mobile_number = isset($_GET['mobile_number']) ? $_GET['mobile_number'] : '';
$email = isset($_GET['email']) ? $_GET['email'] : '';
?>
<link rel="stylesheet" href="assets/css/singup.css">
</head>
<style>
    .error-text {
        color: red;
        font-size: 14px;
    }

    .dropdown-menu a:hover {
        cursor: pointer;
    }

    .toggle-user {

        border: #4477CE 2px solid !important;
        border-left: none !important;
        box-shadow: 0px 0px 0px black;
    }
    .web-button{
        border-right: none !important;
    }

    .btn-group:hover .web-button:hover + .toggle-user {
    border-bottom: #F8DE22 4px solid !important;
}



</style>

<body>
    <!-- Bootstrap Modal -->
    <div class="modal fade" id="userDetailsModal" tabindex="-1" aria-labelledby="userDetailsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userDetailsModalLabel">User Login Credentials</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>User Name:</strong> <span id="modal-username"></span></p>
                    <p><strong>Password:</strong> <span id="modal-password"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <?php
include("../includes/navbar.php");
require_once('../vendor/autoload.php');

if (isset($_POST['submit'])) {
    $mob_num = $_POST['mob_num'];
    $learning_permit = $_POST['learning_permit'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $registration_number = trim($_POST['registration_number']); // Trim whitespace
    $language = $_POST['language'];

    // Check if the user already exists in archive_users
    $archive_sql = "SELECT * FROM archive_users WHERE registration_number=?";
    $archive_stmt = $conn->prepare($archive_sql);
    $archive_stmt->bind_param("s", $registration_number);
    $archive_stmt->execute();
    $archive_result = $archive_stmt->get_result();

    if ($archive_result->num_rows > 0) {
        // User found in archive_users, display error
        echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Account Deactivated!',
            text: 'Your account has been deactivate due to inactivity since a while,to activate please reach IT,Thank you.',
        }).then(function(result) {
            if (result.isConfirmed) {
                window.location.href = 'auth/add_user';
            }
        });
        </script>";
    } else {
        // Check if the user already exists in the users table
        $sql = "SELECT * FROM users WHERE registration_number=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $registration_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            // User does not exist, proceed with insertion
            $sql = "INSERT INTO users (learning_permit, name, password, email, mob_num, registration_number, language, created_by)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "ssssssss",
                $learning_permit,
                $name,
                $password,
                $email,
                $mob_num,
                $registration_number,
                $language,
                $_SESSION['user_tab_id']
            );

            if ($stmt->execute()) {
                $newlyAddedUserId = $stmt->insert_id;
                $smsText = "Dear {$name}, Below are your Credentials to Login to DDC-LMS\nUsername:$registration_number\nPassword:$password\nClick the link to start your learning: https://lmsddc.com";
                $smsApiUrl = "https://smartsmsgateway.com/api/api_http.php";
                $smsApiUrl .= "?username=ddcelearn&password=XpjpQfV1MQ&senderid=DDC&to=$mob_num&text=" . urlencode($smsText) . "&type=text&datetime=" . urlencode(date("Y-m-d H:i:s"));

                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $smsApiUrl);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                $smsResponse = curl_exec($curl);
                curl_close($curl);
                
                echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'User Added Successfully!',
                    showCancelButton: false,
                    showConfirmButton: false,
                    timer: 1000
                }).then((result) => {
                    window.location.href = 'courses/assign_course.php?id=$newlyAddedUserId';
                });
            </script>";
            } else {
                $errorMessage = $stmt->error;
                echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Error occurred: $errorMessage',
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.location.href = 'auth/add_user';
                    }
                });
            </script>";
            }

            $stmt->close();
            $conn->close();
        } else {
            // User already exists
            echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Duplicate Registration Number!',
                text: 'A user with this registration number already exists.',
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = 'auth/add_user';
                }
            });
            </script>";
        }
    }
}

?>


   <section class="text-center">
    <div class="p-5 bg-image" style="
    background-image: url('https://mdbootstrap.com/img/new/textures/full/171.jpg');
    height: 300px;
    ">  </div>

    <div class="card mx-4 mx-md-5 shadow-5-strong" style="
    margin-top: -100px;
    background: hsla(0, 0%, 100%, 0.8);
    backdrop-filter: blur(30px);
    ">

        <div class="card-body py-5 px-md-5">

            <div class="row d-flex justify-content-start">
                <div class="logo  col-sm-4 col-md-2 col-lg-2 "><img class="img-fluid"
                        src="https://www.dubaidrivingcenter.net/images/footer_logo.png" alt="">
                </div>
                <div class="col-lg-8 col-md-8 me-sm-auto col-sm-8 mt-2">
                    <h2 class="fw-bold mb-5 text-smooth">Add User As <span type="button" id="userTypeBtn">User Type</span></h2>
                              
                </div>
            </div>

            <div class="row d-flex justify-content-center">

                <div class="col-lg-8">
                    <form id="signup-form" method="POST" onsubmit="return validateForm()">
           
                        <?php if($role === 'admin' || $role === 'super-admin' || $role==='co-admin'){?>
                        <div class="row">
                         
                            <div class="col text-end">
                                <div class="btn-group mb-3">
                                    
                                    <button type="button" class="web-button btn" id="userTypeBtn">User Type</button>
                                    <button type="button"
                                        class="toggle-user text-dark btn dropdown-toggle dropdown-toggle-split"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="visually-hidden">Toggle Dropdown</span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" data-value="learner">Learner</a></li>
                                        <li><a class="dropdown-item" data-value="other">Employee</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div> <?php  } ?>
                        <div class="row">
                            <div id="mob_num_div" class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <input type="text" id="mob_num" name="mob_num"
                                        placeholder="Enter Mobile Number in Format of +971-- or 05-- *" class="form-control"
                                        value="<?php echo htmlspecialchars($mobile_number); ?>" />
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <input type="text" id="learning_permit" name="learning_permit"
                                        placeholder="Learning Permit Number*" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                <input type="text" id="name" name="name" placeholder="Name (Maximum 25 Characters) *" class="form-control" maxlength="25" value="<?php echo htmlspecialchars($full_name); ?>" />
                                </div>
                            </div>
           
                           
                          
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">

                                    <input type="text" id="registration_number" name="registration_number"
                                        placeholder="Registration Number / Employee ID / User Name*" class="form-control"
                                        value="<?php echo htmlspecialchars($employee_id); ?>" />
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <input type="password" id="password" name="password" placeholder="Password*"
                                        class="form-control" />

                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="form-outline">
                                    <input type="password" id="confirm_password" name="confirm_password"
                                        placeholder="Confirm password*" class="form-control" />
                                    <span id="passwordError" class="error-text"></span>

                                </div>
                            </div>

                        </div>


                        <div class="form-outline mb-4">
                            <input type="email" id="email" name="email" placeholder="Email address"
                                class="form-control" value="<?php echo htmlspecialchars($email); ?>" />
                        </div>


                        <div class="form-outline mb-4">

                            <select style="   color: #999 !important;
opacity: 1;" class="form-control mb-3" id="language" name="language">
                                <option value="placeholder" disabled selected>Select the language to proceed with
                                    courses of
                                    your language</option>
                                <option value="english">English</option>
                                <option value="urdu">Urdu</option>
                                <option value="arabic">Arabic</option>
                            </select>

                            <div class=" d-flex">

                                <button type="submit" name="submit"
                                    style="border-radius: 0px !important; background-color:#1c3f7b;"
                                    class="btn text-center signup-btn w-25 text-white btn-block ms-auto mb-4">

                                    Add

                                    <i style="transform: rotate(48deg) translate(0, 0%);"
                                        class="fa-solid fa-location-arrow">
                                    </i>

                                </button>

                            </div>
<p class="text-danger mb-4">Fields marked with * are mandatory and cannot be left blank.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

    <script src="assets/js/add_user.js"></script>
    <script>
        // function goToHomePage() {

        //     <?php
        //     if ($role === 'admin' || $role === 'co-admin') {
//         echo "window.location.href = 'admin_home.php';";
//     } elseif ($role === 'learner' || $role === 'enroller') {
//         echo "window.location.href = 'home.php';";
//     } else {
//         echo "alert('Invalid role or role not specified');";
//     }
//     ?>
        // }
        $(document).ready(function () {

            var userType = 'learner';
            var buttonText = 'Learner';


            $('#learning_permit').show();
            $('#learning_permit').attr('required', 'required');
            $('#registration_number').attr('placeholder', 'Registration Number*');

            $('#userTypeBtn').text(buttonText);
            $('#mob_num_div').addClass('col-md-6');


            $('.dropdown-menu a').on('click', function () {
                userType = $(this).data('value');
                buttonText = $(this).text();


                $('#userTypeBtn').text(buttonText);


                if (userType === 'learner') {
                    $('#learning_permit').show();
                    $('#learning_permit').attr('required', 'required');
                    $('#registration_number').attr('placeholder', 'Registration Number*');
                    // Add col-12 class to mob_num_div
                    $('#mob_num_div').removeClass('col-12');
                    $('#mob_num_div').addClass('col-md-6');
                } else {

                    $('#learning_permit').hide();
                    $('#learning_permit').removeAttr('required');
                    $('#registration_number').attr('placeholder', 'Employee ID');

                    $('#mob_num_div').addClass('col-12');
                    $('#mob_num_div').removeClass('col-md-6');
                }
            });
        });




        function go_to_users() {
            window.location.href = 'users/users.php';
        }

    </script>

</body>

</html>