<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOTEL HEBAT - Booking Hotel Terbaik</title>
    <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
        :root {
            --primary-color: #1a365d;
            --secondary-color: #FF7A00;
            --accent-color: #2d3748;
            --light-color: #f8f9fa;
            --text-color: #333333;
            --gray-light: #f5f5f5;
            --border-color: #e0e0e0;
        }
        
        body {
            padding-top: 70px;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: white;
            color: var(--text-color);
            line-height: 1.6;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
        }

        .navbar-brand {
            font-weight: bold;
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        .navbar-nav .nav-link {
            color: var(--text-color);
            margin-right: 15px;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 8px 15px;
            border-radius: 20px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--secondary-color);
            background-color: rgba(255, 122, 0, 0.1);
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 40px;
        }

        .hero-section h1 {
            font-size: 2.8rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .hero-section p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }

        .search-box {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }

        .search-box .form-control {
            border: 1px solid var(--border-color);
            padding: 12px 15px;
            border-radius: 8px;
        }

        .search-box .btn {
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            width: 100%;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 30px;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 10px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--secondary-color);
        }

        .carousel-section {
            margin: 50px 0;
        }

        .carousel-item img {
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }

        .carousel-caption {
            background: rgba(0, 0, 0, 0.7);
            border-radius: 10px;
            padding: 15px;
            left: 10%;
            right: 10%;
            bottom: 20px;
        }

        .carousel-caption h5 {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }

        .hotel-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin: 30px 0;
        }

        .hotel-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid var(--border-color);
        }

        .hotel-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .hotel-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .hotel-card .card-body {
            padding: 20px;
        }

        .hotel-card .card-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .hotel-card .card-text {
            color: #666;
            margin-bottom: 15px;
            font-size: 0.9rem;
            line-height: 1.5;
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
            font-size: 0.85rem;
            color: #666;
        }

        .feature-icon {
            color: var(--secondary-color);
            margin-right: 5px;
            font-size: 0.9rem;
        }

        .price {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .price span {
            font-size: 0.9rem;
            color: #666;
            font-weight: normal;
        }

        .btn-book {
            background: var(--secondary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            width: 100%;
            transition: background 0.3s;
        }

        .btn-book:hover {
            background: #e06a00;
        }

        .form-section {
            margin: 50px 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 30px;
            border: 1px solid var(--border-color);
        }

        .form-section h2 {
            color: var(--primary-color);
            font-size: 1.8rem;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .form-control, .form-select {
            border: 1px solid var(--border-color);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(255, 122, 0, 0.25);
        }

        .btn-primary {
            background: var(--secondary-color);
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn-primary:hover {
            background: #e06a00;
        }

        footer {
            background: var(--primary-color);
            color: white;
            padding: 50px 0 20px;
            margin-top: 50px;
        }

        .footer-section h5 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .footer-section p, .footer-section a {
            color: #ddd;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
        }

        .footer-section a:hover {
            color: white;
        }

        .social-links a {
            display: inline-block;
            margin-right: 15px;
            font-size: 1.2rem;
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            margin-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 0.9rem;
        }

        .badge-discount {
            background: #e74c3c;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-left: 10px;
        }

        .rating {
            color: var(--secondary-color);
            margin-bottom: 10px;
        }

        .location {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .amenities {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .amenity {
            background: var(--gray-light);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-right: 8px;
            margin-bottom: 8px;
        }

        .promo-banner {
            background: linear-gradient(135deg, var(--primary-color), #2c5282);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: center;
        }

        .promo-banner h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .promo-banner p {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }
            
            .hero-section p {
                font-size: 1rem;
            }
            
            .hotel-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hotel me-2"></i>HOTEL HEBAT
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tamu.dashboard') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('kamar.index') }}">Kamar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('fasilitas.index') }}">Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        @if(Auth::check())
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary nav-link" style="margin-left: 15px; padding: 6px 20px; font-weight: bold;">Logout</button>
                            </form>
                        @else
                            <a class="btn btn-primary nav-link" href="{{ route('login') }}" style="margin-left: 15px; padding: 6px 20px; font-weight: bold; color: white;">Login</a>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <h1>Temukan Hotel Terbaik untuk Perjalanan Anda</h1>
            <p>Dengan jutaan pilihan hotel di seluruh dunia, kami membantu Anda menemukan akomodasi yang sempurna dengan harga terbaik.</p>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="search-box">
                        <div class="row g-2">
                            <div class="col-md-3">
                                <input type="text" class="form-control" placeholder="Kota atau Hotel">
                            </div>
                            <div class="col-md-2">
                                <input type="date" class="form-control" placeholder="Check-in">
                            </div>
                            <div class="col-md-2">
                                <input type="date" class="form-control" placeholder="Check-out">
                            </div>
                            <div class="col-md-2">
                                <select class="form-select">
                                    <option>1 Kamar</option>
                                    <option>2 Kamar</option>
                                    <option>3 Kamar</option>
                                </select>
                            </div>
                                <div class="col-md-3">
                                    <button class="btn" type="button" onclick="window.location.href='{{ route('tamu.hacker') }}'">
                                    Cari Hotel
                                    </button>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="promo-banner">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3>Diskon Spesial 30% untuk Member Baru</h3>
                    <p>Gunakan kode <strong>HEBAT30</strong> untuk mendapatkan diskon pada pemesanan pertama Anda</p>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-light">Klaim Sekarang</button>
                </div>
            </div>
        </div>

        <div class="carousel-section">
            <h2 class="section-title">Rekomendasi Kamar</h2>
            <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach($kamars as $index => $kamar)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            @if($kamar->foto)
                                <img src="{{ asset('uploads/' . $kamar->foto) }}" class="d-block w-100" alt="{{ $kamar->tipe_kamar }}">
                            @else
                                <img src="{{ asset('uploads/placeholder.jpg') }}" class="d-block w-100" alt="Gambar tidak tersedia">
                            @endif
                            <div class="carousel-caption d-none d-md-block">
                                <h5>{{ $kamar->tipe_kamar }}</h5>
                                <p>{{ $kamar->deskripsi }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <h2 class="section-title">Kamar Tersedia</h2>
        <div class="hotel-cards">
            @foreach($kamars as $kamar)
                <div class="hotel-card">
                    <img src="{{ asset('uploads/' . ($kamar->foto ?? 'placeholder.jpg')) }}" alt="{{ $kamar->tipe_kamar }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $kamar->tipe_kamar }}</h5>
                        <div class="rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="ms-1">4.5</span>
                        </div>
                        <div class="location">
                            <i class="fas fa-map-marker-alt feature-icon"></i> Pusat Kota
                        </div>
                        <div class="amenities">
                            <span class="amenity">Free WiFi</span>
                            <span class="amenity">AC</span>
                            <span class="amenity">Breakfast</span>
                        </div>
                        <p class="card-text">{{ Str::limit($kamar->deskripsi, 100) }}</p>
                        <div class="room-features">
                            <div class="room-feature">
                                <i class="fas fa-user feature-icon"></i> 2 Orang
                            </div>
                            <div class="room-feature">
                                <i class="fas fa-bed feature-icon"></i> 1 Double Bed
                            </div>
                            <div class="room-feature">
                                <i class="fas fa-ruler feature-icon"></i> 30 m²
                            </div>
                        </div>
                        <div class="price">
                            Rp{{ number_format($kamar->harga, 0, ',', '.') }} <span>/malam</span>
                            <span class="badge-discount">Diskon 20%</span>
                        </div>
                        <button class="btn-book" data-bs-toggle="modal" data-bs-target="#bookingModal">
                            <i class="fas fa-calendar-check me-2"></i>Pesan Sekarang
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="form-section">
            <h2>Form Pemesanan</h2>
            @if(Auth::check())
                <form id="reservationForm" action="{{ route('tamu.rooms.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label" for="roomtype">Tipe Kamar</label>
                            <select class="form-select" id="roomtype" name="kamar_id" required>
                                @foreach($kamars as $kamar)
                                    <option value="{{ $kamar->id }}">{{ $kamar->tipe_kamar }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="jumlah_kamar">Jumlah Kamar</label>
                            <input class="form-control" id="jumlah_kamar" name="jumlah_kamar" type="number" min="1" placeholder="1" required/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label" for="nama_tamu">Nama Tamu</label>
                            <input class="form-control" id="nama_tamu" name="nama_tamu" type="text" placeholder="Masukkan nama lengkap Anda" required/>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control" id="email" name="email" type="email" placeholder="email@example.com" required/>
                        </div>
                    </div>
                    <div class="row">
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
            @else
                <div class="alert alert-warning text-center">
                    <p>Anda harus <a href="{{ route('login') }}" class="alert-link">login</a> untuk melakukan reservasi.</p>
                </div>
            @endif
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-3 footer-section">
                    <h5>HOTEL HEBAT</h5>
                    <p>Menyediakan pengalaman menginap terbaik dengan pelayanan profesional dan fasilitas lengkap.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-3 footer-section">
                    <h5>Kontak Kami</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i> Jl. Karawang</p>
                    <p><i class="fas fa-phone me-2"></i> (+62) 85714556256</p>
                    <p><i class="fas fa-envelope me-2"></i> info@hotelhebat.com</p>
                </div>
                <div class="col-md-3 footer-section">
                    <h5>Layanan</h5>
                    <a href="#">Pusat Bantuan</a>
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Tentang Kami</a>
                </div>
                <div class="col-md-3 footer-section">
                    <h5>Download App</h5>
                    <p>Dapatkan pengalaman terbaik dengan aplikasi mobile kami</p>
                    <div class="mt-3">
                        <button class="btn btn-light btn-sm me-2 mb-2">
                            <i class="fab fa-google-play me-1"></i> Google Play
                        </button>
                        <button class="btn btn-light btn-sm mb-2">
                            <i class="fab fa-apple me-1"></i> App Store
                        </button>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 HOTEL HEBAT. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">Login Diperlukan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Anda harus login untuk melakukan reservasi. Silakan login terlebih dahulu.
                </div>
                <div class="modal-footer">
                    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reservationForm = document.getElementById('reservationForm');
            const isLoggedIn = @json(Auth::check());
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('checkin').setAttribute('min', today);
            document.getElementById('checkin').addEventListener('change', function() {
                document.getElementById('checkout').setAttribute('min', this.value);
            });
            if (reservationForm) {
                reservationForm.addEventListener('submit', function(event) {
                    if (!isLoggedIn) {
                        event.preventDefault();
                        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                        loginModal.show();
                    }
                });
            }
        });
    </script>
</body>
</html>