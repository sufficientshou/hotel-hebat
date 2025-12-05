<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - Admin HOTEL HEBAT</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
        :root {
            --primary-color: #1a365d;
            --secondary-color: #d4af37;
            --accent-color: #2d3748;
            --light-color: #f8f9fa;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: var(--primary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
            color: white !important;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            margin-right: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--secondary-color) !important;
        }

        .admin-container {
            margin-top: 30px;
            margin-bottom: 50px;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 0;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            border-left: 4px solid var(--secondary-color);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #e3e6f0;
            padding: 20px 25px;
            border-radius: 15px 15px 0 0 !important;
        }

        .card-title {
            color: var(--primary-color);
            font-weight: bold;
            font-size: 1.3rem;
            margin: 0;
            display: flex;
            align-items: center;
        }

        .card-title i {
            color: var(--secondary-color);
            margin-right: 10px;
        }

        .card-body {
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .form-control, .form-select, .form-control-file {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus, .form-control-file:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 54, 93, 0.4);
        }

        .btn-secondary {
            border-radius: 10px;
            padding: 12px 25px;
            font-weight: 600;
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
        }

        .alert-danger {
            background: rgba(229, 62, 62, 0.1);
            color: #c53030;
            border-left: 4px solid #e53e3e;
        }

        .current-image {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .image-preview {
            width: 200px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid #e2e8f0;
            margin-bottom: 10px;
        }

        .no-image {
            width: 200px;
            height: 150px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            margin: 0 auto;
        }

        .file-upload {
            position: relative;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .file-upload input[type="file"] {
            position: absolute;
            top: 0;
            right: 0;
            min-width: 100%;
            min-height: 100%;
            font-size: 100px;
            text-align: right;
            filter: alpha(opacity=0);
            opacity: 0;
            outline: none;
            background: white;
            cursor: inherit;
            display: block;
        }

        .file-upload-label {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-upload-label:hover {
            border-color: var(--secondary-color);
            background: rgba(212, 175, 55, 0.05);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e3e6f0;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-buttons .btn {
                width: 100%;
            }
        }

        .input-group-text {
            background: var(--primary-color);
            color: white;
            border: 2px solid var(--primary-color);
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hotel me-2"></i>HOTEL HEBAT - Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.kamar.index') }}">
                            <i class="fas fa-bed me-1"></i>Kamar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.fasilitas.index') }}">
                            <i class="fas fa-swimming-pool me-1"></i>Fasilitas
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container admin-container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-edit me-3"></i>Edit Kamar</h1>
                    <p>Perbarui informasi kamar {{ $room->tipe_kamar }}</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('admin.kamar.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <div>
                        <strong>Terjadi Kesalahan</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Edit Form Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-bed"></i>Form Edit Kamar
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kamar.update', $room->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tipe_kamar" class="form-label">Tipe Kamar</label>
                            <input type="text" class="form-control" name="tipe_kamar" 
                                   value="{{ old('tipe_kamar', $room->tipe_kamar) }}" 
                                   placeholder="Contoh: Deluxe Room, Executive Suite" required>
                            <div class="form-text">Masukkan tipe kamar yang jelas dan deskriptif</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga per Malam</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" name="harga" 
                                       value="{{ old('harga', $room->harga) }}" 
                                       placeholder="500000" required min="0">
                            </div>
                            <div class="form-text">Harga dalam Rupiah per malam</div>
                        </div>
                        
                        <div class="col-12 mb-4">
                            <label for="deskripsi" class="form-label">Deskripsi Kamar</label>
                            <textarea class="form-control" name="deskripsi" rows="4" 
                                      placeholder="Deskripsikan fasilitas, ukuran, dan keunggulan kamar...">{{ old('deskripsi', $room->deskripsi) }}</textarea>
                            <div class="form-text">Jelaskan detail kamar untuk informasi tamu</div>
                        </div>

                        <!-- Current Image -->
                        <div class="col-12 mb-4">
                            <label class="form-label">Foto Saat Ini</label>
                            <div class="current-image">
                                @if($room->foto)
                                    <img src="{{ asset('uploads/'.$room->foto) }}" 
                                         alt="Foto Kamar {{ $room->tipe_kamar }}" 
                                         class="image-preview">
                                    <div class="mt-2">
                                        <small class="text-muted">{{ $room->foto }}</small>
                                    </div>
                                @else
                                    <div class="no-image">
                                        <i class="fas fa-image fa-2x mb-2"></i>
                                        <div>Belum ada foto</div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- New Image Upload -->
                        <div class="col-12 mb-3">
                            <label class="form-label">Foto Baru (Opsional)</label>
                            <div class="file-upload">
                                <label class="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt fa-2x mb-3 text-muted"></i>
                                    <div class="fw-semibold">Klik untuk upload foto baru</div>
                                    <small class="text-muted">Format: JPG, PNG, JPEG (Max: 2MB)</small>
                                    <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengubah foto</small>
                                    <input type="file" name="foto" accept="image/*">
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <a href="{{ route('admin.kamar.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Room Info Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-info-circle"></i>Informasi Kamar
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>ID Kamar:</strong></td>
                                <td>{{ $room->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Dibuat Pada:</strong></td>
                                <td>{{ $room->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Diperbarui:</strong></td>
                                <td>{{ $room->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Aktif
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // File upload preview and feedback
        document.querySelector('input[type="file"]').addEventListener('change', function(e) {
            const label = this.parentElement.querySelector('.file-upload-label');
            if (this.files && this.files[0]) {
                const fileName = this.files[0].name;
                const fileSize = (this.files[0].size / 1024 / 1024).toFixed(2); // MB
                
                label.innerHTML = `
                    <i class="fas fa-check-circle text-success fa-2x mb-3"></i>
                    <div class="fw-semibold">File terpilih: ${fileName}</div>
                    <small class="text-muted">Ukuran: ${fileSize} MB</small>
                    <small class="text-muted d-block mt-1">Klik untuk mengganti file</small>
                `;
                label.style.borderColor = '#48bb78';
                label.style.background = 'rgba(72, 187, 120, 0.05)';
                
                // Validate file size
                if (this.files[0].size > 2 * 1024 * 1024) {
                    label.innerHTML = `
                        <i class="fas fa-exclamation-triangle text-danger fa-2x mb-3"></i>
                        <div class="fw-semibold">File terlalu besar: ${fileName}</div>
                        <small class="text-danger">Maksimal 2MB</small>
                        <small class="text-muted d-block mt-1">Klik untuk memilih file lain</small>
                    `;
                    label.style.borderColor = '#e53e3e';
                    label.style.background = 'rgba(229, 62, 62, 0.05)';
                    this.value = '';
                }
            }
        });

        // Auto-format price input
        document.querySelector('input[name="harga"]').addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value) {
                this.value = parseInt(value).toLocaleString('id-ID');
            }
        });
    </script>
</body>
</html>