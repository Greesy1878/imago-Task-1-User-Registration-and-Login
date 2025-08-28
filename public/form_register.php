<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi User</title>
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
        <h2 class="text-4xl font-extrabold text-center text-white mb-8 tracking-wide">Create Account</h2>

        <?php if (!empty($_SESSION['errors'])): ?>
            <ul class="text-red-400 text-sm mb-4 list-disc list-inside">
                <?php foreach ($_SESSION['errors'] as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php unset($_SESSION['errors']); ?>
        <?php endif; ?>

        <form class="space-y-6" method="POST" action="process_register.php" onsubmit="return validateForm()">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div>
                <label class="block text-sm font-medium text-gray-200 mb-2">Username</label>
                <input type="text" name="username" class="w-full px-4 py-3 text-white rounded-lg input-glow placeholder-gray-400" placeholder="Choose your alias" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-200 mb-2">Email</label>
                <input type="email" name="email" class="w-full px-4 py-3 text-white rounded-lg input-glow placeholder-gray-400" placeholder="Enter your email" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-200 mb-2">Password</label>
                <input type="password" id="password" name="password" class="w-full px-4 py-3 text-white rounded-lg input-glow placeholder-gray-400" placeholder="Create a password" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-200 mb-2">Konfirmasi Password</label>
                <input type="password" id="confirmPassword" name="confirm_password" class="w-full px-4 py-3 text-white rounded-lg input-glow placeholder-gray-400" placeholder="Confirm your password" required>
            </div>

            <div id="error" class="text-red-400 text-center hidden"></div>

            <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg button-neon">
                Register Now
            </button>
        </form>

        <p class="text-center text-gray-300 mt-6 text-sm">
            Already registered? <a href="form_login.php" class="text-blue-400 hover:underline">Login</a>
        </p>
    </div>

    <script>
        function validateForm() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const errorDiv = document.getElementById('error');

            if (password !== confirmPassword) {
                errorDiv.textContent = 'Passwords do not match';
                errorDiv.classList.remove('hidden');
                return false;
            }
            errorDiv.classList.add('hidden');
            return true;
        }
    </script>
</body>

</html>