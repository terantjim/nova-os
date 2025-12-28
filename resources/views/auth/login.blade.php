<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nova OS Login</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/nova-creative-logo.png') }}" type="image/x-icon">

    <!-- Libraries -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Sarabun:wght@300;400;500&display=swap');

        body {
            font-family: 'Inter', 'Sarabun', sans-serif;
            overflow: hidden;
            min-height: 100vh;
        }

        .macos-bg {
            background:
                radial-gradient(circle at 15% 50%, rgba(76, 29, 149, 0.6), transparent 40%),
                radial-gradient(circle at 85% 30%, rgba(236, 72, 153, 0.6), transparent 40%),
                linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            background-size: 200% 200%;
            animation: bgMove 15s ease infinite;
        }

        @keyframes bgMove {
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

        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }

        .glass-input {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }

        .glass-input:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.4);
            outline: none;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
        }

        .logo-glow {
            box-shadow: 0 0 30px rgba(139, 92, 246, 0.4);
            animation: pulse 4s infinite ease-in-out;
        }

        @keyframes pulse {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);
            }

            50% {
                box-shadow: 0 0 40px rgba(139, 92, 246, 0.6);
            }
        }

        .scan-line {
            position: absolute;
            width: 100%;
            height: 2px;
            background: rgba(34, 197, 94, 0.5);
            box-shadow: 0 0 15px #22c55e;
            top: 0;
            z-index: 10;
            display: none;
        }

        .scanning .scan-line {
            display: block;
            animation: scan 2s linear infinite;
        }

        @keyframes scan {
            0% {
                top: 0;
            }

            50% {
                top: 100%;
            }

            100% {
                top: 0;
            }
        }
    </style>
</head>

<body class="macos-bg flex flex-col justify-center items-center text-white relative w-full h-full">
    <main class="w-full h-full flex flex-col items-center justify-center p-4 sm:p-6 relative">
        <div
            class="glass-panel w-full max-w-[360px] rounded-3xl p-6 flex flex-col items-center relative overflow-hidden shadow-2xl">
            <!-- Header & Logo -->
            <div class="flex flex-col items-center mb-6 w-full">
                <div class="relative group cursor-pointer mb-3" onclick="activateFaceID()">
                    <div id="logoContainer"
                        class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 logo-glow border-[3px] border-white/10 flex items-center justify-center overflow-hidden relative transition-all duration-300">
                        <div id="scanLine" class="scan-line"></div>
                        <img src="{{ asset('assets/images/nova-creative-logo.png') }}" alt="Nova OS Logo"
                            class="w-full h-full object-contain opacity-90 scale-110 relative z-0">
                    </div>
                    <p id="faceIdStatus"
                        class="absolute -bottom-5 w-[140%] -left-[20%] text-center text-[10px] text-white/50 tracking-wider uppercase">
                        แตะเพื่อสแกนใบหน้า</p>
                </div>
                <h2 class="text-xl sm:text-2xl font-semibold tracking-tight mt-2">Nova OS</h2>
                <p class="text-white/50 text-xs sm:text-sm font-light tracking-wide mt-0.5">เข้าสู่ระบบเพื่อดำเนินการต่อ
                </p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="w-full mb-4 p-3 rounded-xl bg-red-500/20 border border-red-500/30">
                    <ul class="text-red-300 text-xs list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form id="loginForm" method="POST" action="{{ route('login.post') }}" class="w-full">
                @csrf
                <div class="space-y-3 mb-5">
                    <div class="relative w-full">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40 pointer-events-none"><i
                                class="far fa-user text-sm"></i></div>
                        <input type="email" name="email" id="email" placeholder="อีเมล" required
                            value="{{ old('email') }}"
                            class="glass-input w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl placeholder-white/30 text-sm sm:text-base">
                    </div>
                    <div class="relative w-full">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40 pointer-events-none"><i
                                class="fas fa-lock text-sm"></i></div>
                        <input type="password" name="password" id="password" placeholder="รหัสผ่าน" required
                            minlength="8"
                            class="glass-input w-full pl-10 pr-10 py-2.5 sm:py-3 rounded-xl placeholder-white/30 text-sm sm:text-base">
                        <button type="button" onclick="togglePassword()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-white/40 hover:text-white p-1">
                            <i class="far fa-eye text-sm" id="eyeIcon"></i>
                        </button>
                    </div>
                    <button type="submit"
                        class="w-full py-2.5 sm:py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-medium shadow-lg transition-all duration-200 mt-1">เข้าสู่ระบบ</button>
                </div>
            </form>

            <button onclick="activateFaceID()"
                class="w-full py-2 flex items-center justify-center space-x-2 text-white/60 hover:text-white text-[10px] sm:text-xs uppercase tracking-widest border border-white/10 rounded-xl bg-white/5 mb-5">
                <i class="fas fa-expand text-[10px]"></i><span>ใช้ Face ID</span>
            </button>

            <div class="flex items-center w-full mb-5">
                <div class="h-px bg-white/10 flex-grow"></div>
                <span class="px-3 text-[10px] text-white/30 uppercase tracking-widest">หรือล็อกอินผ่าน</span>
                <div class="h-px bg-white/10 flex-grow"></div>
            </div>

            <!-- Social Logins -->
            <div class="flex space-x-4 w-full justify-center mb-6">
                <a href="{{ route('auth.facebook') }}"
                    class="w-12 h-12 rounded-xl flex items-center justify-center shadow-lg bg-[#1877F2] hover:opacity-90 transition-opacity">
                    <i class="fab fa-facebook-f text-xl text-white"></i>
                </a>
                <a href="{{ route('auth.google') }}"
                    class="w-12 h-12 rounded-xl flex items-center justify-center shadow-lg bg-white hover:opacity-90 transition-opacity">
                    <i
                        class="fab fa-google text-xl text-transparent bg-clip-text bg-gradient-to-tr from-blue-500 via-red-500 to-yellow-500"></i>
                </a>
            </div>

            <div class="flex justify-center space-x-6 text-[10px] sm:text-xs text-white/40 font-light">
                <a href="{{ route('password.request') }}" class="hover:text-white transition-colors">ลืมรหัสผ่าน?</a>
                <span class="text-white/20">|</span>
                <a href="{{ route('register') }}" class="hover:text-white transition-colors">สร้างบัญชีใหม่</a>
            </div>
        </div>
    </main>

    <!-- Logic Script -->
    <script>
        function togglePassword() {
            const pwd = document.getElementById('password'), icon = document.getElementById('eyeIcon');
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye'); icon.classList.toggle('fa-eye-slash');
        }

        function activateFaceID() {
            const container = document.getElementById('logoContainer'), status = document.getElementById('faceIdStatus');
            container.classList.add('scanning');
            status.textContent = "กำลังสแกนใบหน้า...";
            setTimeout(() => {
                container.classList.remove('scanning');
                status.textContent = "ยืนยันตัวตนสำเร็จ";
                status.classList.add('text-green-400');
            }, 2000);
        }
    </script>
</body>

</html>