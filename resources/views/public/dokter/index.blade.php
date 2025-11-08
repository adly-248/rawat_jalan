<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Dokter') }}
        </h2>
    </x-slot>

    <style>
        .page-container {
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 24px;
            margin-bottom: 20px;
        }

        .card-header {
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-box {
            margin-bottom: 20px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            color: #1f2937;
            background: white;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .doctor-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            transition: all 0.2s;
        }

        .doctor-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .doctor-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }

        .doctor-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: 700;
        }

        .doctor-info h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .doctor-info p {
            font-size: 14px;
            color: #6b7280;
        }

        .doctor-details {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 14px;
            color: #374151;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-item i {
            color: #3b82f6;
            width: 20px;
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-primary {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-info {
            background: #e0e7ff;
            color: #3730a3;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 64px;
            color: #d1d5db;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 20px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #6b7280;
            font-size: 15px;
        }

        @media (max-width: 768px) {
            .page-container {
                margin: 16px auto;
            }

            .card {
                padding: 20px 16px;
            }

            .doctors-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="page-container">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fa-solid fa-user-doctor"></i>
                    Dokter Tersedia
                </h3>
            </div>

            <div class="search-box">
                <input type="text" id="searchDokter" class="form-control"
                    placeholder="🔍 Cari dokter (nama, spesialisasi, no. telepon)...">
            </div>

            @if($dokter->count() > 0)
                <div class="doctors-grid" id="doctorsList">
                    @foreach($dokter as $d)
                    <div class="doctor-card" data-search="{{ strtolower($d->nama_dokter . ' ' . $d->spesialisasi . ' ' . $d->no_telp) }}">
                        <div class="doctor-header">
                            <div class="doctor-avatar">
                                {{ strtoupper(substr($d->nama_dokter, 0, 1)) }}
                            </div>
                            <div class="doctor-info">
                                <h3>{{ $d->nama_dokter }}</h3>
                                <span class="badge badge-primary">{{ $d->spesialisasi }}</span>
                            </div>
                        </div>

                        <div class="doctor-details">
                            <div class="detail-item">
                                <i class="fa-solid fa-phone"></i>
                                <span>{{ $d->no_telp }}</span>
                            </div>

                            @if($d->no_str)
                            <div class="detail-item">
                                <i class="fa-solid fa-id-card"></i>
                                <span>STR: {{ $d->no_str }}</span>
                            </div>
                            @endif

                            @if($d->jadwal_praktek)
                            <div class="detail-item">
                                <i class="fa-solid fa-calendar-days"></i>
                                <span>{{ $d->jadwal_praktek }}</span>
                            </div>
                            @endif

                            @if($d->alamat)
                            <div class="detail-item">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>{{ Str::limit($d->alamat, 40) }}</span>
                            </div>
                            @endif

                            <div class="detail-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span class="badge badge-success">Tersedia</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-user-doctor"></i>
                    <h3>Belum Ada Dokter Terdaftar</h3>
                    <p>Saat ini belum ada dokter yang tersedia di sistem</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Search Dokter
        document.getElementById('searchDokter').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const doctorCards = document.querySelectorAll('.doctor-card');

            doctorCards.forEach(card => {
                const searchText = card.getAttribute('data-search');
                if (searchText.includes(searchValue)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });

            // Check if any results
            const visibleCards = Array.from(doctorCards).filter(card => card.style.display !== 'none');
            const doctorsList = document.getElementById('doctorsList');

            if (visibleCards.length === 0 && searchValue !== '') {
                if (!document.getElementById('noResults')) {
                    const noResults = document.createElement('div');
                    noResults.id = 'noResults';
                    noResults.className = 'empty-state';
                    noResults.innerHTML = `
                        <i class="fa-solid fa-search"></i>
                        <h3>Tidak Ditemukan</h3>
                        <p>Dokter yang Anda cari tidak ditemukan</p>
                    `;
                    doctorsList.parentElement.appendChild(noResults);
                    doctorsList.style.display = 'none';
                }
            } else {
                const noResults = document.getElementById('noResults');
                if (noResults) {
                    noResults.remove();
                }
                doctorsList.style.display = 'grid';
            }
        });
    </script>
</x-app-layout>
