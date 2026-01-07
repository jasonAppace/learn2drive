<!DOCTYPE html>
<html>

<head>
    <title>Email Verification</title>
    <style>
        .email-container {
            padding: 20px;
            background-color: #f4f4f4;
            text-align: center;
            font-family: Arial, sans-serif;
        }

        .email-button {
            background-color: green;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 18px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <h1>Welcome, {{ $model->name }}!</h1>
        <p>Thank you for registering with us. Please verify your email address by clicking the link below:</p>
        <a href="{{ $verificationUrl }}" class="email-button">Verify Email</a>
        <p>If you did not register with us, you can ignore this email.</p>
    </div>
</body>

</html>
