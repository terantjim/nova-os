<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova OS | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Glassmorphism Classes */
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.01) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .glass-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
            border-color: rgba(255, 255, 255, 0.1);
        }

        /* Utility เพื่อบอกว่าคลิกได้ */
        .clickable {
            cursor: pointer;
            user-select: none;
        }
    </style>
</head>

<body class="text-slate-300 h-screen overflow-hidden flex">

    <aside class="w-64 glass-panel flex flex-col h-full z-20 shadow-2xl relative">
        <div class="h-20 flex items-center px-6 border-b border-white/5">
            <div
                class="w-8 h-8 rounded-lg bg-indigo-500 flex items-center justify-center mr-3 shadow-lg shadow-indigo-500/20">
                <i class="fas fa-cube text-white text-sm"></i>
            </div>
            <h1 class="text-white font-bold tracking-wide text-lg">Nova OS</h1>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Main</p>

            <div onclick="window.location.href='{{ route('dashboard') }}'"
                class="clickable flex items-center px-4 py-3 text-white bg-indigo-600/20 border border-indigo-500/30 rounded-xl transition-all">
                <i class="fas fa-home w-6"></i>
                <span class="font-medium text-sm">ภาพรวม (Dashboard)</span>
            </div>

            <div onclick="console.log('Go to Staff')"
                class="clickable flex items-center px-4 py-3 hover:bg-white/5 hover:text-white rounded-xl transition-all group">
                <i class="fas fa-users w-6 group-hover:text-indigo-400 transition-colors"></i>
                <span class="font-medium text-sm">บุคลากร</span>
            </div>

            <div onclick="console.log('Go to Projects')"
                class="clickable flex items-center px-4 py-3 hover:bg-white/5 hover:text-white rounded-xl transition-all group">
                <i class="fas fa-project-diagram w-6 group-hover:text-pink-400 transition-colors"></i>
                <span class="font-medium text-sm">โปรเจกต์</span>
            </div>

            <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mt-6 mb-2">System</p>

            <div onclick="console.log('Go to Settings')"
                class="clickable flex items-center px-4 py-3 hover:bg-white/5 hover:text-white rounded-xl transition-all group">
                <i class="fas fa-cog w-6 group-hover:text-emerald-400 transition-colors"></i>
                <span class="font-medium text-sm">ตั้งค่าระบบ</span>
            </div>
        </nav>

        <div class="p-4 border-t border-white/5">
            <div class="flex items-center gap-3">
                <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=6366f1&color=fff' }}"
                    alt="User Avatar" class="w-10 h-10 rounded-full border-2 border-indigo-500/30 shadow-sm">

                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="clickable p-2 rounded-lg hover:bg-red-500/10 hover:text-red-400 transition-colors"
                        title="ออกจากระบบ">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex-1 relative overflow-y-auto">
        <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
            <div class="absolute top-[-10%] left-[20%] w-96 h-96 bg-indigo-600/20 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-[-10%] right-[10%] w-80 h-80 bg-purple-600/10 rounded-full blur-[100px]"></div>
        </div>

        <header
            class="h-20 flex items-center justify-between px-8 sticky top-0 z-10 bg-[#0f172a]/80 backdrop-blur-md border-b border-white/5">
            <h2 class="text-xl font-semibold text-white">ยินดีต้อนรับ, {{ explode(' ', Auth::user()->name)[0] }} 👋</h2>

            <div class="flex items-center gap-4">
                <div class="relative clickable">
                    <i class="fas fa-bell text-slate-400 hover:text-white transition-colors"></i>
                    <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </div>
                <div class="h-8 w-[1px] bg-white/10"></div>
                <span class="text-xs font-mono text-slate-500 bg-white/5 px-2 py-1 rounded">v1.0.0 (Dev)</span>
            </div>
        </header>

        <div class="p-8 max-w-7xl mx-auto space-y-8">

            <div class="glass-card p-6 rounded-2xl flex items-center justify-between border-l-4 border-l-emerald-500">
                <div>
                    <h3 class="text-lg font-bold text-white">ลงเวลาเข้างาน (Clock In)</h3>
                    <p class="text-sm text-slate-400">คุณอยู่ในพื้นที่บริษัท: <span
                            class="text-emerald-400 font-mono">192.168.1.10</span> (Verified)</p>
                </div>
                <button
                    class="clickable bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all active:scale-95">
                    <i class="fas fa-fingerprint mr-2"></i> กดเพื่อเข้างาน
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="glass-card p-6 rounded-2xl relative overflow-hidden group clickable">
                    <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:scale-110 transition-transform">
                        <i class="fas fa-users text-6xl text-indigo-400"></i>
                    </div>
                    <p class="text-sm text-slate-400 mb-1">ผู้ใช้งานทั้งหมด</p>
                    <h3 class="text-3xl font-bold text-white">1,240</h3>
                    <div class="mt-4 flex items-center text-xs text-emerald-400">
                        <i class="fas fa-arrow-up mr-1"></i> +12.5%
                    </div>
                </div>

                <div class="glass-card p-6 rounded-2xl relative overflow-hidden group clickable">
                    <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:scale-110 transition-transform">
                        <i class="fas fa-wallet text-6xl text-pink-400"></i>
                    </div>
                    <p class="text-sm text-slate-400 mb-1">รายได้รวม</p>
                    <h3 class="text-3xl font-bold text-white">฿ 850K</h3>
                    <div class="mt-4 flex items-center text-xs text-emerald-400">
                        <i class="fas fa-arrow-up mr-1"></i> +5.2%
                    </div>
                </div>

                <div class="glass-card p-6 rounded-2xl relative overflow-hidden group clickable">
                    <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:scale-110 transition-transform">
                        <i class="fas fa-tasks text-6xl text-blue-400"></i>
                    </div>
                    <p class="text-sm text-slate-400 mb-1">โปรเจกต์คงเหลือ</p>
                    <h3 class="text-3xl font-bold text-white">42</h3>
                </div>

                <div class="glass-card p-6 rounded-2xl relative overflow-hidden group clickable">
                    <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:scale-110 transition-transform">
                        <i class="fas fa-server text-6xl text-emerald-400"></i>
                    </div>
                    <p class="text-sm text-slate-400 mb-1">สถานะระบบ</p>
                    <h3 class="text-3xl font-bold text-white">Online</h3>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-white">กิจกรรมล่าสุด</h3>
                    <span onclick="alert('ไปหน้ารายการทั้งหมด')"
                        class="clickable text-xs text-indigo-400 hover:text-indigo-300">ดูทั้งหมด</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-slate-400 uppercase bg-white/5">
                            <tr>
                                <th class="px-4 py-3 rounded-l-lg">ผู้ใช้</th>
                                <th class="px-4 py-3">กิจกรรม</th>
                                <th class="px-4 py-3">สถานะ</th>
                                <th class="px-4 py-3 rounded-r-lg">เวลา</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="px-4 py-4 font-medium text-white flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400">
                                        AD</div>
                                    Admin User
                                </td>
                                <td class="px-4 py-4 text-slate-300">เข้าสู่ระบบสำเร็จ (Facebook)</td>
                                <td class="px-4 py-4"><span
                                        class="bg-emerald-500/10 text-emerald-400 px-2 py-1 rounded-md text-xs">สำเร็จ</span>
                                </td>
                                <td class="px-4 py-4 text-slate-500">เมื่อสักครู่</td>
                            </tr>
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="px-4 py-4 font-medium text-white flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-pink-500/20 flex items-center justify-center text-pink-400">
                                        T</div>
                                    Terant (Guest)
                                </td>
                                <td class="px-4 py-4 text-slate-300">พยายามเข้าสู่ระบบ</td>
                                <td class="px-4 py-4"><span
                                        class="bg-red-500/10 text-red-400 px-2 py-1 rounded-md text-xs">ล้มเหลว</span>
                                </td>
                                <td class="px-4 py-4 text-slate-500">5 นาทีที่แล้ว</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</body>

</html>