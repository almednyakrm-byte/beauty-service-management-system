<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #ff69b4, #ffc5c5);
        }
        .glassmorphic {
            background-image: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)), linear-gradient(0deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            background-blend-mode: multiply;
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
        }
        .glassmorphic-card {
            background-image: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)), linear-gradient(0deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            background-blend-mode: multiply;
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 mt-20 glassmorphic-card">
        <h1 class="text-3xl font-bold text-center text-rose-500 mb-4">Login</h1>
        <form id="login-form">
            <div class="mb-4">
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" id="username" name="username" class="block w-full p-2 mt-1 text-sm text-gray-700 rounded-lg border border-gray-300" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" class="block w-full p-2 mt-1 text-sm text-gray-700 rounded-lg border border-gray-300" required>
            </div>
            <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white font-bold py-2 px-4 rounded">Login</button>
        </form>
        <p class="text-center text-sm mt-4">Don't have an account? <a href="register.php" class="text-rose-500 hover:text-pink-600">Register Now</a></p>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                if (data.success) {
                    alert('Login successful!');
                    window.location.href = 'dashboard.php';
                } else {
                    alert(data.message);
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        });
    </script>
</body>
</html>


This code creates a premium-looking login page using Tailwind CSS. It includes a glassmorphic layout, gradients, and a form for username and password input. The form is validated using standard HTML input pattern validators to support Arabic and Latin characters. The form is submitted using AJAX with the Fetch API to the `../backend/auth.php?action=login` endpoint. The response or error is handled dynamically using JavaScript. The page also includes a link to the registration page.