<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Data Kunjungan') }}
        </h2>
    </x-slot>

    <style>
        .form-container {
            max-width: 900px;
            margin: 24px auto;
            padding: 24px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 32px;
        }

        .form-header {
            margin-bottom: 32px;
            padding-bottom: 16px;
            border-bottom: 2px solid #e5e7eb;
        }

        .form-title {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-label .required {
            color: #ef4444;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            color: #1f2937;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-control.is-invalid {
            border-color: #ef4444;
        }

        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .invalid-feedback {
            display: block;
            margin-top: 6px;
            font-size: 13px;
            color: #ef4444;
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
            gap: 24px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #e5e7eb;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 16px;
            }

            .form-card {
                padding: 24px 16px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="form-container">
        <div class="form-card">
            <div class="form-header">
                <h2 class="form-title">Form Tambah Kunjungan</h2>
            </div>

            <form action="{{ route('kunjungan.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    {{-- <label class="form-label">
                        ID Kunjungan <span class="required">*</span>
                    </label>
                    <input type="text" name="id_kunjungan" class="form-control @error('id_kunjungan') is-invalid @enderror"
                           value="{{ old('id_kunjungan') }}" placeholder="Contoh: KNJ001" required>
                    @error('id_kunjungan')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div> --}}

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Pilih Pasien <span class="required">*</span>
                            </label>
                            <select name="id_pasien" class="form-control @error('id_pasien') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih Pasien --</option>
                                @foreach ($pasien as $p)
                                    <option value="{{ $p->id_pasien }}"
                                        {{ old('id_pasien') == $p->id_pasien ? 'selected' : '' }}>
                                        {{ $p->id_pasien }} - {{ $p->nama_pasien }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_pasien')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Pilih Dokter <span class="required">*</span>
                            </label>
                            <select name="id_dokter" class="form-control @error('id_dokter') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih Dokter --</option>
                                @foreach ($dokter as $d)
                                    <option value="{{ $d->id_dokter }}"
                                        {{ old('id_dokter') == $d->id_dokter ? 'selected' : '' }}>
                                        {{ $d->id_dokter }} - {{ $d->nama }} ({{ $d->spesialisasi }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_dokter')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Tanggal Kunjungan <span class="required">*</span>
                            </label>
                            <input type="date" name="tanggal_kunjungan"
                                class="form-control @error('tanggal_kunjungan') is-invalid @enderror"
                                value="{{ old('tanggal_kunjungan') }}" required>
                            @error('tanggal_kunjungan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Waktu Kunjungan <span class="required">*</span>
                            </label>
                            <input type="time" name="waktu_kunjungan"
                                class="form-control @error('waktu_kunjungan') is-invalid @enderror"
                                value="{{ old('waktu_kunjungan') }}" required>
                            @error('waktu_kunjungan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Keluhan <span class="required">*</span>
                        </label>
                        <textarea name="keluhan" class="form-control @error('keluhan') is-invalid @enderror"
                            placeholder="Masukkan keluhan pasien" required>{{ old('keluhan') }}</textarea>
                        @error('keluhan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Diagnosa
                        </label>
                        <textarea name="diagnosa" class="form-control @error('diagnosa') is-invalid @enderror"
                            placeholder="Masukkan diagnosa (opsional)">{{ old('diagnosa') }}</textarea>
                        @error('diagnosa')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Biaya <span class="required">*</span>
                        </label>
                        <input type="text" name="biaya" id="biayaInput"
                            class="form-control @error('biaya') is-invalid @enderror" value="{{ old('biaya') }}"
                            {{-- hapus $kunjungan --}} placeholder="Masukkan biaya kunjungan" required>
                        @error('biaya')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">
                            <i class="fa-solid fa-arrow-left"></i>
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-save"></i>
                            Simpan Data
                        </button>
                    </div>

                    <script>
                        const biayaInput = document.getElementById('biayaInput');

                        biayaInput.addEventListener('input', function(e) {
                            let value = e.target.value.replace(/\D/g, ''); // hapus semua selain digit
                            e.target.value = formatRupiah(value);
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
                    </script>
            </form>
        </div>
    </div>
</x-app-layout>
