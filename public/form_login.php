<?php
session_start();

// Buat CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(-45deg, #0f172a, #1e293b, #1e3a8a, #4c1d95);
            background-size: 400%;
            animation: gradient 15s ease infinite;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .input-glow {
            transition: all 0.4s ease;
            border: 1px solid rgba(59, 130, 246, 0.3);
            background: rgba(255, 255, 255, 0.05);
        }

        .input-glow:focus {
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.8), inset 0 0 10px rgba(59, 130, 246, 0.4);
            border-color: #3b82f6;
        }

        .button-neon {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .button-neon:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px rgba(59, 130, 246, 0.9);
        }

        .button-neon::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .button-neon:hover::before {
            left: 100%;
        }

        .floating {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .bg-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.3;
        }
    </style>
</head>

<body>
    <div class="bg-particles"></div>
    <div class="w-full max-w-md p-8 rounded-2xl glass floating">
        <h2 class="text-4xl font-extrabold text-center text-white mb-8 tracking-wide">Welcome Back</h2>

        <?php if (!empty($_SESSION['login_error'])): ?>
            <div class="bg-red-500 text-white p-3 rounded-lg text-center mb-4">
                <?= htmlspecialchars($_SESSION['login_error']) ?>
            </div>
            <?php unset($_SESSION['login_error']); ?>
        <?php endif; ?>

        <form class="space-y-6" method="POST" action="process_login.php">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div>
                <label class="block text-sm font-medium text-gray-200 mb-2">Username or Email</label>
                <input
                    type="text"
                    name="identifier"
                    class="w-full px-4 py-3 text-white rounded-lg input-glow placeholder-gray-400"
                    placeholder="Enter your username/email"
                    required />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-200 mb-2">Password</label>
                <input
                    type="password"
                    name="password"
                    class="w-full px-4 py-3 text-white rounded-lg input-glow placeholder-gray-400"
                    placeholder="Enter your password"
                    required />
            </div>

            <button
                type="submit"
                class="w-full py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg button-neon">
                Login
            </button>
        </form>

        <p class="text-center text-gray-300 mt-6 text-sm">
            Don't have an account? <a href="form_register.php" class="text-blue-400 hover:underline">Register</a>
        </p>
    </div>
</body>

</html>