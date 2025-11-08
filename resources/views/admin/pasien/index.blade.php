<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Pasien & Kunjungan') }}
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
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

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .table th {
            background: #f9fafb;
            font-weight: 600;
            font-size: 13px;
            color: #374151;
        }

        .table td {
            font-size: 14px;
            color: #1f2937;
        }

        .table tr:hover {
            background: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-primary {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .search-box {
            margin-bottom: 16px;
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

        @media (max-width: 768px) {
            .page-container {
                margin: 16px auto;
            }

            .card {
                padding: 20px 16px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .card-header {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .table {
                font-size: 13px;
            }

            .table th,
            .table td {
                padding: 8px;
            }
        }
    </style>

    <div class="page-container">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Card: Tambah Pasien Baru -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fa-solid fa-user-plus"></i> Form Pendaftaran Pasien Baru</h3>
            </div>

            <form action="{{ route('admin.pasien.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        Nama Lengkap <span class="required">*</span>
                    </label>
                    <input type="text" name="nama_pasien" class="form-control @error('nama_pasien') is-invalid @enderror"
                        value="{{ old('nama_pasien') }}" placeholder="Contoh: John Doe" required>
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
                            class="form-control @error('no_ktp') is-invalid @enderror"
                            value="{{ old('no_ktp') }}" placeholder="16 digit" required>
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
                        Alamat <span class="required">*</span>
                    </label>
                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                        placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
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
                        <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="laki-laki" {{ old('jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ old('jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="reset" class="btn btn-secondary">
                        <i class="fa-solid fa-rotate-left"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fa-solid fa-save"></i> Daftarkan Pasien
                    </button>
                </div>
            </form>
        </div>

        <!-- Card: Tabel Daftar Pasien -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fa-solid fa-users"></i> Daftar Pasien Terdaftar</h3>
            </div>

            <div class="search-box">
                <input type="text" id="searchPasien" class="form-control"
                    placeholder="🔍 Cari pasien (nama, KTP, telepon)...">
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pasien</th>
                            <th>No. KTP</th>
                            <th>No. Telepon</th>
                            <th>Tanggal Lahir</th>
                            <th>JK</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tablePasien">
                        @forelse($pasien as $p)
                        <tr>
                            <td><span class="badge badge-primary">{{ $p->id_pasien }}</span></td>
                            <td>{{ $p->nama_pasien }}</td>
                            <td>{{ $p->no_ktp }}</td>
                            <td>{{ $p->no_telp }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge badge-{{ $p->jenis_kelamin == 'laki-laki' ? 'primary' : 'success' }}">
                                    {{ ucfirst($p->jenis_kelamin) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm" onclick="openKunjunganModal({{ $p->id_pasien }}, '{{ $p->nama_pasien }}')">
                                    <i class="fa-solid fa-notes-medical"></i> Kunjungan
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: #6b7280;">
                                Belum ada data pasien terdaftar
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Form Kunjungan -->
    <div class="modal" id="modalKunjungan">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fa-solid fa-clipboard-medical"></i> Form Kunjungan</h3>
                <p style="margin: 8px 0 0 0; font-size: 14px; color: #6b7280;">
                    Pasien: <strong id="namaPasienModal"></strong>
                </p>
            </div>

            <form action="{{ route('admin.kunjungan.store') }}" method="POST">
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
                                {{ $d->nama_dokter }} ({{ $d->spesialisasi }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Tanggal & Waktu Kunjungan <span class="required">*</span>
                    </label>
                    <input type="datetime-local" name="tanggal_kunjungan" class="form-control"
                        value="{{ date('Y-m-d\TH:i') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Keluhan <span class="required">*</span>
                    </label>
                    <textarea name="keluhan" class="form-control"
                        placeholder="Masukkan keluhan pasien" required></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Diagnosa</label>
                    <textarea name="diagnosa" class="form-control"
                        placeholder="Masukkan diagnosa (opsional)"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        Biaya <span class="required">*</span>
                    </label>
                    <input type="text" name="biaya" id="biayaInput" class="form-control"
                        placeholder="Masukkan biaya kunjungan" value="100000" required>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeKunjunganModal()">
                        <i class="fa-solid fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Simpan Kunjungan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Search Pasien
        document.getElementById('searchPasien').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tablePasien tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });

        // Modal Kunjungan
        function openKunjunganModal(idPasien, namaPasien) {
            document.getElementById('idPasienModal').value = idPasien;
            document.getElementById('namaPasienModal').textContent = namaPasien;
            document.getElementById('modalKunjungan').classList.add('active');
        }

        function closeKunjunganModal() {
            document.getElementById('modalKunjungan').classList.remove('active');
        }

        document.getElementById('modalKunjungan').addEventListener('click', function(e) {
            if (e.target === this) {
                closeKunjunganModal();
            }
        });

        // Format Biaya
        const biayaInput = document.getElementById('biayaInput');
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

        // Validasi No KTP
        document.getElementById('noKtp').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').substring(0, 16);
        });

        // Validasi No Telp
        document.getElementById('noTelp').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '');
        });
    </script>
</x-app-layout>
