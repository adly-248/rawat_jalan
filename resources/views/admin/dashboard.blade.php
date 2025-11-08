<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <style>
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 32px 24px;
        }

        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 32px;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
        }

        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin: 0 0 8px 0;
        }

        .welcome-text {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.9);
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border-left: 4px solid;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-card.blue {
            border-color: #3b82f6;
        }

        .stat-card.green {
            border-color: #10b981;
        }

        .stat-card.yellow {
            border-color: #f59e0b;
        }

        .stat-card.purple {
            border-color: #8b5cf6;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-icon.blue {
            background: #3b82f6;
        }

        .stat-icon.green {
            background: #10b981;
        }

        .stat-icon.yellow {
            background: #f59e0b;
        }

        .stat-icon.purple {
            background: #8b5cf6;
        }

        .stat-label {
            font-size: 14px;
            color: #6b7280;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .stat-change {
            font-size: 13px;
            margin-top: 8px;
        }

        .stat-change.up {
            color: #10b981;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #f3f4f6;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .card-link {
            font-size: 14px;
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .card-link:hover {
            color: #2563eb;
        }

        .activity-item {
            display: flex;
            align-items: start;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .activity-icon.blue {
            background: #dbeafe;
            color: #3b82f6;
        }

        .activity-icon.green {
            background: #d1fae5;
            color: #10b981;
        }

        .activity-icon.yellow {
            background: #fef3c7;
            color: #f59e0b;
        }

        .activity-content h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 4px 0;
        }

        .activity-content p {
            font-size: 13px;
            color: #6b7280;
            margin: 0;
        }

        .activity-time {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }

        .quick-action {
            display: block;
            padding: 16px;
            background: #f9fafb;
            border-radius: 10px;
            margin-bottom: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }

        .quick-action:hover {
            background: #f3f4f6;
            border-color: #3b82f6;
            transform: translateX(4px);
        }

        .quick-action-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .quick-action-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: white;
        }

        .quick-action-icon.blue {
            background: #3b82f6;
        }

        .quick-action-icon.green {
            background: #10b981;
        }

        .quick-action-icon.purple {
            background: #8b5cf6;
        }

        .quick-action-text h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 2px 0;
        }

        .quick-action-text p {
            font-size: 12px;
            color: #6b7280;
            margin: 0;
        }

        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .dashboard-container {
                padding: 16px;
            }

            .welcome-card {
                padding: 24px 20px;
            }

            .welcome-title {
                font-size: 22px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="dashboard-container">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h1 class="welcome-title">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
            <p class="welcome-text">Berikut adalah ringkasan aktivitas rumah sakit hari ini</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Total Pasien</div>
                        <h2 class="stat-value">{{ $totalPasien ?? 0 }}</h2>
                        <div class="stat-change up">
                            <i class="fa-solid fa-arrow-up"></i> Pasien terdaftar
                        </div>
                    </div>
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card green">
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Total Dokter</div>
                        <h2 class="stat-value">{{ $totalDokter ?? 0 }}</h2>
                        <div class="stat-change up">
                            <i class="fa-solid fa-arrow-up"></i> Dokter aktif
                        </div>
                    </div>
                    <div class="stat-icon green">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card yellow">
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Kunjungan Hari Ini</div>
                        <h2 class="stat-value">{{ $kunjunganHariIni ?? 0 }}</h2>
                        <div class="stat-change up">
                            <i class="fa-solid fa-arrow-up"></i> Kunjungan hari ini
                        </div>
                    </div>
                    <div class="stat-icon yellow">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card purple">
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Total Kunjungan</div>
                        <h2 class="stat-value">{{ $totalKunjungan ?? 0 }}</h2>
                        <div class="stat-change up">
                            <i class="fa-solid fa-arrow-up"></i> Total kunjungan
                        </div>
                    </div>
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Recent Activities -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Kunjungan Terbaru</h3>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.kunjungan.index') }}" class="card-link">
                            Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    @endif
                </div>

                @forelse($recentKunjungan ?? [] as $kunjungan)
                    <div class="activity-item">
                        <div class="activity-icon blue">
                            <i class="fa-solid fa-clipboard-list"></i>
                        </div>
                        <div class="activity-content">
                            <h4>{{ $kunjungan->pasien->nama_pasien }}</h4>
                            <p>Ditangani oleh {{ $kunjungan->dokter->nama_dokter }} ({{ $kunjungan->dokter->spesialisasi }})</p>
                            <div class="activity-time">{{ $kunjungan->tanggal_kunjungan->diffForHumans() }}</div>
                        </div>
                    </div>
                @empty
                    <div class="activity-item">
                        <div class="activity-content">
                            <p style="text-align: center; color: #9ca3af;">Belum ada kunjungan terbaru</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Aksi Cepat</h3>
                </div>

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.pasien.create') }}" class="quick-action">
                        <div class="quick-action-content">
                            <div class="quick-action-icon blue">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                            <div class="quick-action-text">
                                <h4>Tambah Pasien</h4>
                                <p>Daftarkan pasien baru</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('admin.kunjungan.create') }}" class="quick-action">
                        <div class="quick-action-content">
                            <div class="quick-action-icon green">
                                <i class="fa-solid fa-clipboard-list"></i>
                            </div>
                            <div class="quick-action-text">
                                <h4>Catat Kunjungan</h4>
                                <p>Buat kunjungan baru</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('admin.dokter.create') }}" class="quick-action">
                        <div class="quick-action-content">
                            <div class="quick-action-icon purple">
                                <i class="fa-solid fa-user-doctor"></i>
                            </div>
                            <div class="quick-action-text">
                                <h4>Tambah Dokter</h4>
                                <p>Daftarkan dokter baru</p>
                            </div>
                        </div>
                    </a>
                @else
                    <a href="{{ route('pasien.index') }}" class="quick-action">
                        <div class="quick-action-content">
                            <div class="quick-action-icon blue">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div class="quick-action-text">
                                <h4>Lihat Pasien</h4>
                                <p>Daftar semua pasien</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('dokter.index') }}" class="quick-action">
                        <div class="quick-action-content">
                            <div class="quick-action-icon green">
                                <i class="fa-solid fa-user-doctor"></i>
                            </div>
                            <div class="quick-action-text">
                                <h4>Lihat Dokter</h4>
                                <p>Daftar semua dokter</p>
                            </div>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
