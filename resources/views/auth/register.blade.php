<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - BPS</title>
    <link rel="icon" href="{{ asset('image/logoBPS3.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }
        
        .gradient-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ asset('image/bg2.jpg') }}');
            opacity: 0.3;
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        .shape1 { 
            width: 80px; 
            height: 80px; 
            background: rgba(255,255,255,0.1); 
            top: 20%; 
            left: 10%;
            animation-delay: -5s;
        }

        .shape2 { 
            width: 60px; 
            height: 60px; 
            background: rgba(255,255,255,0.15); 
            top: 60%; 
            right: 15%;
            animation-delay: -10s;
        }

        .shape3 { 
            width: 40px; 
            height: 40px; 
            background: rgba(255,255,255,0.1); 
            top: 40%; 
            right: 30%;
            animation-delay: -15s;
        }

        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
            100% { transform: translateY(0px) rotate(360deg); }
        }

        .glass-card {
            backdrop-filter: blur(15px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-height: 95vh;
        }

        .input-group {
            position: relative;
        }

        .input-field {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
            background: rgba(255, 255, 255, 0.9);
        }

        .input-field:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .social-btn {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
            background: rgba(255, 255, 255, 0.9);
        }

        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 1);
        }

        .hospital-logo {
            max-width: 240px;
            height: auto;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.15));
        }

        .slide-in {
            animation: slideIn 0.8s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Center the main container properly */
        .main-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        /* Scrollable form section */
        .form-scroll-container {
            overflow-y: auto;
            max-height: calc(95vh - 2rem);
            scrollbar-width: thin;
            scrollbar-color: rgba(102, 126, 234, 0.3) transparent;
        }

        .form-scroll-container::-webkit-scrollbar {
            width: 6px;
        }

        .form-scroll-container::-webkit-scrollbar-track {
            background: transparent;
        }

        .form-scroll-container::-webkit-scrollbar-thumb {
            background: rgba(102, 126, 234, 0.3);
            border-radius: 10px;
        }

        .form-scroll-container::-webkit-scrollbar-thumb:hover {
            background: rgba(102, 126, 234, 0.5);
        }

        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .main-container {
                padding: 1.5rem 1rem;
            }
            .glass-card {
                max-height: 90vh;
            }
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 1rem 0.5rem;
            }
            .glass-card {
                max-height: 92vh;
            }
        }
    </style>
