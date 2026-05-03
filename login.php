<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Login | PrintKart</title>
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">

    <div class="max-w-md w-full glass-effect rounded-3xl shadow-2xl overflow-hidden animate__animated animate__fadeInDown">
        <div class="p-8 text-center">
            <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-2xl font-bold mx-auto mb-4 shadow-lg">PK</div>
            <h2 class="text-3xl font-extrabold text-gray-800">Welcome Back</h2>
            <p class="text-gray-500 mt-2">Please enter your details to sign in</p>
        </div>

        <div class="px-8 pb-10">
            <form action="auth_process.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1 ml-1">Mobile Number</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-4 rounded-l-2xl border border-r-0 border-gray-200 bg-gray-50 text-gray-500 font-medium">+91</span>
                        <input type="tel" name="mobile" required pattern="[6-9][0-9]{9}" 
                            class="w-full px-4 py-3 rounded-r-2xl border border-gray-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all outline-none" 
                            placeholder="9876543210">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1 ml-1">Password</label>
                    <input type="password" name="password" required 
                        class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all outline-none" 
                        placeholder="••••••••">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-blue-200 shadow-lg transform transition active:scale-95">
                    Sign In
                </button>
            </form>

            <div class="mt-8 text-center">
                <p class="text-gray-600">Don't have an account? 
                    <a href="signup.php" class="text-blue-600 font-bold hover:underline">Sign Up Free</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        const params = new URLSearchParams(window.location.search);
        
        if (params.get('error') === 'not_registered') {
            Swal.fire({
                title: 'User Not Found',
                text: 'You are not registered. Would you like to create an account?',
                icon: 'error',
                showCancelButton: true,
                confirmButtonText: 'Register Now',
                confirmButtonColor: '#2563eb'
            }).then((res) => { if(res.isConfirmed) window.location.href='signup.php'; });
        }

        if (params.get('error') === 'wrong_password') {
            Swal.fire({ icon: 'warning', title: 'Oops...', text: 'Incorrect password!', confirmButtonColor: '#2563eb' });
        }

        if (params.get('success') === 'registered') {
            Swal.fire({ icon: 'success', title: 'Thank You!', text: 'Registration successful. Please login now.', confirmButtonColor: '#2563eb' });
        }
    </script>
</body>
</html>