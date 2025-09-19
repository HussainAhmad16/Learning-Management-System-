<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You</title>
    <!-- SweetAlert CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.22/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Lato', 'Open Sans', 'Source Sans Pro', 'Noto Sans', sans-serif !important;
            background: linear-gradient(135deg, #6d5cae, #5b3a8d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #fff;
        }
        .thank-you-message {
            max-width: 450px;
            width: 100%;
            background: #ffffff;
            color: #333;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            animation: fadeIn 1s ease-out;
        }
        .thank-you-message h1 {
            color: #4CAF50;
            font-size: 2.8rem;
            margin-bottom: 20px;
            transition: color 0.3s ease;
        }
        .thank-you-message h1:hover {
            color: #388E3C;
        }
        .thank-you-message p {
            color: #666;
            font-size: 1.2rem;
            line-height: 1.5;
            margin-bottom: 20px;
        }
        .thank-you-message img {
            max-width: 100px;
            margin-bottom: 20px;
            animation: bounce 1.5s infinite;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-30px); }
            60% { transform: translateY(-15px); }
        }
    </style>
</head>
<body>

    <div class="thank-you-message">
        <img src="https://img.icons8.com/ios-filled/100/4CAF50/checked.png" alt="Success Icon">
        <h1>Thank You!</h1>
        <p>Your request has been successfully submitted. We will get back to you shortly or you will recieve your credentials via a message on your provided mobile number if an account is created for you.</p>
        <p>You will be redirected to the homepage in a few seconds.</p>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.22/dist/sweetalert2.all.min.js"></script>
    <script>
        // Redirect to the homepage after 5 seconds
        setTimeout(function() {
            window.location.href = 'auth/login'; // Change to your homepage or desired URL
        }, 15000);
    </script>
</body>
</html>
