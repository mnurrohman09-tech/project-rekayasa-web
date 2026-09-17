<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Mahasiswa - {{ $mahasiswa['nama'] }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7fb;
            color: #212529;
        }

        /* NAVBAR */
        .navbar-custom {
            background: linear-gradient(135deg, #0d6efd, #4f46e5);
            padding: 16px 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 20px;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #0d6efd, #4f46e5);
            min-height: 330px;
            padding-top: 40px;
            color: white;
        }

        .hero-title {
            font-size: 42px;
            font-weight: 700;
        }

        .hero-text {
            opacity: 0.85;
            font-size: 17px;
        }

        /* PROFILE CARD */
        .profile-card {
            margin-top: -120px;
            border: none;
            border-radius: 24px;
            overflow: hidden;
            background: white;
        }

        /* PROFILE HEADER */
        .profile-header {
            padding: 35px;
            text-align: center;
        }

        /* AVATAR */
        .avatar {
    width: 135px;
    height: 135px;
    margin: auto;
    border-radius: 50%;
    overflow: hidden;
    border: 6px solid white;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

        .student-name {
            font-size: 28px;
            font-weight: 700;
            margin-top: 20px;
            margin-bottom: 5px;
        }

        .student-prodi {
            color: #6c757d;
            font-size: 16px;
        }

        /* STATUS */
        .status-active {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            background: #dcfce7;
            color: #15803d;

            padding: 8px 16px;
            border-radius: 50px;

            font-size: 14px;
            font-weight: 600;

            margin-top: 15px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
        }

        /* INFORMATION */
        .information {
            padding: 10px 35px 35px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .info-box {
            display: flex;
            align-items: center;
            gap: 15px;

            padding: 18px;

            background: #f8fafc;
            border-radius: 15px;

            margin-bottom: 15px;

            transition: 0.2s;
        }

        .info-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        .info-icon {
            width: 45px;
            height: 45px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #e7f0ff;
            color: #0d6efd;

            border-radius: 12px;

            font-size: 20px;
        }

        .info-label {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 2px;
        }

        .info-value {
            font-weight: 600;
            font-size: 15px;
        }

        /* FOOTER */
        footer {
            margin-top: 70px;
            background: #111827;
            color: #9ca3af;
            padding: 25px 0;
        }

        footer strong {
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {

            .hero {
                min-height: 280px;
            }

            .hero-title {
                font-size: 30px;
            }

            .profile-card {
                margin-top: -90px;
            }

            .profile-header {
                padding: 30px 20px;
            }

            .information {
                padding: 10px 20px 25px;
            }

            .student-name {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <!-- ================= NAVBAR ================= -->

    <nav class="navbar navbar-dark navbar-custom">
        <div class="container">

            <a class="navbar-brand" href="#">
                <i class="bi bi-mortarboard-fill me-2"></i>
                Profile Mahasiswa
            </a>

            <span class="text-white">
                <i class="bi bi-person-circle fs-4"></i>
            </span>

        </div>
    </nav>


    <!-- ================= HERO ================= -->

    <section class="hero">

        <div class="container text-center">

            <h1 class="hero-title">
                Profil Mahasiswa
            </h1>

            <p class="hero-text">
                Informasi dan data mahasiswa
            </p>

        </div>

    </section>


    <!-- ================= PROFILE ================= -->

    <main class="container">

        <div class="profile-card shadow-lg">

            <!-- PROFILE HEADER -->

            <div class="profile-header">

                <!-- Avatar -->
                <div class="avatar">
    <img src="{{ asset('images/profil.jpg') }}" alt="Foto Profil">
</div>

                <h2 class="student-name">
                    {{ $mahasiswa['nama'] }}
                </h2>

                <p class="student-prodi">
                    {{ $mahasiswa['prodi'] }}
                </p>

                <!-- Status -->
                <div class="status-active">

                    <span class="status-dot"></span>

                    {{ $mahasiswa['status'] }}

                </div>

            </div>


            <!-- ================= INFORMATION ================= -->

            <div class="information">

                <h3 class="section-title">
                    <i class="bi bi-person-vcard me-2"></i>
                    Informasi Mahasiswa
                </h3>


                <!-- NIM -->

                <div class="info-box">

                    <div class="info-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>

                    <div>

                        <div class="info-label">
                            Nomor Induk Mahasiswa
                        </div>

                        <div class="info-value">
                            {{ $mahasiswa['nim'] }}
                        </div>

                    </div>

                </div>


                <!-- PRODI -->

                <div class="info-box">

                    <div class="info-icon">
                        <i class="bi bi-book"></i>
                    </div>

                    <div>

                        <div class="info-label">
                            Program Studi
                        </div>

                        <div class="info-value">
                            {{ $mahasiswa['prodi'] }}
                        </div>

                    </div>

                </div>


                <!-- EMAIL -->

                <div class="info-box">

                    <div class="info-icon">
                        <i class="bi bi-envelope"></i>
                    </div>

                    <div>

                        <div class="info-label">
                            Email
                        </div>

                        <div class="info-value">
                            {{ $mahasiswa['email'] }}
                        </div>

                    </div>

                </div>


                <!-- KAMPUS -->

                <div class="info-box">

                    <div class="info-icon">
                        <i class="bi bi-building"></i>
                    </div>

                    <div>

                        <div class="info-label">
                            Kampus
                        </div>

                        <div class="info-value">
                            {{ $mahasiswa['kampus'] }}
                        </div>

                    </div>

                </div>


                <!-- STATUS -->

                <div class="info-box">

                    <div class="info-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <div>

                        <div class="info-label">
                            Status Akademik
                        </div>

                        <div class="info-value">
                            {{ $mahasiswa['status'] }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>


    <!-- ================= FOOTER ================= -->

    <footer>

        <div class="container text-center">

            <p class="mb-1">
                <strong>Profile Mahasiswa</strong>
            </p>

            <p class="mb-0">
                &copy; 2026 Universitas Pamulang
            </p>

        </div>

    </footer>


    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>