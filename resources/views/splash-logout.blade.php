<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f8fafc;
            font-family: Arial, sans-serif;
        }

        .splash-container {
            text-align: center;
        }

        .splash-container h1 {
            font-size: 3rem;
            color: #1d4ed8;
        }

        .splash-container p {
            font-size: 1.2rem;
            color: #4b5563;
        }
    </style>
</head>
<body>
    <div class="splash-container">
            <h1>Goodbye!</h1>
            <p>You have successfully logged out. Redirecting to the home page...</p>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = '{{ route('login') }}';  // Redirect to home page
        }, 3000);  // 3 seconds
    </script>
</body>
</html>
