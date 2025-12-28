<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova OS | กู้คืนรหัสผ่าน</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login-style.css') }}">
</head>

<body class="text-white relative">
    <div class="macos-bg"></div>

    <main class="w-full h-screen flex flex-col items-center justify-center p-4 z-10">
        <div class="glass-panel w-full max-w-[380px] p-8 flex flex-col items-center relative overflow-hidden">

            <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-4 text-2xl">
                <i class="fas fa-key text-white/80"></i>
            </div>

            <h2 class="text-2xl font-semibold tracking-tight mb-2">ลืมรหัสผ่าน?</h2>
            <p class="text-white/50 text-sm font-light mb-6 text-center">ไม่ต้องห่วง
                กรอกอีเมลของคุณ<br>เราจะส่งลิงก์รีเซ็ตรหัสผ่านไปให้</p>

            <form action="#" method="POST" class="w-full space-y-4"> @csrf
                <div class="relative w-full">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40"><i class="far fa-envelope"></i>
                    </div>
                    <input type="email" name="email" placeholder="ระบุอีเมลของคุณ" required
                        class="glass-input w-full pl-10 pr-4 py-3 rounded-xl placeholder-white/30 text-sm">
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-medium shadow-lg transition-all">
                    ส่งลิงก์รีเซ็ต
                </button>
            </form>

            <a href="{{ url('/') }}"
                class="mt-6 text-xs text-white/40 hover:text-white flex items-center gap-2 transition-all">
                <i class="fas fa-arrow-left"></i> กลับไปหน้าเข้าสู่ระบบ
            </a>
        </div>
    </main>
</body>

</html>