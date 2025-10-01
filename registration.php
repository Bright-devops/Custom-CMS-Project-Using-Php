<?php
include "includes/db.php";
include "includes/header.php";
include "includes/nav.php";

$success_message = $error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['user_email'] ?? '');
    $password = $_POST['user_password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $error_message = "Please fill all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email address.";
    } else {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $connection->prepare("INSERT INTO users (username, user_email, user_password, user_role) VALUES (?, ?, ?, 'subscriber')");
        if (!$stmt) {
            die("Prepare failed: " . $connection->error);
        }

        $stmt->bind_param("sss", $username, $email, $password_hashed);

        if ($stmt->execute()) {
            header("Location: registration.php?success=1");
            exit();
        } else {
            if ($connection->errno === 1062) {
                $error_message = "A user with that email or username already exists.";
            } else {
                $error_message = "Something went wrong: " . $connection->error;
            }
        }

        $stmt->close();
    }
}

if (isset($_GET['success'])) {
    $success_message = "Registration successful. You can <a href='login.php' class='underline font-medium'>login</a> now.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- ✅ Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-100 to-gray-200 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-8 space-y-6 animate-fadeIn">
        <h1 class="text-3xl font-bold text-center text-gray-800 tracking-tight">Create an Account</h1>
        <p class="text-center text-gray-500 text-sm">Join our community today. It’s quick and easy.</p>

        <!-- ✅ Show messages -->
        <?php if (!empty($success_message)): ?>
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
                <?php echo $success_message; ?>
            </div>
        <?php elseif (!empty($error_message)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="registration.php" method="post" class="space-y-5">
            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" id="username"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    placeholder="Enter your username">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="user_email" id="email"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    placeholder="you@example.com">
            </div>

            <!-- Password -->
            <div>
                <label for="key" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="user_password" id="key"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    placeholder="••••••••">
            </div>

            <!-- Submit Button -->
            <button type="submit" name="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl shadow-md transition transform hover:scale-[1.02]">
                Register
            </button>
        </form>

        <!-- Login Link -->
        <p class="text-center text-gray-600 text-sm">
            Already have an account?
            <a href="index.php" class="text-indigo-600 hover:underline font-medium">Login here</a>
        </p>
    </div>

    <!-- Small fade-in animation -->
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.6s ease-out;
        }
    </style>

</body>

</html>