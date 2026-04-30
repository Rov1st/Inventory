{{-- resources/views/about.blade.php --}}
@extends('layout.app')

@section('title', 'Tentang Kami')

@section('content')
    <style>
        .about-header {
            background: white;
            padding: 50px 40px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            text-align: center;
        }

        .about-title {
            font-size: 36px;
            font-weight: bold;
            color: #22262f;
            margin-bottom: 15px;
            border-bottom: 3px solid #22262f;
            display: inline-block;
            padding-bottom: 10px;
        }

        .about-subtitle {
            font-size: 18px;
            color: #6b7280;
            line-height: 1.8;
            margin-top: 20px;
        }

        .school-info {
            background: linear-gradient(135deg, #22262f 0%, #2c3240 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin: 30px 0;
            text-align: center;
            box-shadow: 0 4px 12px rgba(34, 38, 47, 0.3);
        }

        .school-info h3 {
            font-size: 20px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .school-info p {
            font-size: 15px;
            color: #e5e7eb;
            margin-bottom: 0;
        }

        .team-section {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .team-title {
            font-size: 28px;
            font-weight: bold;
            color: #22262f;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        .team-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(135deg, #22262f 0%, #2c3240 100%);
            border-radius: 2px;
        }

        .team-member {
            background: linear-gradient(135deg, #fafbfc 0%, #f9fafb 100%);
            padding: 30px 25px;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
            text-align: center;
            height: 100%;
        }

        .team-member:hover {
            transform: translateY(-5px);
            border-color: #22262f;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .member-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #22262f 0%, #2c3240 100%);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(34, 38, 47, 0.3);
        }

        .member-icon svg {
            width: 40px;
            height: 40px;
            stroke: white;
        }

        .member-name {
            font-size: 20px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .member-role {
            font-size: 14px;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
        }

        .member-description {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
        }

        .project-info {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .project-title {
            font-size: 24px;
            font-weight: bold;
            color: #22262f;
            margin-bottom: 20px;
            text-align: center;
        }

        .project-description {
            font-size: 15px;
            color: #374151;
            line-height: 1.8;
            text-align: center;
        }

        .highlight-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            border-radius: 8px;
            margin-top: 25px;
        }

        .highlight-box p {
            margin-bottom: 0;
            color: #92400e;
            font-size: 14px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .about-header {
                padding: 30px 25px;
            }

            .about-title {
                font-size: 28px;
            }

            .about-subtitle {
                font-size: 16px;
            }

            .team-section, .project-info {
                padding: 30px 25px;
            }

            .team-title {
                font-size: 24px;
            }
        }
    </style>

    <div class="container">
        <!-- Header Section -->
        <div class="about-header">
            <h1 class="about-title">Tentang Kami</h1>
            <p class="about-subtitle">
                Sistem Manajemen Inventaris Barang ini dikembangkan sebagai bagian dari program Praktik Kerja Lapangan (PKL)
                dengan tujuan membantu perusahaan dalam mengelola peminjaman dan permintaan barang secara efisien dan terstruktur.
            </p>

            <div class="school-info">
                <h3>SMK Negeri 13 Bandung</h3>
                <p>Program Praktik Kerja Lapangan 2025/2026</p>
            </div>
        </div>

        <!-- Team Section -->
        <div class="team-section">
            <h2 class="team-title">Tim Pengembang</h2>

            <div class="row g-4 mt-3">
                <div class="col-md-4">
                    <div class="team-member">
                        <div class="member-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <div class="member-name">Fa'iq Halul Danendra</div>
                        <div class="member-role">Full-Stack Developer</div>
                        <p class="member-description">
                            Bertanggung jawab atas pengembangan backend dan frontend sistem,
                            serta integrasi database untuk memastikan sistem berjalan dengan optimal.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="team-member">
                        <div class="member-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <div class="member-name">Salsabila Apriliani Subarni</div>
                        <div class="member-role">Frontend Developer (Support)</div>
                        <p class="member-description">
                            Berkontribusi dalam perancangan antarmuka pengguna untuk
                            mendukung pengalaman pengguna yang nyaman dan efisien.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="team-member">
                        <div class="member-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <div class="member-name">Reykisha Rytzkayla Rizalia</div>
                        <div class="member-role">Full Stack Delevoper</div>
                        <p class="member-description">
                            Membangun dan menangani fitur CRUD, mengatur tampilan web,
                            serta menangani bug dan error agar website berjalan secara optimal.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project Info Section -->
        <div class="project-info">
            <h3 class="project-title">Tentang Proyek Ini</h3>
            <p class="project-description">
                Sistem Manajemen Inventaris ini dirancang untuk memudahkan proses pencatatan peminjaman dan permintaan barang
                di lingkungan perusahaan. Dengan fitur yang lengkap dan user-friendly, sistem ini membantu admin dalam memantau
                status barang, mencatat riwayat transaksi, dan mengelola stok secara real-time.
            </p>

            <div class="highlight-box">
                <p>
                    <strong>💡 Fitur Utama:</strong> Pencatatan peminjaman & permintaan barang, tracking status real-time,
                    manajemen stok otomatis, laporan riwayat transaksi, dan notifikasi pengembalian barang.
                </p>
            </div>
        </div>
    </div>
@endsection
