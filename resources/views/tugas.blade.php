<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tugas - Project Submission</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] font-sans text-slate-800 m-0">

    <div class="max-w-4xl mx-auto p-4 md:p-8 space-y-6">
        
        <!-- Tombol Kembali Ke Dashboard -->
        <div>
            <a href="/siswa/dashboard" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-blue-600 transition-colors">
                ← Kembali ke Dashboard
            </a>
        </div>

        <!-- AREA KONTEN UTAMA DETAIL TUGAS -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
            
            <!-- Header Informasi Tugas -->
            <div class="border-b border-slate-100 pb-6 flex flex-col md:flex-row md:items-start justify-between gap-4">
                <div class="space-y-1.5">
                    <span class="px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold uppercase tracking-wider">
                        {{ $tugas->mata_pelajaran ?? 'Pemrograman Web' }}
                    </span>
                    <h1 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight">
                        {{ $tugas->judul ?? 'Pembuatan E-Commerce Laravel 12' }}
                    </h1>
                    <p class="text-xs font-mono text-slate-400">
                        Batas Akhir: <span class="text-rose-500 font-bold">{{ isset($tugas->deadline) ? \Carbon\Carbon::parse($tugas->deadline)->format('d M Y, H:i') : '15 Juli 2026, 23:59' }} WIB</span>
                    </p>
                </div>
            </div>

            <!-- Isi Deskripsi/Instruksi Tugas -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Instruksi Proyek Kelompok:</h3>
                <div class="text-sm text-slate-600 leading-relaxed space-y-2">
                    <p>
                        {{ $tugas->deskripsi ?? 'Buatlah aplikasi web e-commerce sederhana dengan fitur keranjang belanja menggunakan framework Laravel dan arsitektur database relasional yang stabil. Pastikan aplikasi mengikuti standar arsitektur MVC bawaan framework.' }}
                    </p>
                    <p class="text-xs bg-amber-50 text-amber-700 p-3 rounded-xl border border-amber-100 font-medium">
                        ⚠️ **Catatan Penting Guru:** Proyek yang dikumpulkan wajib melampirkan tautan repositori GitHub publik yang aktif dan menyertakan file SQL database/migrations di dalam proyek.
                    </p>
                </div>
            </div>

            <!-- Kriteria Rubrik Analitis Penilaian -->
            <div class="space-y-3 pt-2">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kriteria & Bobot Penilaian (Rubrik AI):</h3>
                <div class="bg-slate-900 text-white rounded-2xl p-4 divide-y divide-slate-800 text-xs">
                    <div class="py-2.5 flex justify-between items-center">
                        <span class="text-slate-300">1. Struktur Arsitektur MVC & Kebersihan Kode</span>
                        <span class="font-bold text-emerald-400">Bobot: 40%</span>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <span class="text-slate-300">2. Desain Kreativitas UI/UX (Layout Moody & Kontras)</span>
                        <span class="font-bold text-emerald-400">Bobot: 30%</span>
                    </div>
                    <div class="py-2.5 flex justify-between items-center">
                        <span class="text-slate-300">3. Stabilitas Validasi & Relasi Database</span>
                        <span class="font-bold text-emerald-400">Bobot: 30%</span>
                    </div>
                </div>
            </div>

            <!-- Form Pengumpulan Langsung di Halaman Detail -->
            <div class="border-t border-slate-100 pt-6 space-y-4">
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-slate-900">Formulir Pengumpulan Proyek</h3>
                    <p class="text-xs text-slate-400">Masukkan tautan pengerjaan dan file dokumentasi proyek kelompokmu di bawah ini.</p>
                </div>

                <form action="/siswa/tugas/submit" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="id_tugas" value="{{ $tugas->id_tugas ?? 1 }}">
                    
                    <div>
                        <label class="text-xs font-bold uppercase text-slate-400">Tautan Proyek (GitHub / Live Demo Website)</label>
                        <input type="url" name="tautan_proyek" required placeholder="https://github.com/username/repository-proyek" class="w-full mt-1 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:border-blue-500 focus:bg-white transition-all">
                    </div>

                    <div>
                        <label class="text-xs font-bold uppercase text-slate-400">File Lampiran Tambahan (.zip / .pdf Dokumentasi)</label>
                        <input type="file" name="file_tugas" class="w-full mt-1 text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 transition-all">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-sm shadow-md shadow-blue-100 transition-all">
                            Kirim Jawaban Proyek Sekarang
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

</body>
</html>