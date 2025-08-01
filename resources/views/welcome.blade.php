<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome | Secure User System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white shadow-lg rounded-lg p-10 w-full max-w-xl text-center">

            <h1 class="text-3xl font-bold text-gray-800 mb-4">Welcome to Secure User System</h1>
            <p class="text-gray-600 mb-6">
                This is a modern registration system with OTP verification, secure admin login using JWT, 
                file uploads, session timeout detection, and much more.
            </p>

            <div class="flex justify-center space-x-6">
                <a href="{{ route('login.form') }}" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                    Login
                </a>
                <a href="{{ route('register.form') }}" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600">
                    Register
                </a>
            </div>

        </div>
    </div>

</body>
</html>
