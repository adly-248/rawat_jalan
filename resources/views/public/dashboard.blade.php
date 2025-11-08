<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <style>
        .page-container {
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 32px;
            color: white;
            margin-bottom: 24px;
        }

        .welcome-card h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-card p {
            font-size: 16px;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .stat-icon.green {
            background: #d1fae5;
            color: #065f46;
        }

        .stat-icon.purple {
            background: #e0e7ff;
            color: #3730a3;
        }

        .stat-icon.orange {
            background: #fed7aa;
            color: #92400e;
        }

        .stat-content h3 {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .stat-content p {
            font-size: 14px;
            color: #6b7280;
        }

        .quick-actions {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 24px;
        }

        .quick-actions h2 {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 16px;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            text-decoration: none;
            color: #374151;
            font-weight: 500;
            transition: all 0.2s;
        }

        .action-btn:hover {
            border-color: #3b82f6;
            background: #eff6ff;
            color: #1e40af;
        }

        .action-btn i {
            font-size: 24px;
        }

        .info-card {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .info-card h2 {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 16px;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-list li {
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        .info-list i {
            color: #3b82f6;
            font-size: 18px;
        }

        .alert {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            color: #92400e;
        }

        @media (max-width: 768px) {
            .welcome-card {
                padding: 24px;
            }

            .welcome-card h1 {
                font-size: 24px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-container">
        <div class="welcome-card">
            <h1>Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
            <p>Kelola kesehatan Anda dengan mudah melalui sistem klinik kami</p>
        </div>

        @php
            $pasien = \App\Models\Pasien::where('user_id', Auth::id())->first();
            $jumlahKunjungan = $pasien ? \App\Models\Kunjungan::where('id_pasien', $pasien->id_pasien)->count() : 0;
            $kunjunganTerbaru = $pasien ? \App\Models\Kunjungan::where('id_pasien', $pasien->id_pasien)->latest()->first() : null;
            $totalDokter = \App\Models\Dokter::count();
        @endphp

        {{-- @if(!$pasien)
            <div class="alert alert-warning">
                <i class="fa-solid fa-exclamation-triangle"></i>
                <div>
                    <strong>Pendaftaran Diperlukan!</strong>
                    <p style="margin: 4px 0 0 0; font-size: 14px;">
                        Anda belum terdaftar sebagai pasien. Silakan lengkapi data diri Anda terlebih dahulu.
                    </p>
                </div>
            </div>
        @endif --}}

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $pasien ? 'Terdaftar' : 'Belum' }}</h3>
                    <p>Status Pendaftaran</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $jumlahKunjungan }}</h3>
                    <p>Total Kunjungan</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $totalDokter }}</h3>
                    <p>Dokter Tersedia</p>
                </div>
            </div>

            @if($kunjunganTerbaru)
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fa-solid fa-calendar"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ \Carbon\Carbon::parse($kunjunganTerbaru->tanggal_kunjungan)->format('d M') }}</h3>
                    <p>Kunjungan Terakhir</p>
                </div>
            </div>
            @endif
        </div>

        <div class="quick-actions">
            <h2><i class="fa-solid fa-bolt"></i> Aksi Cepat</h2>
            <div class="action-buttons">
                @if($pasien)
                    <a href="{{ route('pasien.index') }}" class="action-btn">
                        <i class="fa-solid fa-calendar-plus"></i>
                        <span>Buat Kunjungan</span>
                    </a>
                @else
                    <a href="{{ route('pasien.index') }}" class="action-btn">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Daftar Pasien</span>
                    </a>
                @endif

                <a href="{{ route('kunjungan.index') }}" class="action-btn">
                    <i class="fa-solid fa-history"></i>
                    <span>Riwayat Kunjungan</span>
                </a>

                <a href="{{ route('dokter.index') }}" class="action-btn">
                    <i class="fa-solid fa-stethoscope"></i>
                    <span>Lihat Dokter</span>
                </a>

                <a href="{{ route('profile.edit') }}" class="action-btn">
                    <i class="fa-solid fa-user-cog"></i>
                    <span>Pengaturan Profil</span>
                </a>
            </div>
        </div>

        <div class="info-card">
            <h2><i class="fa-solid fa-info-circle"></i> Informasi Penting</h2>
            <ul class="info-list">
                <li>
                    <i class="fa-solid fa-check-circle"></i>
                    <span>Pastikan Anda sudah terdaftar sebagai pasien sebelum membuat kunjungan</span>
                </li>
                <li>
                    <i class="fa-solid fa-check-circle"></i>
                    <span>Pilih dokter sesuai dengan keluhan kesehatan Anda</span>
                </li>
                <li>
                    <i class="fa-solid fa-check-circle"></i>
                    <span>Datang tepat waktu sesuai jadwal kunjungan yang telah dibuat</span>
                </li>
                <li>
                    <i class="fa-solid fa-check-circle"></i>
                    <span>Hubungi admin jika ada perubahan jadwal atau pembatalan</span>
                </li>
            </ul>
        </div>
    </div>
</x-app-layout>
