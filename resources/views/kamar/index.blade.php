<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kamar | HOTEL HEBAT</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
        :root {
            --primary-color: #1a365d;
            --secondary-color: #d4af37;
            --accent-color: #2d3748;
            --light-color: #f8f9fa;
            --text-color: #333333;
        }
        
        body {
            padding-top: 70px;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg, #f9f9f9, #eaeaea);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            color: var(--text-color);
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        .navbar {
            background: var(--primary-color);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
            color: #ffffff;
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            color: #ffffff;
            margin-right: 15px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--secondary-color);
            text-shadow: 0px 0px 8px rgba(255, 255, 255, 0.8);
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 40px;
            border-radius: 0 0 20px 20px;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-section p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
        }

        .hotel-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 20px;
            justify-content: center;
        }

        .hotel-card {
            flex: 1 1 calc(33.333% - 30px);
            max-width: calc(33.333% - 30px);
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
        }

        @media (max-width: 992px) {
            .hotel-card {
                flex: 1 1 calc(50% - 30px);
                max-width: calc(50% - 30px);
            }
        }

        @media (max-width: 768px) {
            .hotel-card {
                flex: 1 1 100%;
                max-width: 100%;
            }
        }

        .hotel-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .hotel-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .hotel-card:hover img {
            transform: scale(1.05);
        }

        .hotel-card .card-body {
            padding: 25px;
            text-align: left;
        }

        .hotel-card .card-title {
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: var(--primary-color);
            border-bottom: 2px solid var(--secondary-color);
            padding-bottom: 10px;
        }

        .hotel-card .card-text {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .hotel-card .price {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .hotel-card .btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: bold;
            transition: all 0.3s ease;
            width: 100%;
        }

        .hotel-card .btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            color: var(--secondary-color);
            margin-right: 8px;
        }

        .room-features {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .room-feature {
            display: flex;
            align-items: center;
            margin-right: 15px;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        footer {
            text-align: center;
            padding: 30px;
            background: var(--primary-color);
            color: white;
            font-size: 1rem;
            margin-top: 50px;
        }

        .modal-header {
            background: var(--primary-color);
            color: white;
        }

        .modal-header .btn-close {
            filter: invert(1);
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 12px;
            border-radius: 30px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 15px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--secondary-color);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand text-white" href="#">
                <i class="fas fa-hotel me-2"></i>HOTEL HEBAT
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('tamu.rooms') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white active" href="{{ route('kamar.index') }}">Kamar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('fasilitas.index') }}">Fasilitas</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1>Pengalaman Menginap Terbaik</h1>
            <p>Temukan kenyamanan dan kemewahan di setiap kamar kami yang dirancang khusus untuk memberikan pengalaman menginap yang tak terlupakan.</p>
        </div>
    </div>

    <!-- Daftar Kamar -->
    <div class="content">
        <div class="container">
            <h1 class="section-title">Daftar Kamar</h1>
            <div class="hotel-cards">
                @foreach($kamar as $item)
                    <div class="hotel-card">
                        <img src="{{ asset('uploads/' . ($item->foto ?? 'placeholder.jpg')) }}" alt="{{ $item->tipe_kamar }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->tipe_kamar }}</h5>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-user feature-icon"></i> 2 Orang
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bed feature-icon"></i> 1 Double Bed
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi feature-icon"></i> WiFi Gratis
                                </div>
                            </div>
                            <p class="card-text">{{ Str::limit($item->deskripsi, 100) }}</p>
                            <p class="price">Rp{{ number_format($item->harga, 0, ',', '.') }}/malam</p>
                            <!-- Tombol Pesan Sekarang yang membuka modal -->
                            <a href="#" class="btn" data-bs-toggle="modal" data-bs-target="#bookingModal">
                                <i class="fas fa-calendar-check me-2"></i>Pesan Sekarang
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Modal Form Pemesanan -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookingModalLabel">Form Pemesanan Kamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('tamu.rooms.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="roomtype">Tipe Kamar</label>
                                <select class="form-select" id="roomtype" name="kamar_id" required>
                                    @foreach($kamar as $item)
                                        <option value="{{ $item->id }}">{{ $item->tipe_kamar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="jumlah_kamar">Jumlah Kamar</label>
                                <input class="form-control" id="jumlah_kamar" name="jumlah_kamar" type="number" min="1" placeholder="1" required/>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="nama_tamu">Nama Tamu</label>
                            <input class="form-control" id="nama_tamu" name="nama_tamu" type="text" placeholder="Masukkan nama lengkap Anda" required/>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label" for="checkin">Tanggal Cek In</label>
                                <input class="form-control" id="checkin" name="check_in" type="date" required/>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="checkout">Tanggal Cek Out</label>
                                <input class="form-control" id="checkout" name="check_out" type="date" required/>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="special_requests">Permintaan Khusus (Opsional)</label>
                            <textarea class="form-control" id="special_requests" name="special_requests" rows="3" placeholder="Permintaan khusus seperti tempat tidur tambahan, makanan khusus, dll."></textarea>
                        </div>
                        <button class="btn btn-primary w-100 py-3" type="submit">
                            <i class="fas fa-paper-plane me-2"></i>Konfirmasi Pemesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-hotel me-2"></i>HOTEL HEBAT</h5>
                    <p>Menyediakan pengalaman menginap terbaik dengan pelayanan profesional dan fasilitas lengkap.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Kontak Kami</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Jl. Contoh No. 123, Jakarta</p>
                    <p><i class="fas fa-phone me-2"></i> (021) 1234-5678</p>
                    <p><i class="fas fa-envelope me-2"></i> info@hotelhebat.com</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Ikuti Kami</h5>
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
            <p>&copy; 2025 HOTEL HEBAT. All Rights Reserved.</p>
            <p>Designed with <i class="fas fa-heart" style="color: #d4af37;"></i> by Fajar Abdilah</p>
        </div>
    </footer>

    <!-- JavaScript untuk Modal -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script untuk mengatur tanggal minimal pada input tanggal
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('checkin').setAttribute('min', today);
            
            // Update tanggal minimal checkout ketika tanggal checkin berubah
            document.getElementById('checkin').addEventListener('change', function() {
                document.getElementById('checkout').setAttribute('min', this.value);
            });
        });
    </script>
</body>
</html>