<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova OS | สร้างบัญชีใหม่</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login-style.css') }}">
</head>

<body class="text-white relative">
    <div class="macos-bg"></div>

    <main class="w-full h-screen flex flex-col items-center justify-center p-4 z-10">
        <div class="glass-panel w-full max-w-[400px] p-8 flex flex-col items-center relative overflow-hidden">

            <h2 class="text-2xl font-semibold tracking-tight mb-2">สร้างบัญชี Nova OS</h2>
            <p class="text-white/50 text-sm font-light mb-6">กรอกข้อมูลเพื่อเริ่มต้นใช้งาน</p>

            <form action="{{ route('register') }}" method="POST" class="w-full space-y-4">
                @csrf
                <div class="relative w-full">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40"><i class="far fa-user"></i>
                    </div>
                    <input type="text" name="name" placeholder="ชื่อ-นามสกุล" required
                        class="glass-input w-full pl-10 pr-4 py-3 rounded-xl placeholder-white/30 text-sm">
                </div>

                <div class="relative w-full">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40"><i class="far fa-envelope"></i>
                    </div>
                    <input type="email" name="email" placeholder="อีเมล" required
                        class="glass-input w-full pl-10 pr-4 py-3 rounded-xl placeholder-white/30 text-sm">
                </div>

                <div class="relative w-full">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40"><i class="fas fa-lock"></i>
                    </div>
                    <input type="password" name="password" placeholder="กำหนดรหัสผ่าน" required
                        class="glass-input w-full pl-10 pr-4 py-3 rounded-xl placeholder-white/30 text-sm">
                </div>

                <div class="relative w-full">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40"><i
                            class="fas fa-check-circle"></i></div>
                    <input type="password" name="password_confirmation" placeholder="ยืนยันรหัสผ่านอีกครั้ง" required
                        class="glass-input w-full pl-10 pr-4 py-3 rounded-xl placeholder-white/30 text-sm">
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-medium shadow-lg transition-all mt-2">
                    สมัครสมาชิก
                </button>
            </form>

            <div class="mt-6 text-xs text-white/40">
                มีบัญชีอยู่แล้ว? <a href="{{ url('/') }}" class="text-white hover:underline ml-1">เข้าสู่ระบบ</a>
            </div>
        </div>
    </main>
</body>

</html>