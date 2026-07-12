<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun - Submission Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleRoleInput(role) {
            const siswaSection = document.getElementById('siswa-only-fields');
            const btnGuru = document.getElementById('btn-reg-guru');
            const btnSiswa = document.getElementById('btn-reg-siswa');
            const roleInput = document.getElementById('input-role-hidden');
            const kodeKelas = document.getElementById('input-kode-kelas');

            if (role === 'guru') {
                roleInput.value = 'guru';
                siswaSection.classList.add('hidden');
                kodeKelas.removeAttribute('required');
                btnGuru.className = "py-2 text-xs font-bold rounded-lg transition-all bg-white text-blue-600 shadow-sm w-full cursor-pointer";
                btnSiswa.className = "py-2 text-xs font-bold rounded-lg transition-all text-slate-500 hover:text-slate-800 w-full cursor-pointer";
            } else {
                roleInput.value = 'siswa';
                siswaSection.classList.remove('hidden');
                kodeKelas.setAttribute('required', 'required');
                btnSiswa.className = "py-2 text-xs font-bold rounded-lg transition-all bg-white text-blue-600 shadow-sm w-full cursor-pointer";
                btnGuru.className = "py-2 text-xs font-bold rounded-lg transition-all text-slate-500 hover:text-slate-800 w-full cursor-pointer";
            }
        }
    </script>
</head>
<body class="bg-[#F8FAFC] font-sans text-slate-900 m-0">

    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white border border-slate-200 rounded-3xl shadow-xl overflow-hidden">
            
            <div class="bg-slate-900 p-6 text-white text-center border-b border-slate-800">
                <h2 class="text-lg font-bold tracking-tight">Pendaftaran Akun Baru</h2>
                <p class="text-xs text-slate-400 mt-1">Silakan buat akun Guru atau Siswa secara mandiri</p>
            </div>

            @if ($errors->any())
                <div class="mx-8 mt-4 p-3 bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="/register" method="POST" class="p-8 space-y-4">
                @csrf
                
                <!-- Input Hidden Role (Default: guru) -->
                <input type="hidden" id="input-role-hidden" name="role" value="guru">

                <!-- Pilihan Tipe Registrasi -->
                <div class="space-y-1">
                    <label class="text-xs font-bold uppercase text-slate-400">Daftar Sebagai</label>
                    <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-100 rounded-xl">
                        <button id="btn-reg-guru" type="button" onclick="toggleRoleInput('guru')" class="py-2 text-xs font-bold rounded-lg transition-all bg-white text-blue-600 shadow-sm w-full cursor-pointer">
                            Guru
                        </button>
                        <button id="btn-reg-siswa" type="button" onclick="toggleRoleInput('siswa')" class="py-2 text-xs font-bold rounded-lg transition-all text-slate-500 hover:text-slate-800 w-full cursor-pointer">
                            Siswa
                        </button>
                    </div>
                </div>
                
                <!-- Nama Lengkap / Username -->
                <div class="space-y-1">
                    <label class="text-xs font-bold uppercase text-slate-400">Nama Pengguna (Untuk Login)</label>
                    <input type="text" name="username" required value="{{ old('username') }}" placeholder="Contoh: fiki / budisetyawan" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:border-blue-500 font-medium">
                </div>

                <!-- Bagian ini otomatis muncul jika memilih Siswa, tersembunyi jika Guru -->
                <div id="siswa-only-fields" class="space-y-4 hidden">
                    <!-- Pilihan Jenjang Sekolah -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold uppercase text-slate-400">Jenjang Sekolah</label>
                        <select name="jenjang" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:border-blue-500 font-medium">
                            <option value="SMP">SMP (Sekolah Menengah Pertama)</option>
                            <option value="SMA">SMA / SMK (Sekolah Menengah Atas)</option>
                        </select>
                    </div>

                    <!-- Kode Kelas -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold uppercase text-slate-400">Kode Kelas (Dari Guru)</label>
                        <input type="text" id="input-kode-kelas" name="kode_kelas" placeholder="Contoh: SMP7A" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:border-blue-500 font-mono font-bold text-blue-600 uppercase">
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div class="space-y-1">
                    <label class="text-xs font-bold uppercase text-slate-400">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="Masukkan kata sandi" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:border-blue-500 font-medium">
                </div>

                <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all text-sm shadow-lg shadow-blue-100 cursor-pointer">
                    Buat Akun Sekarang
                </button>

                <div class="text-center pt-2">
                    <a href="/" class="text-xs text-slate-400 hover:text-slate-600 font-medium">Sudah punya akun? Kembali ke Login</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>