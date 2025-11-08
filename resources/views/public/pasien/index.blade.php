<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $pasien ? __('Profil Pasien') : __('Pendaftaran Pasien') }}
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

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            color: #065f46;
        }

        .alert-error {
            background: #fee2e2;
            border-left: 4px solid #ef4444;
            color: #991b1b;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .profile-item {
            padding: 16px;
            background: #f9fafb;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }

        .profile-label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .profile-value {
            font-size: 15px;
            font-weight: 500;
            color: #1f2937;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-label .required {
            color: #dc2626;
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
            transition: all 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-control.is-invalid {
            border-color: #dc2626;
        }

        .invalid-feedback {
            display: block;
            margin-top: 4px;
            font-size: 13px;
            color: #dc2626;
        }

        select.form-control {
            cursor: pointer;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-outline {
            background: white;
            border: 1px solid #d1d5db;
            color: #374151;
        }

        .btn-outline:hover {
            background: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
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

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 24px;
        }

        .modal-header {
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
        }

        .modal-footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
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
            margin-bottom: 20px;
            font-size: 15px;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {

            .profile-grid,
            .form-row {
                grid-template-columns: 1fr;
            }

            .page-container {
                margin: 16px auto;
            }

            .card {
                padding: 20px 16px;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>

    <div class="page-container">
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-xmark"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($pasien)
            <!-- Tampilan Profil Pasien (Sudah Terdaftar) -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fa-solid fa-user-circle"></i>
                        Profil Pasien Anda
                    </h3>
                </div>

                <div class="profile-grid">
                    <div class="profile-item">
                        <div class="profile-label">ID Pasien</div>
                        <div class="profile-value">
                            <span class="badge badge-primary">{{ $pasien->id_pasien }}</span>
                        </div>
                    </div>

                    <div class="profile-item">
                        <div class="profile-label">Status Pendaftaran</div>
                        <div class="profile-value">
                            <span class="badge badge-success">
                                <i class="fa-solid fa-check-circle"></i> Terdaftar
                            </span>
                        </div>
                    </div>

                    <div class="profile-item">
                        <div class="profile-label">Nama Lengkap</div>
                        <div class="profile-value">{{ $pasien->nama_pasien }}</div>
                    </div>

                    <div class="profile-item">
                        <div class="profile-label">No. KTP</div>
                        <div class="profile-value">{{ $pasien->no_ktp }}</div>
                    </div>

                    <div class="profile-item">
                        <div class="profile-label">No. Telepon</div>
                        <div class="profile-value">{{ $pasien->no_telp }}</div>
                    </div>

                    <div class="profile-item">
                        <div class="profile-label">Tanggal Lahir</div>
                        <div class="profile-value">
                            {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d F Y') }}
                            <small style="color: #6b7280; font-weight: normal;">
                                ({{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->age }} tahun)
                            </small>
                        </div>
                    </div>

                    <div class="profile-item">
                        <div class="profile-label">Jenis Kelamin</div>
                        <div class="profile-value">
                            <span
                                class="badge {{ $pasien->jenis_kelamin == 'laki-laki' ? 'badge-primary' : 'badge-info' }}">
                                {{ ucfirst($pasien->jenis_kelamin) }}
                            </span>
                        </div>
                    </div>

                    <div class="profile-item" style="grid-column: 1 / -1;">
                        <div class="profile-label">Alamat Lengkap</div>
                        <div class="profile-value">{{ $pasien->alamat }}</div>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="btn btn-primary"
                        onclick="openKunjunganModal({{ $pasien->id_pasien }}, '{{ $pasien->nama_pasien }}')">
                        <i class="fa-solid fa-calendar-plus"></i> Buat Kunjungan Baru
                    </button>
                    <a href="{{ route('kunjungan.index') }}" class="btn btn-outline">
                        <i class="fa-solid fa-history"></i> Lihat Riwayat Kunjungan
                    </a>
                </div>
            </div>
        @else
            <!-- Form Pendaftaran Pasien (Belum Terdaftar) -->
            <div class="card">
                <div class="empty-state">
                    <i class="fa-solid fa-user-plus"></i>
                    <h3>Anda Belum Terdaftar sebagai Pasien</h3>
                    <p>Silakan lengkapi formulir pendaftaran di bawah ini untuk dapat menggunakan layanan kami</p>
                </div>

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fa-solid fa-clipboard-user"></i>
                        Form Pendaftaran Pasien
                    </h3>
                </div>

                <form action="{{ route('pasien.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">
                            Nama Lengkap <span class="required">*</span>
                        </label>
                        <input type="text" name="nama_pasien"
                            class="form-control @error('nama_pasien') is-invalid @enderror"
                            value="{{ old('nama_pasien', Auth::user()->name) }}" placeholder="Contoh: John Doe"
                            required>
                        @error('nama_pasien')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                No. KTP <span class="required">*</span>
                            </label>
                            <input type="text" name="no_ktp" id="noKtp" maxlength="16"
                                class="form-control @error('no_ktp') is-invalid @enderror" value="{{ old('no_ktp') }}"
                                placeholder="16 digit nomor KTP" required>
                            @error('no_ktp')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                No. Telepon <span class="required">*</span>
                            </label>
                            <input type="text" name="no_telp" id="noTelp"
                                class="form-control @error('no_telp') is-invalid @enderror"
                                value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx" required>
                            @error('no_telp')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Alamat Lengkap <span class="required">*</span>
                        </label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                            placeholder="Masukkan alamat lengkap (jalan, RT/RW, kelurahan, kecamatan, kota)" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Tanggal Lahir <span class="required">*</span>
                            </label>
                            <input type="date" name="tanggal_lahir"
                                class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                value="{{ old('tanggal_lahir') }}" max="{{ date('Y-m-d') }}" required>
                            @error('tanggal_lahir')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Jenis Kelamin <span class="required">*</span>
                            </label>
                            <select name="jenis_kelamin"
                                class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="laki-laki" {{ old('jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>
                                    Laki-laki</option>
                                <option value="perempuan" {{ old('jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>
                                    Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
                        <button type="reset" class="btn btn-secondary">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="fa-solid fa-check"></i> Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <!-- Modal Form Kunjungan -->
    <div class="modal" id="modalKunjungan">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fa-solid fa-clipboard-medical"></i> Form Kunjungan Baru
                </h3>
                <p style="margin: 8px 0 0 0; font-size: 14px; color: #6b7280;">
                    Pasien: <strong id="namaPasienModal"></strong>
                </p>
            </div>

            <form action="{{ route('kunjungan.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id_pasien" id="idPasienModal">

                <div class="form-group">
                    <label class="form-label">
                        Pilih Dokter <span class="required">*</span>
                    </label>
                    <select name="id_dokter" class="form-control" required>
                        <option value="">-- Pilih Dokter --</option>
                        @foreach ($dokter as $d)
                            <option value="{{ $d->id_dokter }}">
                                {{ $d->nama_dokter }} - {{ $d->spesialisasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Tanggal & Waktu Kunjungan <span class="required">*</span>
                    </label>
                    <input type="datetime-local" name="tanggal_kunjungan" class="form-control"
                        value="{{ date('Y-m-d\TH:i') }}" min="{{ date('Y-m-d\TH:i') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Keluhan <span class="required">*</span>
                    </label>
                    <textarea name="keluhan" class="form-control" placeholder="Jelaskan keluhan Anda secara detail..." required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Diagnosa Awal (Opsional)</label>
                    <textarea name="diagnosa" class="form-control" placeholder="Diagnosa akan diisi oleh dokter"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Biaya Kunjungan <span class="required">*</span>
                    </label>
                    <input type="text" name="biaya" id="biayaInput" class="form-control"
                        placeholder="Masukkan biaya kunjungan" value="Rp 100.000" required>
                    <small style="color: #6b7280; font-size: 12px;">Biaya dapat disesuaikan oleh admin</small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeKunjunganModal()">
                        <i class="fa-solid fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Buat Kunjungan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal Kunjungan
        function openKunjunganModal(idPasien, namaPasien) {
            document.getElementById('idPasienModal').value = idPasien;
            document.getElementById('namaPasienModal').textContent = namaPasien;
            document.getElementById('modalKunjungan').classList.add('active');
        }

        function closeKunjunganModal() {
            document.getElementById('modalKunjungan').classList.remove('active');
        }

        // Close modal ketika klik di luar
        document.getElementById('modalKunjungan').addEventListener('click', function(e) {
            if (e.target === this) {
                closeKunjunganModal();
            }
        }); 

            // Format Rupiah untuk input biaya
            const biayaInput = document.getElementById('biayaInput');
        if (biayaInput) {
            biayaInput.addEventListener('blur', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value) {
                    e.target.value = formatRupiah(value);
                }
            });

            biayaInput.addEventListener('focus', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                e.target.value = value;
            });

            biayaInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                e.target.value = value;
            });
        }

        function formatRupiah(angka) {
            if (!angka) return '';
            let number_string = angka.toString();
            let sisa = number_string.length % 3;
            let rupiah = number_string.substr(0, sisa);
            let ribuan = number_string.substr(sisa).match(/\d{3}/g);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            return 'Rp ' + rupiah;
        }

    // Validasi No KTP (16 digit)
    const noKtpInput = document.getElementById('noKtp');
    if (noKtpInput) {
    noKtpInput.addEventListener('input', function(e) {
    this.value = this.value.replace(/\D/g, '').substring(0, 16);
    });
    }

    // Validasi No Telp (angka saja)
    const noTelpInput = document.getElementById('noTelp');
    if (noTelpInput) {
    noTelpInput.addEventListener('input', function(e) {
    this.value = this.value.replace(/\D/g, '');
    });
    }
    </script>
</x-app-layout>
