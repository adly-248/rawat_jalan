<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Pasien') }}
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

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .radio-group {
            display: flex;
            gap: 24px;
            margin-top: 8px;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .radio-item input[type="radio"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #3b82f6;
        }

        .radio-item label {
            font-size: 14px;
            color: #4b5563;
            cursor: pointer;
            margin: 0;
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
                <h2 class="form-title">Form Edit Pasien</h2>
            </div>

            <form action="{{ route('pasien.update', $pasien->id_pasien) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    {{-- <div class="form-group">
                        <label class="form-label">
                            ID Pasien <span class="required">*</span>
                        </label>
                        <input type="text" name="id_pasien"
                            class="form-control @error('id_pasien') is-invalid @enderror"
                            value="{{ old('id_pasien', $pasien->id_pasien) }}" placeholder="Contoh: PAS001" required>
                        @error('id_pasien')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div> --}}

                    <div class="form-group">
                        <label class="form-label">
                            Nama Pasien <span class="required">*</span>
                        </label>
                        <input type="text" name="nama_pasien"
                            class="form-control @error('nama_pasien') is-invalid @enderror"
                            value="{{ old('nama_pasien', $pasien->nama_pasien) }}" placeholder="Masukkan nama lengkap"
                            required>
                        @error('nama_pasien')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            No KTP <span class="required">*</span>
                        </label>
                        <input type="text" name="no_ktp" class="form-control @error('no_ktp') is-invalid @enderror"
                            value="{{ old('no_ktp', $pasien->no_ktp) }}" placeholder="16 digit nomor KTP" maxlength="16"
                            required>
                        @error('no_ktp')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            No Telepon <span class="required">*</span>
                        </label>
                        <input type="text" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror"
                            value="{{ old('no_telp', $pasien->no_telp) }}" placeholder="Contoh: 08123456789" required>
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
                        placeholder="Masukkan alamat lengkap" required>{{ old('alamat', $pasien->alamat) }}</textarea>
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
                            value="{{ old('tanggal_lahir', \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('Y-m-d')) }}"
                            required>
                        @error('tanggal_lahir')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Jenis Kelamin <span class="required">*</span>
                        </label>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input type="radio" id="laki" name="jenis_kelamin" value="laki-laki"
                                    {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'laki-laki' ? 'checked' : '' }}
                                    required>
                                <label for="laki">Laki-laki</label>
                            </div>
                            <div class="radio-item">
                                <input type="radio" id="perempuan" name="jenis_kelamin" value="perempuan"
                                    {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'perempuan' ? 'checked' : '' }}
                                    required>
                                <label for="perempuan">Perempuan</label>
                            </div>
                        </div>
                        @error('jenis_kelamin')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('pasien.index') }}" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i>
                        Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