</head>
<body class="gradient-bg">
    

    <div class="main-container">
        <div class="w-full max-w-5xl flex rounded-3xl overflow-hidden glass-card slide-in">
            <!-- Left Side - Hospital Image -->
            <div class="hidden lg:flex lg:w-1/2 items-center justify-center p-8 xl:p-12 bg-gradient-to-br from-blue-50 to-indigo-100">
                <div class="text-center">
                    <div class="w-48 h-48 xl:w-60 xl:h-60 mx-auto mb-6 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-2xl">
                        <img src="{{asset('image/bps.jpg')}}" 
                             alt="BPS Logo" class="hospital-logo rounded-xl">
                    </div>
                    <h2 class="text-2xl xl:text-3xl font-bold text-gray-800 mb-3">PDS - Badan Pusat Statistik</h2>
                    <p class="text-gray-600 text-sm xl:text-base">Portal Data Statistik Indonesia</p>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="w-full lg:w-1/2 p-6 sm:p-8 xl:p-12 form-scroll-container">
                <div class="max-w-md mx-auto">
                    <!-- Header -->
                    <div class="text-center mb-3 xl:mb-5">
                        <!-- <div class="mx-auto w-14 h-14 xl:w-16 xl:h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center mb-4 shadow-lg">
                            <i class="fas fa-user-plus text-white text-xl xl:text-2xl"></i>
                        </div> -->
                        <h1 class="text-2xl xl:text-3xl font-bold text-gray-800">Create an account</h1>
                        <p class="text-gray-600 text-sm xl:text-base">
                            Already have an account? 
                            <a href="{{route('login')}}" class="text-blue-600 hover:text-blue-800 font-semibold transition-colors">Sign In</a>
                        </p>
                    </div>

                    <!-- Form -->
                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-xl shadow-sm">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="space-y-2 xl:space-y-3">
                         @csrf
                        <!-- Email -->
                        <div class="input-group">
                            <label for="email" value="{{ __('Email') }}" class="block text-sm font-semibold text-gray-700 mb-1">Email address</label>
                            <input type="email" :value="old('email')"
                                   id="email" 
                                   name="email" 
                                   class="input-field w-full px-2 py-1 rounded-xl focus:outline-none"
                                   placeholder="Enter your email"
                                   required>
                        </div>

                        <!-- Username -->
                        <div class="input-group">
                            <label for="name" value="{{ __('Name') }}" class="block text-sm font-semibold text-gray-700 mb-1">Fullname</label>
                            <input type="text" :value="old('name')"
                                   id="name" 
                                   name="name" 
                                   class="input-field w-full px-2 py-1 rounded-xl focus:outline-none"
                                   placeholder="Choose a name"
                                   required>
                        </div>

                        <!-- Unit Kerja Dropdown -->
                        <div class="input-group">
                            <label for="unit_kerja_id" class="block text-sm font-semibold text-gray-700 mb-1">
                                Unit Kerja
                            </label>
                            <select id="unit_kerja_id" name="unit_kerja_id"
                                    class="input-field w-full px-2 py-1 rounded-xl focus:outline-none appearance-none bg-white"
                                    required>
                                <option value="">-- Pilih Unit Kerja --</option>
                                @foreach ($unitKerja as $uk)
                                    <option value="{{ $uk->id }}" {{ old('unit_kerja_id') == $uk->id ? 'selected' : '' }}>
                                        {{ $uk->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fa-solid fa-chevron-down absolute right-4 top-9 text-gray-400 pointer-events-none"></i>
                        </div>

                        <!-- Password -->
                        <div class="input-group">
                            <label for="password" value="{{ __('Password') }}" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <input type="password" 
                                       id="password" 
                                       name="password"
                                       class="input-field w-full px-2 py-1 pr-12 rounded-xl focus:outline-none"
                                       placeholder="Create a password"
                                       required>
                                <button type="button" 
                                        onclick="togglePassword()"
                                        class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                    <i id="password-icon" class="fas fa-eye-slash text-gray-400 hover:text-gray-600 transition-colors"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="input-group">
                            <label for="password" value="{{ __('Confirm Password') }}" class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                            <div class="relative">
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation"
                                       class="input-field w-full px-2 py-1 pr-12 rounded-xl focus:outline-none"
                                       placeholder="Confirm Password"
                                       required>
                                <button type="button" 
                                        onclick="toggleConfirmPassword()"
                                        class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                    <i id="password_confirmation-icon" class="fas fa-eye-slash text-gray-400 hover:text-gray-600 transition-colors"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="btn-primary w-full py-2 px-4 rounded-xl text-white font-semibold text-base xl:text-lg shadow-lg">
                            Create an account
                        </button>

                        <!-- Divider -->
                        <div class="relative my-5 xl:my-6">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-500 rounded">Or, continue with</span>
                            </div>
                        </div>

                        <!-- Social Login -->
                        <div class="grid grid-cols-1 gap-3 pb-4">
                            <a href="{{ route('google.register') }}" 
                            class="social-btn flex items-center justify-center px-3 py-2 rounded-xl hover:bg-gray-50 border">
                                <!-- Google Icon (SVG) -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="w-5 h-5 mr-2">
                                    <path fill="#4285F4" d="M24 9.5c3.2 0 5.3 1.4 6.5 2.6l4.8-4.7C32.1 4.6 28.5 3 24 3 14.7 3 7.1 9.6 5 18h6.9c1.3-4.3 5.2-8.5 12.1-8.5z"/>
                                    <path fill="#34A853" d="M46.1 24.5c0-1.6-.1-2.7-.4-3.9H24v7.5h12.6c-.3 2.1-1.6 5.3-4.7 7.4l7.2 5.6c4.3-4 6.8-9.9 6.8-16.6z"/>
                                    <path fill="#FBBC05" d="M11.9 28.5c-.5-1.3-.8-2.6-.8-4s.3-2.7.8-4l-7-5.5C3.7 17.1 3 20.4 3 24s.7 6.9 1.9 9.5l7-5z"/>
                                    <path fill="#EA4335" d="M24 45c6.5 0 11.9-2.1 15.9-5.7l-7.2-5.6c-2 1.4-4.7 2.3-8.7 2.3-6.9 0-10.9-4.2-12.1-8.5H5c2.1 8.4 9.7 15 19 15z"/>
                                </svg>

                                <span class="text-gray-700 font-semibold">Continue with Google</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const passwordIcon = document.getElementById('password-icon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            } else {
                passwordField.type = 'password';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            }
        }

        function toggleConfirmPassword() {
            const confirmPasswordField = document.getElementById('password_confirmation');
            const confirmPasswordIcon = document.getElementById('password_confirmation-icon');
            
            if (confirmPasswordField.type === 'password') {
                confirmPasswordField.type = 'text';
                confirmPasswordIcon.classList.remove('fa-eye-slash');
                confirmPasswordIcon.classList.add('fa-eye');
            } else {
                confirmPasswordField.type = 'password';
                confirmPasswordIcon.classList.remove('fa-eye');
                confirmPasswordIcon.classList.add('fa-eye-slash');
            }
        }

        // Password matching validation
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const messageElement = document.getElementById('password-match-message');
            const submitButton = document.querySelector('.btn-primary');

            if (confirmPassword === '') {
                messageElement.classList.add('hidden');
                return;
            }

            messageElement.classList.remove('hidden');
            
            if (password === confirmPassword) {
                messageElement.textContent = 'Passwords match';
                messageElement.className = 'text-sm mt-1 text-green-600';
                submitButton.disabled = false;
                submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                messageElement.textContent = 'Passwords do not match';
                messageElement.className = 'text-sm mt-1 text-red-500';
                submitButton.disabled = true;
                submitButton.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        // Form validation animation
        document.querySelectorAll('.input-field').forEach(field => {
            field.addEventListener('blur', function() {
                if (this.value.trim() !== '') {
                    this.classList.add('has-value');
                } else {
                    this.classList.remove('has-value');
                }
            });
        });

        // Add password matching listeners
        document.getElementById('password').addEventListener('input', checkPasswordMatch);
        document.getElementById('password_confirmation').addEventListener('input', checkPasswordMatch);

        // Loading animation for form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                e.preventDefault(); // cegah submit kalau tidak sama
                alert('Passwords do not match!');
                return;
            }

            const submitButton = document.querySelector('.btn-primary');
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating account...';
            submitButton.disabled = true;
            
        });
    </script>
</body>
</html>