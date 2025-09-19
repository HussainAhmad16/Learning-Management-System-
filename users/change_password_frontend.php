<div class="tab-content" id="profileSettingsTabContent">
                                <div class="tab-pane fade show active" id="changePassword" role="tabpanel" aria-labelledby="changePassword-tab">
                                    <div class="mt-5 container">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <form method="post" id="changePasswordForm">
                                                    <div class="form-group mb-2 pass_show ">
                                                        <input type="password" class="form-control" id="currentPassword" name="currentPassword" placeholder="Current Password">
                                                        <div id="currentPasswordError" class="text-danger"></div>
                                                    </div>
                                                    <div class="form-group mb-2 pass_show">
                                                        <input type="password" class="form-control" id="newPassword" name="newPassword" placeholder="New Password">
                                                        <div id="newPasswordError" class="text-danger"></div>
                                                    </div>
                                                    <div class="form-group mb-2 pass_show">
                                                        <input type="password" class="form-control" id="confirmNewPassword" name="confirmNewPassword" placeholder="Confirm Password">
                                                        
                                                    </div>
                                                    <div id="confirmNewPasswordError" class="text-danger"></div>
                                                    <div class="mt-2 text-nowrap" id="responseContainer"></div>
                                                    <button type="button" id="changePasswordButton" class="btn web-button mb-5 mt-3">Change Password</button>
                                                </form>
                                               

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Add more tab content for other profile settings -->
                            </div>

                            <script>
 $(document).ready(function () {
    $('input[type="password"]').each(function () {
        var input = $(this);
        var ptxt = $("<span class='ptxt'>Show</span>");

        ptxt.on('click', function () {
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                ptxt.text('Hide');
            } else {
                input.attr('type', 'password');
                ptxt.text('Show');
            }
        });

        input.after(ptxt);
    });
});


    $("#changePasswordButton").click(function () {
        var currentPassword = $("#currentPassword").val();
        var newPassword = $("#newPassword").val();
        var confirmNewPassword = $("#confirmNewPassword").val();

        $("#currentPasswordError").text("");
        $("#newPasswordError").text("");
        $("#confirmNewPasswordError").text("");
        $("#messageContainer").empty(); 

        if (currentPassword === "") {
            $("#currentPasswordError").text("Please enter your current password").css("color", "red");
        } else if (newPassword === "") {
            $("#newPasswordError").text("Please enter a new password").css("color", "red");
        } else if (confirmNewPassword === "") {
            $("#confirmNewPasswordError").text("Please confirm your new password").css("color", "red");
        } else if (newPassword !== confirmNewPassword) {
            $("#confirmNewPasswordError").text("New password and confirmation do not match").css("color", "red");
        } else {
      
            $.ajax({
                type: "POST",
                url: "users/change_pass.php", 
                data: {
                    currentPassword: currentPassword,
                    newPassword: newPassword,
                    confirmNewPassword: confirmNewPassword
                },
                success: function (data) {
    console.log(data); 
    var response = JSON.parse(data);
    console.log(response); 

    if (response.success) {
       
        $("#currentPasswordError").text("");
        $("#newPasswordError").text("");
        $("#confirmNewPasswordError").text("");
        
      
        $("#responseContainer").html('<div class="alert alert-success alert-dismissible fade show" role="alert">' + response.success + '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
    } else {
       
        $("#responseContainer").empty();
        
     
        $("#responseContainer").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + response.error + '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
    }
}
            });
        }
    });
    </script>