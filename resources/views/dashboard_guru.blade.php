<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Project Submission</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Style Tambahan untuk Cetak Dokumen (Fitur Rekap Nilai) -->
    <style>
        @media print {
            aside, #btn-print, #btn-export, form, .no-print {
                display: none !important;
            }
            main {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-[#F8FAFC] font-sans text-slate-800 m-0">

    <div class="min-h-screen flex flex-col md:flex-row transition-colors duration-200">
        
        <!-- SIDEBAR NAVIGATION -->
        <aside id="sidebar-guru" class="w-full md:w-64 bg-slate-900 border-b md:border-b-0 md:border-r border-slate-800 flex-shrink-0 flex flex-col">
            <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs uppercase tracking-wider text-slate-500 font-bold">Role: Guru</span>
                    </div>
                    <h1 class="text-lg font-bold text-white mt-1.5 uppercase tracking-tight">Submission AI</h1>
                </div>
            </div>

            <!-- Profil User -->
            <div class="p-6 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-blue-400 font-bold">
                        G
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white capitalize">Fikri (Guru)</p>
                        <p class="text-xs text-slate-500 font-medium">Administrator</p>
                    </div>
                </div>
            </div>

            <!-- Menu Pilihan -->
            <nav class="p-4 space-y-2 flex-1">
                <button onclick="switchMenu('dashboard')" id="menu-dashboard" class="menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-blue-400 bg-blue-600/10 border-l-2 border-blue-500">
                    <span>Dashboard Statistik</span>
                </button>
                <button onclick="switchMenu('kelola_kelas')" id="menu-kelola_kelas" class="menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:bg-slate-800/80 hover:text-white">
                    <span>Kelola Kelas & Siswa</span>
                </button>
                <button onclick="switchMenu('buat_tugas')" id="menu-buat_tugas" class="menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:bg-slate-800/80 hover:text-white">
                    <span>Buat Tugas Proyek</span>
                </button>
                <button onclick="switchMenu('rekap_nilai')" id="menu-rekap_nilai" class="menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:bg-slate-800/80 hover:text-white">
                    <span>Rekap Nilai Siswa</span>
                </button>
            </nav>

            <!-- Tombol Keluar -->
            <div class="p-4 border-t border-slate-800 bg-slate-900 pb-6">
                <a href="/" class="block w-full text-center py-2.5 bg-slate-800 hover:bg-rose-950/20 text-slate-400 hover:text-rose-450 font-bold text-xs uppercase tracking-wider rounded-xl border border-slate-700 transition-all">
                    Logout Akun
                </a>
            </div>
        </aside>

        <!-- AREA KONTEN UTAMA -->
        <main class="flex-1 p-6 md:p-8 overflow-y-auto max-w-7xl mx-auto w-full">
            
            <!-- SECTION 1: DASHBOARD STATISTIK -->
            <div id="section-dashboard" class="content-section space-y-6">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900">Selamat datang, Guru!</h2>
                    <p class="text-gray-400 text-sm">Berikut ringkasan statistik terkini submisi tugas proyek siswa sekolah.</p>
                </div>

                <!-- Baris Kotak Statistik -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="p-6 bg-white border border-slate-200 rounded-3xl shadow-sm">
                        <span class="text-slate-400 text-xs font-bold uppercase block">Jumlah Kelas</span>
                        <p class="text-3xl font-extrabold text-blue-600 mt-2">4</p>
                        <div class="text-[11px] text-slate-400 font-semibold mt-1">Kelas Aktif Saat Ini</div>
                    </div>
                    <div class="p-6 bg-white border border-slate-200 rounded-3xl shadow-sm">
                        <span class="text-slate-400 text-xs font-bold uppercase block">Tugas Proyek</span>
                        <p class="text-3xl font-extrabold text-indigo-600 mt-2">12</p>
                        <div class="text-[11px] text-slate-400 font-semibold mt-1">Telah Dipublikasikan</div>
                    </div>
                    <div class="p-6 bg-white border border-slate-200 rounded-3xl shadow-sm">
                        <span class="text-slate-400 text-xs font-bold uppercase block">Jumlah Siswa</span>
                        <p class="text-3xl font-extrabold text-emerald-600 mt-2">128</p>
                        <div class="text-[11px] text-slate-400 font-semibold mt-1">Siswa Terdaftar</div>
                    </div>
                    <div class="p-6 bg-amber-50/50 border border-amber-200 rounded-3xl shadow-sm">
                        <span class="text-slate-400 text-xs font-bold uppercase block">Butuh Penilaian</span>
                        <p class="text-3xl font-extrabold text-amber-600 mt-2">5</p>
                        <div class="text-[11px] text-slate-400 font-semibold mt-1">Menunggu Diperiksa AI</div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: KELOLA KELAS & SISWA -->
            <div id="section-kelola_kelas" class="content-section space-y-6 hidden">
                <h2 class="text-2xl font-bold text-gray-900">Kelola Kelas & Registrasi Siswa</h2>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="bg-white border border-gray-200 p-6 rounded-2xl space-y-4">
                        <h3 class="font-bold text-gray-900 text-base">Form Tambah Kelas Baru</h3>
                        <form onsubmit="event.preventDefault(); alert('Simulasi: Kelas berhasil disimpan!');" class="space-y-3">
                            <div>
                                <label class="text-xs font-semibold text-gray-400 uppercase">Nama Kelas</label>
                                <input type="text" placeholder="Contoh: XII RPL 1" class="w-full mt-1 px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-400 uppercase">Kode Kelas</label>
                                <input type="text" placeholder="Contoh: XII-RPL-1" class="w-full mt-1 px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-blue-600 text-white font-semibold rounded-xl text-sm shadow-md">Simpan Kelas</button>
                        </form>
                    </div>
                    
                    <!-- Form Pendaftaran Siswa -->
                    <div class="bg-white border border-gray-200 p-6 rounded-2xl space-y-4">
                        <h3 class="font-bold text-gray-900 text-base">Registrasi Akun Siswa</h3>
                        <form onsubmit="event.preventDefault(); alert('Simulasi: Siswa berhasil didaftarkan!');" class="space-y-3">
                            <div>
                                <label class="text-xs font-semibold text-gray-400 uppercase">Nama Lengkap Siswa</label>
                                <input type="text" placeholder="Masukkan nama siswa" class="w-full mt-1 px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-400 uppercase">Pilih Kelas</label>
                                <select class="w-full mt-1 px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                                    <option>XII RPL 1</option>
                                    <option>XI RPL 2</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full py-2.5 bg-emerald-600 text-white font-semibold rounded-xl text-sm shadow-md">Daftarkan Siswa</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: BUAT TUGAS & RUBRIK GEMINI AI -->
            <div id="section-buat_tugas" class="content-section space-y-6 hidden">
                <h2 class="text-2xl font-bold text-gray-900">Buat Tugas Proyek & Rubrik AI</h2>
                <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm space-y-6">
                    <form onsubmit="event.preventDefault(); alert('Tugas Berhasil Dipublikasikan!');" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-bold uppercase text-slate-400">Judul Proyek</label>
                                <input id="task-title" type="text" placeholder="Contoh: Pembuatan E-Commerce Laravel" class="w-full mt-1 px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none">
                            </div>
                            <div>
                                <label class="text-xs font-bold uppercase text-slate-400">Mata Pelajaran</label>
                                <input type="text" placeholder="Contoh: Pemrograman Web" class="w-full mt-1 px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="text-xs font-bold uppercase text-slate-400">Deskripsi Proyek & Kriteria Instruksi</label>
                            <textarea id="task-desc" rows="4" placeholder="Jelaskan instruksi tugas secara mendetail di sini..." class="w-full mt-1 px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none"></textarea>
                        </div>

                        <!-- Tombol Triger AI Rubrik -->
                        <div class="pt-2">
                            <button type="button" onclick="generateAIRubric()" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs uppercase tracking-wider flex items-center gap-2 shadow-md">
                                <span>✨ Buat Rubrik Penilaian Otomatis (Gemini AI)</span>
                            </button>
                        </div>

                        <!-- Kotak Preview Hasil Kriteria Rubrik -->
                        <div id="rubric-box" class="hidden p-4 bg-slate-900 text-white rounded-2xl space-y-3">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-indigo-400">Hasil Analisis Rubrik Kompetensi (Gemini AI):</h4>
                            <div class="divide-y divide-slate-800 text-sm">
                                <div class="py-2 flex justify-between"><span>1. Struktur Kode & Arsitektur MVC</span><span class="font-bold text-emerald-400">Bobot: 40%</span></div>
                                <div class="py-2 flex justify-between"><span>2. Kreativitas & Antarmuka UI/UX Moody</span><span class="font-bold text-emerald-400">Bobot: 30%</span></div>
                                <div class="py-2 flex justify-between"><span>3. Stabilitas Database & Relasi Model</span><span class="font-bold text-emerald-400">Bobot: 30%</span></div>
                            </div>
                            <div class="text-[11px] text-slate-400 border-t border-slate-800 pt-2">Total kalkulasi bobot otomatis: <b>100% Pas</b></div>
                        </div>

                        <button type="submit" class="w-full py-3 bg-blue-600 text-white font-bold rounded-xl text-sm shadow-lg">Publikasikan Tugas ke Siswa</button>
                    </form>
                </div>
            </div>

            <!-- SECTION 4: REKAP NILAI SISWA (PRINT & EXCEL CSV COMPATIBLE) -->
            <div id="section-rekap_nilai" class="content-section space-y-6 hidden">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Rekap Nilai Proyek Siswa</h2>
                        <p class="text-gray-400 text-sm">Ekspor laporan rekap penilaian ke file Excel spreadsheet atau cetak langsung.</p>
                    </div>
                    <div class="flex gap-2">
                        <button id="btn-print" onclick="window.print()" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl text-sm font-semibold shadow-sm hover:bg-slate-50">
                            🖨️ Cetak Rapor
                        </button>
                        <button id="btn-export" onclick="exportCSV()" class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-sm font-semibold shadow-md hover:bg-emerald-700">
                            📊 Ekspor Excel (.csv)
                        </button>
                    </div>
                </div>

                <!-- Tabel Rekap -->
                <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead class="bg-slate-50 border-b border-slate-100 font-semibold text-slate-500">
                            <tr>
                                <th class="p-4">Nama Siswa</th>
                                <th class="p-4">Kelas</th>
                                <th class="p-4">Tugas Sasaran</th>
                                <th class="p-4">Nilai Akhir</th>
                                <th class="p-4">Status Kelulusan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="p-4 font-bold text-slate-800">Budi Setiawan</td>
                                <td class="p-4 text-slate-500">XII RPL 1</td>
                                <td class="p-4 text-slate-600">Proyek E-Commerce Web</td>
                                <td class="p-4 text-emerald-600 font-bold">87.5</td>
                                <td class="p-4"><span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-bold">LULUS</span></td>
                            </tr>
                            <tr>
                                <td class="p-4 font-bold text-slate-800">Ani Wijaya</td>
                                <td class="p-4 text-slate-500">XII RPL 1</td>
                                <td class="p-4 text-slate-600">Proyek E-Commerce Web</td>
                                <td class="p-4 text-emerald-600 font-bold">92.0</td>
                                <td class="p-4"><span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-600 rounded-lg text-xs font-bold">LULUS</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- LOGIK STRUKTUR SCRIPT INTERAKTIF FRONT-END -->
    <script>
        // Fungsi Router Halaman Internal
        function switchMenu(menuName) {
            // Sembunyikan semua section konten
            document.querySelectorAll('.content-section').forEach(sec => sec.classList.add('hidden'));
            // Tampilkan section terpilih
            document.getElementById('section-' + menuName).classList.remove('hidden');

            // Reset desain tombol menu di sidebar
            document.querySelectorAll('.menu-btn').forEach(btn => {
                btn.className = "menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:bg-slate-800/80 hover:text-white";
            });
            // Aktifkan style tombol terpilih
            document.getElementById('menu-' + menuName).className = "menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-blue-400 bg-blue-600/10 border-l-2 border-blue-500";
        }

        // Simulasi Aksi Pemicu Gemini AI Rubrik Otomatis
        function generateAIRubric() {
            const title = document.getElementById('task-title').value;
            const desc = document.getElementById('task-desc').value;

            if(!title || !desc) {
                alert('Harap masukkan judul & deskripsi proyek terlebih dahulu di form tugas untuk memicu AI.');
                return;
            }

            alert('Menghubungi AI Rubrik Generator... Memproses deskripsi proyek...');
            document.getElementById('rubric-box').classList.remove('hidden');
        }

        // Fungsi Handler Ekspor CSV Excel yang kompatibel dengan format aslimu
        function exportCSV() {
            let csvContent = "\uFEFF"; // UTF-8 BOM
            csvContent += "Nama Siswa,Kelas,Tugas SASARAN,Nilai Akhir,Status Kelulusan\n";
            csvContent += '"Budi Setiawan","XII RPL 1","Proyek E-Commerce Web","87.5","Lulus"\n';
            csvContent += '"Ani Wijaya","XII RPL 1","Proyek E-Commerce Web","92.0","Lulus"\n';

            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.setAttribute("href", url);
            link.setAttribute("download", "Rekap_Nilai_Proyek_Semua_Kelas.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
</body>
</html>