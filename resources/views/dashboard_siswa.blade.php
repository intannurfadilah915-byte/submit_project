<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Project Submission</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] font-sans text-slate-800 m-0">

    <div class="min-h-screen flex flex-col md:flex-row transition-colors duration-200">
        
        <!-- SIDEBAR NAVIGATION -->
        <aside id="sidebar-siswa" class="w-full md:w-64 bg-slate-900 border-b md:border-b-0 md:border-r border-slate-800 flex-shrink-0 flex flex-col">
            <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                        <span class="text-xs uppercase tracking-wider text-slate-500 font-bold">Role: Siswa</span>
                    </div>
                    <h1 class="text-lg font-bold text-white mt-1.5 uppercase tracking-tight">Submission AI</h1>
                </div>
            </div>

            <!-- Profil User -->
            <div class="p-6 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-emerald-400 font-bold">
                        S
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white capitalize">{{ $siswa->name ?? 'Budi Setiawan' }}</p>
                        <p class="text-xs text-slate-500 font-medium">Kelas: {{ $siswa->kelas->nama_kelas ?? 'XII RPL 1' }}</p>
                    </div>
                </div>
            </div>

            <!-- Menu Pilihan -->
            <nav class="p-4 space-y-2 flex-1">
                <button onclick="switchMenu('tugas')" id="menu-tugas" class="menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-blue-400 bg-blue-600/10 border-l-2 border-blue-500">
                    <span>Daftar Tugas Proyek</span>
                </button>
                <button onclick="switchMenu('rapor')" id="menu-rapor" class="menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:bg-slate-800/80 hover:text-white">
                    <span>Lihat Rapor & Nilai AI</span>
                </button>
            </nav>

            <!-- Tombol Keluar -->
            <div class="p-4 border-t border-slate-800 bg-slate-900 pb-6">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-center py-2.5 bg-slate-800 hover:bg-rose-950/20 text-slate-400 hover:text-rose-600 font-bold text-xs uppercase tracking-wider rounded-xl border border-slate-700 transition-all cursor-pointer">
                        Logout Akun
                    </button>
                </form>
            </div>
        </aside>

        <!-- AREA KONTEN UTAMA -->
        <main class="flex-1 p-6 md:p-8 overflow-y-auto max-w-7xl mx-auto w-full">
            
            <!-- SECTION 1: DAFTAR TUGAS PROYEK -->
            <div id="section-tugas" class="content-section space-y-6">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900">Tugas Proyek Aktif</h2>
                    <p class="text-gray-400 text-sm">Silakan pilih tugas di bawah ini untuk melihat detail instruksi dan mengumpulkan proyek kamu.</p>
                </div>

                <!-- Grid Kartu Tugas Dibuat Dinamis -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    @if(isset($daftarTugas) && $daftarTugas->count() > 0)
                        @foreach($daftarTugas as $tugas)
                            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col justify-between space-y-4">
                                <div>
                                    <div class="flex justify-between items-start">
                                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold uppercase">{{ $tugas->mata_pelajaran }}</span>
                                        <span class="text-xs text-rose-500 font-bold">Aktif</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-800 mt-3">{{ $tugas->judul }}</h3>
                                    <p class="text-slate-400 text-xs mt-1 line-clamp-2">{{ $tugas->deskripsi }}</p>
                                </div>
                                <div class="border-t border-slate-150 pt-4 flex items-center justify-between">
                                    <span class="text-xs text-slate-400 font-mono">Sampai: {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y') }}</span>
                                    <button onclick="openUploadModal('{{ $tugas->id_tugas }}', '{{ $tugas->judul }}')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs transition-all">
                                        Kumpulkan Tugas
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Data Fallback/Dummy Jika Database Masih Kosong -->
                        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex justify-between items-start">
                                    <span class="px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold uppercase">Bahasa Indonesia</span>
                                    <span class="text-xs text-rose-500 font-bold">Sisa 3 Hari</span>
                                </div>
                                <h3 class="text-lg font-bold text-slate-800 mt-3">Laporan Hasil Observasi Lingkungan</h3>
                                <p class="text-slate-400 text-xs mt-1 line-clamp-2">Buatlah teks laporan hasil observasi mengenai kebersihan di lingkungan sekitar rumahmu. Tugas diketik rapi.</p>
                            </div>
                            <div class="border-t border-slate-150 pt-4 flex items-center justify-between">
                                <span class="text-xs text-slate-400 font-mono">Deadline: 15 Juli 2026</span>
                                <button onclick="openUploadModal('1', 'Laporan Hasil Observasi Lingkungan')" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs transition-all">
                                    Kumpulkan Tugas
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- SECTION 2: LIHAT RAPOR & FEEDBACK AI -->
            <div id="section-rapor" class="content-section space-y-6 hidden">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Rapor Hasil Penilaian Proyek</h2>
                    <p class="text-gray-400 text-sm">Ulasan kriteria analitis kompetensi kamu yang dinilai oleh Guru dan dievaluasi otomatis oleh AI.</p>
                </div>

                <!-- Perbaikan Simbol Panah di Baris Ini -->
                @if(isset($daftarNilai) && $daftarNilai->count() > 0)
                    @foreach($daftarNilai as $nilai)
                        <div class="p-6 bg-slate-900 text-white rounded-3xl shadow-xl border border-slate-800 relative overflow-hidden mb-6">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                                <div class="space-y-2">
                                    <span class="px-2.5 py-0.5 bg-emerald-500/20 text-emerald-400 rounded-lg text-xs font-bold tracking-wider uppercase">Tugas Selesai Dinilai</span>
                                    <h3 class="text-xl font-bold tracking-tight">{{ $nilai->pengumpulan->tugas->judul }}</h3>
                                    <p class="text-slate-400 text-xs font-medium">Mata Pelajaran: {{ $nilai->pengumpulan->tugas->mata_pelajaran }}</p>
                                </div>
                                <div class="text-center md:text-right bg-slate-800/50 p-4 rounded-2xl border border-slate-700/50 min-w-[120px]">
                                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest block">Nilai Akhir</span>
                                    <span class="text-4xl font-extrabold text-emerald-400 mt-1 block">{{ $nilai->nilai_akhir }}</span>
                                </div>
                            </div>

                            <div class="mt-6 pt-6 border-t border-slate-800 space-y-2">
                                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Komentar Guru:</h4>
                                <p class="text-sm text-slate-300">{{ $nilai->komentar }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Tampilan Default Jika Belum Ada Nilai -->
                    <div class="p-6 bg-slate-900 text-white rounded-3xl shadow-xl border border-slate-800 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl"></div>
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div class="space-y-2">
                                <span class="px-2.5 py-0.5 bg-emerald-500/20 text-emerald-400 rounded-lg text-xs font-bold tracking-wider uppercase">Tugas Selesai Dinilai</span>
                                <h3 class="text-xl font-bold tracking-tight">Laporan Hasil Observasi Lingkungan</h3>
                                <p class="text-slate-400 text-xs font-medium">Mata Pelajaran: Bahasa Indonesia | Penilai: Guru Pengampu</p>
                            </div>
                            <div class="text-center md:text-right bg-slate-800/50 p-4 rounded-2xl border border-slate-700/50 min-w-[120px]">
                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest block">Nilai Akhir</span>
                                <span class="text-4xl font-extrabold text-emerald-400 mt-1 block">88.0</span>
                            </div>
                        </div>

                        <!-- Breakdown Detail Nilai Kriteria Analitis -->
                        <div class="mt-6 pt-6 border-t border-slate-800 space-y-4">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Rincian Skor Per Kriteria:</h4>
                            
                            <div class="space-y-1">
                                <div class="flex justify-between text-sm font-medium">
                                    <span class="text-slate-300">1. Kesesuaian Struktur Teks (Bobot 50%)</span>
                                    <span class="text-emerald-400 font-bold">90 / 100</span>
                                </div>
                                <div class="w-full h-2 bg-slate-800 rounded-full overflow-hidden">
                                    <div class="bg-emerald-500 h-full rounded-full" style="width: 90%"></div>
                                </div>
                            </div>

                            <div class="space-y-1">
                                <div class="flex justify-between text-sm font-medium">
                                    <span class="text-slate-300">2. Penggunaan Bahasa & EYD (Bobot 50%)</span>
                                    <span class="text-emerald-400 font-bold">86 / 100</span>
                                </div>
                                <div class="w-full h-2 bg-slate-800 rounded-full overflow-hidden">
                                    <div class="bg-emerald-500 h-full rounded-full" style="width: 86%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Umpan Balik AI -->
                        <div class="mt-6 p-4 bg-indigo-950/40 border border-indigo-900/60 rounded-2xl space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="text-base">✨</span>
                                <h5 class="text-xs font-bold text-indigo-400 uppercase tracking-wider">Catatan & Saran Pengembangan AI Rubrik:</h5>
                            </div>
                            <p class="text-slate-300 text-xs leading-relaxed">
                                "Struktur teks laporan observasi yang kamu buat sudah memenuhi syarat lengkap (pernyataan umum, deskripsi bagian, dan deskripsi manfaat). Sedikit saran, perhatikan penggunaan tanda baca koma setelah kata hubung di awal kalimat agar kaidah bahasanya semakin sempurna."
                            </p>
                        </div>
                    </div>
                @endif
            </div>

        </main>
    </div>

    <!-- MODAL POPUP JENDELA UNTUK SUBMIT TUGAS -->
    <div id="upload-modal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white max-w-md w-full rounded-3xl p-6 border border-slate-200 shadow-2xl space-y-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Kumpulkan Tugas</h3>
                <p id="modal-task-title" class="text-xs text-blue-600 font-semibold mt-0.5">Nama Tugas</p>
            </div>
            
            <!-- Form Pengumpulan Proyek -->
            <form action="/siswa/tugas/submit" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" id="modal-id-tugas" name="id_tugas">
                
                <!-- Kolom Utama: Upload File -->
                <div>
                    <label class="text-xs font-bold uppercase text-slate-500 block mb-1">Pilih File Tugas (PDF, Word, Excel, dll)</label>
                    <input type="file" name="file_tugas" required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                    <p class="text-[10px] text-slate-400 mt-1">*Format yang didukung: PDF, Word, Excel, PPT, Zip, Rar</p>
                </div>

                <!-- Kolom Tambahan: Catatan Opsional -->
                <div>
                    <label class="text-xs font-bold uppercase text-slate-500 block mb-1">Catatan Tambahan / Link Pendukung (Opsional)</label>
                    <textarea name="tautan_proyek" rows="3" placeholder="Tuliskan catatan atau link Google Drive jika ada..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:border-blue-500 resize-none"></textarea>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="button" onclick="closeUploadModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm transition-all">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-sm shadow-lg shadow-blue-100 transition-all">Kirim Tugas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT LOGIK INTERAKTIF FRONT-END -->
    <script>
        function switchMenu(menuName) {
            document.querySelectorAll('.content-section').forEach(sec => sec.classList.add('hidden'));
            document.getElementById('section-' + menuName).classList.remove('hidden');

            document.querySelectorAll('.menu-btn').forEach(btn => {
                btn.className = "menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:bg-slate-800/80 hover:text-white";
            });
            document.getElementById('menu-' + menuName).className = "menu-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-blue-400 bg-blue-600/10 border-l-2 border-blue-500";
        }

        function openUploadModal(idTugas, taskName) {
            document.getElementById('modal-id-tugas').value = idTugas;
            document.getElementById('modal-task-title').innerText = taskName;
            document.getElementById('upload-modal').classList.remove('hidden');
        }

        function closeUploadModal() {
            document.getElementById('upload-modal').classList.add('hidden');
        }
    </script>
</body>
</html>