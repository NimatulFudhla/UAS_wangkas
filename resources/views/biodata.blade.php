<x-layouts.homepage title="Biodata Sekolah">

    <style>
        /* Efek hover card */
        .bio-card {
            transition: all 0.3s ease;
            border-radius: 14px;
        }

        .bio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
    </style>

    <div class="container py-2">
        <h2 class="text-center mb-4 fw-bold text-white">Biodata Sekolah</h2>

        <div class="row g-4">

            {{-- Nama Sekolah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Nama Sekolah</h5>
                    <p class="mb-0">SMA SEJAHTERA 1 DEPOK</p>
                </div>
            </div>

            {{-- Alamat --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Alamat</h5>
                    <p class="mb-0"> JL. ANYELIR RAYA No. 68 DEPOK JAYA KEC. PANCORANMAS</p>
                </div>
            </div>

            {{-- Akreditasi --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Akreditasi</h5>
                    <p class="mb-0">A</p>
                </div>
            </div>

            {{-- Kepala Sekolah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Kepala Sekolah</h5>
                    <p class="mb-0">Handoko Budi Setiawan, S.Pd</p>
                </div>
            </div>

            {{-- Gedung Sekolah --}}
            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Jumlah Kelas</h5>
                    <p class="mb-0">
                        30 kelas
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3">
                    <h5 class="fw-semibold">Jurusan atau Peminatan</h5>
                    <p class="mb-0">
                        IPA dan IPS
                    </p>
                </div>
            </div>


        </div>

    </div>

</x-layouts.homepage>
