<x-layouts.homepage title="Sejarah Sekolah">

    <style>
        .history-card, .visi-misi-card {
            border-radius: 16px;
            padding: 25px;
            background: white;
            transition: all 0.3s ease;
        }

        .history-card:hover,
        .visi-misi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .history-title, .visi-misi-title {
            font-weight: 700;
            font-size: 1.7rem;
        }

        .history-text, .visi-misi-text {
            text-align: justify;
            line-height: 1.7;
            font-size: 1.05rem;
        }

        ul.misi-list li {
            margin-bottom: 8px;
            line-height: 1.7;
        }
    </style>

    <div class="container py-5">
        {{-- Card Sejarah --}}
        <div class="row justify-content-center mb-3">
            <div class="col-lg-10">
                <div class="card shadow history-card">

                    <h2 class="history-title mb-4 text-center">
                        Sejarah SMA Sejahtera 1 Depok
                    </h2>

                    <p class="history-text">
                        SMA Sejahtera 1 Depok adalah sekolah swasta yang <strong>didirikan pada tahun 1981,</strong> awalnya menumpang di gedung
                        SMA Negeri 1 Depok hingga 1984, lalu pindah ke gedung sendiri di Jalan Anyelir Raya No. 68 Depok pada 1985, di bawah naungan Yayasan Pendidikan Sejahtera. Sekolah ini memiliki SK Pendirian tahun 1982 dan terus berkembang hingga kini sebagai salah satu pilihan pendidikan di Kota Depok. 
                    </p>

                </div>
            </div>
        </div>

        {{-- Card Visi & Misi --}}
        <div class="row justify-content-center g-4">

            {{-- Card Visi --}}
            <div class="col-lg-5">
                <div class="card shadow visi-misi-card h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Visi SMA Sejahtera 1 Depok</h2>

                    <p class="visi-misi-text">
                        Visi sekolah ini diwujudkan melalui berbagai misi yang mengarah pada pembentukan generasi
                        <strong>berkarakter, berprestasi, dan berwawasan global melalui pendidikan yang inovatif, religius, dan berintegritas</strong>.
                    </p>
                </div>
            </div>

            {{-- Card Misi --}}
            <div class="col-lg-5">
                <div class="card shadow visi-misi-card h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Misi SMA Sejahtera 1 Depok</h2>

                    <ul class="misi-list">
                        <li>Menyelenggarakan pendidikan yang berkualitas dan sesuai perkembangan ilmu pengetahuan serta teknologi.</li>
                        <li>Membentuk karakter peserta didik yang berakhlak mulia, disiplin, dan bertanggung jawab.</li>
                        <li>Mengembangkan potensi dan bakat siswa melalui kegiatan akademik maupun non-akademik.</li>
                        <li>Menciptakan lingkungan sekolah yang religius, aman, dan inklusif untuk mendukung proses belajar.</li>

                    </ul>
                </div>
            </div>

        </div>

    </div>

</x-layouts.homepage>
