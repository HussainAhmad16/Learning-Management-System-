<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DDC-LMS Multi Log Restrict</title>
     <script src="https://kit.fontawesome.com/c54da6d521.js" crossorigin="anonymous"></script>
    <!-- Add Bootstrap CSS link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #343a40; /* Dark background color */
            color: #ffffff; /* Light text color */
        }

        .alert {
            width: 90%;
            padding: 20px;
            margin-bottom: 20px;
            border: 2px solid #dc3545;
            border-radius: 10px;
            background-color: #721c24; /* Darker background color for the alert */
            color: #ffffff;
        }

        .alert button.close {
            color: #ffffff;
        }

        .alert button.close:hover {
            color: #dc3545;
        }

        .retry-button {
            background-color: #28a745; /* Green color for the retry button */
            color: #ffffff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .retry-button:hover {
            background-color: #218838; /* Darker green on hover */
              color: #ffffff;
              text-decoration: none;
              
        }
    </style>
</head>
<body>


<div class="alert alert-warning alert-dismissible fade show  w-md-75 w-lg-75 w-xl-75 w-xxl-75" role="alert">
    <div class="row text-center">
        <i class="fas mx-auto fs-1 fa-exclamation-triangle"></i>
        <strong>Warning</strong>
    </div>

    <div class="row text-center mt-2">
        <span>You cannot log in on the same browser in multiple tabs. Please logout or close the additional tab and try logging in again.</span>
    </div>
</div>



<!-- Retry Button -->
<a class="retry-button  " href="http://lmsddc.com">Retry</a>

<!-- Add Bootstrap JS and Popper.js scripts -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

<!-- JavaScript to close the current tab -->


</body>
</html>
