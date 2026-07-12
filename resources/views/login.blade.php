<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Submission Project</title>
    <!-- Menggunakan Tailwind CSS via CDN agar desain moody kamu langsung aktif -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Script sederhana untuk simulasi pilih role secara interaktif
        function setRole(role) {
            const btnGuru = document.getElementById('btn-select-role-guru');
            const btnSiswa = document.getElementById('btn-select-role-siswa');
            const formAction = document.getElementById('login-form');
            const passwordInput = document.getElementById('input-password');

            if (role === 'Guru') {
                btnGuru.className = "py-2 text-xs font-bold rounded-lg transition-all bg-white text-blue-600 shadow-sm";
                btnSiswa.className = "py-2 text-xs font-bold rounded-lg transition-all text-slate-500 hover:text-slate-800";
                formAction.action = "/guru/dashboard"; // Jika masuk sebagai guru
                passwordInput.placeholder = "Masukkan kata sandi (Contoh: 12345)";
            } else {
                btnSiswa.className = "py-2 text-xs font-bold rounded-lg transition-all bg-white text-blue-600 shadow-sm";
                btnGuru.className = "py-2 text-xs font-bold rounded-lg transition-all text-slate-500 hover:text-slate-800";
                formAction.action = "/siswa/dashboard"; // Jika masuk sebagai siswa
                passwordInput.placeholder = "Masukkan kata sandi (Contoh: 54321)";
            }
        }
    </script>
</head>
<body class="bg-[#F8FAFC] font-sans text-slate-900 m-0">

    <div id="login-container" class="min-h-screen flex items-center justify-center p-4">
        <div id="login-card" class="max-w-md w-full bg-white border border-slate-200 rounded-3xl shadow-xl overflow-hidden transition-all duration-300">
            
            <!-- Header Sleek Theme -->
            <div class="bg-slate-900 p-8 text-white relative overflow-hidden border-b border-slate-800">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl transform translate-x-8 -translate-y-8"></div>
                
                <div class="flex items-center justify-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-white text-base">S</div>
                    <span class="text-xl font-bold tracking-tight text-white">Submition</span>
                </div>
                <h2 id="login-title-primary" class="text-sm font-medium tracking-tight text-center text-slate-400">Sistem Pengumpulan Tugas & AI Rubrik Penilaian</h2>
            </div>

            <!-- Form Method diganti POST untuk keamanan Laravel -->
            <form id="login-form" action="/guru/dashboard" method="GET" class="p-8 space-y-6 bg-white">
                
                <!-- Nama Pengguna -->
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Nama Pengguna</label>
                    <div class="relative">
                        <input
                            id="input-username"
                            type="text"
                            required
                            name="username"
                            placeholder="Masukkan nama pengguna (Contoh: guru / budi / ani)"
                            class="w-full pl-4 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 text-slate-800 placeholder-slate-400 text-sm outline-none font-medium"
                        />
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Kata Sandi</label>
                    <div class="relative">
                        <input
                            id="input-password"
                            type="password"
                            required
                            name="password"
                            placeholder="Masukkan kata sandi (Contoh: 12345)"
                            class="w-full pl-4 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 text-slate-800 placeholder-slate-400 text-sm outline-none font-medium"
                        />
                    </div>
                </div>

                <!-- Role Selector -->
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Pilihan Role Pengguna</label>
                    <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-100 rounded-xl">
                        <button id="btn-select-role-guru" type="button" onclick="setRole('Guru')" class="py-2 text-xs font-bold rounded-lg transition-all bg-white text-blue-600 shadow-sm">
                            Guru
                        </button>
                        <button id="btn-select-role-siswa" type="button" onclick="setRole('Siswa')" class="py-2 text-xs font-bold rounded-lg transition-all text-slate-500 hover:text-slate-800">
                            Siswa
                        </button>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button id="btn-login-submit" type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-100 flex items-center justify-center gap-2 text-sm">
                    <span>Masuk Sekarang</span>
                </button>

                <!-- Tips Petunjuk -->
                <div class="text-center pt-2">
                    <span class="text-[11px] text-slate-400 leading-relaxed block font-medium">
                        Gunakan nama pengguna <b class="text-slate-600 font-bold">guru</b> dengan sandi <b class="text-slate-600 font-bold">12345</b> (untuk Guru), atau <b class="text-slate-600 font-bold">budi</b> / <b class="text-slate-600 font-bold">ani</b> dengan sandi <b class="text-slate-600 font-bold">54321</b> (untuk Siswa).
                    </span>
                </div>
            </form>
        </div>
    </div>

</body>
</html>