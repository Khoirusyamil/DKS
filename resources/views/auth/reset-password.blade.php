<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Account - BPS</title>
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
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: url('{{ asset('image/bg2.jpg') }}');
            opacity: 0.3;
        }
        .glass-card {
            backdrop-filter: blur(15px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .input-field {
            transition: all 0.3s ease;
            border: 2px solid #e5e7eb;
            background: rgba(255, 255, 255, 0.9);
        }
        .input-field:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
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
    </style>
</head>
<body class="gradient-bg">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="w-full max-w-4xl flex rounded-3xl overflow-hidden glass-card">
            <!-- Left Side -->
            <div class="hidden lg:flex lg:w-1/2 items-center justify-center p-8 bg-gradient-to-br from-blue-50 to-indigo-100">
                <div class="text-center">
                    <div class="w-48 h-48 mx-auto mb-6 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-2xl">
                        <img src="{{asset('image/bps.jpg')}}" alt="BPS Logo" class="max-w-[160px] rounded-xl">
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">PDS - Badan Pusat Statistik</h2>
                    <p class="text-gray-600 text-sm">Portal Data Statistik Indonesia</p>
                </div>
            </div>

            <!-- Right Side -->
            <div class="w-full lg:w-1/2 p-8">
                <div class="max-w-md mx-auto">
                    <div class="text-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-800">Reset Password</h1>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-xl shadow-sm">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.update') }}" class="space-y-3" id="resetForm">
                        @csrf

                        <input type="hidden" name="token" value="{{ $request->route('token') }}">
                        <div>
                            <label for="email" value="{{ __('Email') }}" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" id="email" value="{{ $request->email }}"
                                class="input-field w-full px-3 py-2 rounded-xl focus:outline-none"
                                placeholder="Masukkan email Anda" required autofocus>
                        </div>

                        <!-- Password -->
                        <div class="input-group">
                            <label for="password" value="{{ __('Password') }}" class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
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
                            <label for="password" value="{{ __('Confirm Password') }}" class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password Baru</label>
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

                        <button type="submit" 
                            class="btn-primary w-full py-2 px-4 rounded-xl text-white font-semibold shadow-lg flex items-center justify-center gap-2">
                            <span id="btnText">Perbarui Password</span>
                            <i id="btnSpinner" class="fas fa-spinner fa-spin hidden"></i>
                        </button>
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

        const form = document.getElementById('resetForm');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');

        form.addEventListener('submit', () => {
            btnText.textContent = 'Mengirim...';
            btnSpinner.classList.remove('hidden');
        });
    </script>
</body>
</html>
