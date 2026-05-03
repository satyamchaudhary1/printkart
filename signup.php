<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Create Account | PrintKart</title>
    <style>
        .glass-effect { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); }
        body { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); min-height: 100vh; }
    </style>
</head>
<body class="flex items-center justify-center p-4">

    <div class="max-w-md w-full glass-effect rounded-3xl shadow-2xl overflow-hidden animate__animated animate__fadeInUp">
        <div class="p-8 text-center border-b border-gray-100">
            <h2 class="text-3xl font-extrabold text-gray-800">Create Account</h2>
            <p class="text-gray-500 mt-1">Get started with your first order</p>
        </div>

        <div class="p-8">
            <form action="signup_process.php" method="POST" class="space-y-4">
                <input type="text" name="fullname" placeholder="Full Name" required 
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all">

                <div class="flex">
                    <span class="inline-flex items-center px-4 rounded-l-2xl border border-r-0 border-gray-200 bg-gray-50 text-gray-500">+91</span>
                    <input type="tel" name="mobile" required pattern="[6-9][0-9]{9}" 
                        class="w-full px-4 py-3 rounded-r-2xl border border-gray-200 outline-none focus:ring-4 focus:ring-blue-100" placeholder="Mobile Number">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <input type="password" name="password" placeholder="Password" required 
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 outline-none focus:ring-4 focus:ring-blue-100">
                    <input type="password" name="confirm_password" placeholder="Confirm" required 
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 outline-none focus:ring-4 focus:ring-blue-100">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg mt-2 transition-all active:scale-95">
                    Register Now
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="login.php" class="text-sm font-semibold text-blue-600 hover:underline">Already have an account? Login</a>
            </div>
        </div>
    </div>

    <script>
        const params = new URLSearchParams(window.location.search);
        if (params.get('error') === 'already_exists') {
            Swal.fire({ icon: 'info', title: 'Already Registered', text: 'This mobile number is already in our database.', confirmButtonText: 'Go to Login', confirmButtonColor: '#2563eb' }).then(() => { window.location.href='login.php'; });
        }
    </script>
</body>
</html>