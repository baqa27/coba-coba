<?php
// generate-cv.php
require __DIR__.'/vendor/autoload.php';

use Dompdf\Dompdf;

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CV - Muhammad Sultan Baqa</title>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;400;500;600&display=swap");

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Inter", sans-serif;
            background: #0b0f2f;
            color: #e0f2fe;
            line-height: 1.6;
        }

        .cv-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 35%;
            background: linear-gradient(135deg, #0b0f2f 0%, #1a1f4b 100%);
            padding: 40px 30px;
            border-right: 3px solid #8b5cf6;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .name {
            font-family: "Orbitron", sans-serif;
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(45deg, #8b5cf6, #06b6d4);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 10px;
        }

        .title {
            color: #06b6d4;
            font-size: 16px;
            font-weight: 500;
        }

        .contact-info {
            margin-bottom: 30px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .contact-icon {
            width: 20px;
            margin-right: 10px;
            color: #8b5cf6;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-family: "Orbitron", sans-serif;
            font-size: 18px;
            color: #06b6d4;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid #8b5cf6;
        }

        /* Main Content */
        .main-content {
            width: 65%;
            padding: 40px;
            background: #0b0f2f;
        }

        .summary {
            margin-bottom: 30px;
            text-align: justify;
        }

        .education-item, .experience-item, .project-item {
            margin-bottom: 20px;
            padding-left: 20px;
            border-left: 3px solid #8b5cf6;
        }

        .item-title {
            font-weight: 600;
            color: #e0f2fe;
            margin-bottom: 5px;
        }

        .item-subtitle {
            color: #06b6d4;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .item-details {
            font-size: 14px;
            color: #e0f2fe;
            opacity: 0.9;
        }

        .skills-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .skill-category {
            margin-bottom: 15px;
        }

        .skill-name {
            font-weight: 500;
            margin-bottom: 5px;
        }

        .skill-items {
            font-size: 14px;
            color: #e0f2fe;
            opacity: 0.8;
        }

        .certification-item {
            margin-bottom: 15px;
        }

        .grade {
            color: #8b5cf6;
            font-weight: 600;
        }

        /* Utilities */
        .bullet-list {
            list-style: none;
            padding-left: 0;
        }

        .bullet-list li {
            position: relative;
            padding-left: 20px;
            margin-bottom: 8px;
        }

        .bullet-list li:before {
            content: "▸";
            position: absolute;
            left: 0;
            color: #8b5cf6;
        }
    </style>
</head>
<body>
    <div class="cv-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="profile-header">
                <h1 class="name">Muhammad Sultan Baqa</h1>
                <div class="title">AI Engineer & Full-Stack Developer</div>
            </div>

            <div class="contact-info">
                <div class="contact-item">
                    <span class="contact-icon">📍</span>
                    <span>Bijongsari, Alian, Kebumen, Jawa Tengah</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">📞</span>
                    <span>0856-4342-6285</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">✉️</span>
                    <span>sultanbaqa05@gmail.com</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">🎂</span>
                    <span>27 Mei 2005</span>
                </div>
            </div>

            <div class="section">
                <h3 class="section-title">Education</h3>
                <div class="education-item">
                    <div class="item-title">S1 Teknik Informatika</div>
                    <div class="item-subtitle">Universitas Sains Al-Qur\'an (UNSIQ)</div>
                    <div class="item-details">Semester 5 | IPK: 3.75</div>
                </div>
            </div>

            <div class="section">
                <h3 class="section-title">Soft Skills</h3>
                <ul class="bullet-list">
                    <li>Problem Solving & Analytical Thinking</li>
                    <li>Teamwork & Communication</li>
                    <li>Manajemen Waktu</li>
                    <li>Inisiatif & Tanggung Jawab</li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="section">
                <h3 class="section-title">Career Objective</h3>
                <div class="summary">
                    Mahasiswa Teknik Informatika berorientasi pada teknologi cerdas dan efisien,
                    berkomitmen mengembangkan solusi berbasis <strong>Artificial Intelligence</strong>,
                    <strong>Machine Learning</strong>, dan <strong>Backend System</strong>.
                    Mencari peluang untuk berkontribusi dalam tim teknologi yang berfokus pada
                    inovasi digital dan efisiensi sistem.
                </div>
            </div>

            <div class="section">
                <h3 class="section-title">Work Experience & Projects</h3>

                <div class="experience-item">
                    <div class="item-title">Penjaga Toko Bangunan</div>
                    <div class="item-subtitle">2019 – 2023</div>
                    <ul class="bullet-list">
                        <li>Mengelola transaksi dan stok barang harian</li>
                        <li>Melatih ketelitian dan tanggung jawab dalam pengelolaan data penjualan</li>
                    </ul>
                </div>

                <div class="experience-item">
                    <div class="item-title">PKL – CV Jaya Warsa</div>
                    <div class="item-subtitle">Bidang Teknik Mesin</div>
                    <ul class="bullet-list">
                        <li>Mempelajari dasar-dasar perawatan mesin dan proses produksi</li>
                        <li>Mengembangkan disiplin kerja dan problem solving teknis</li>
                    </ul>
                </div>

                <div class="project-item">
                    <div class="item-title">Sistem Manajemen Stok Toko Bangunan</div>
                    <ul class="bullet-list">
                        <li>Membangun sistem manajemen stok berbasis <strong>Laravel & MySQL</strong></li>
                        <li>Mengintegrasikan <strong>API RajaOngkir</strong> untuk ongkos kirim otomatis</li>
                        <li>Menambahkan fitur laporan keuangan, absensi, dan nota otomatis</li>
                    </ul>
                </div>
            </div>

            <div class="section">
                <h3 class="section-title">Technical Skills</h3>
                <div class="skills-grid">
                    <div class="skill-category">
                        <div class="skill-name">Programming Languages</div>
                        <div class="skill-items">PHP, JavaScript, Python, Dart</div>
                    </div>
                    <div class="skill-category">
                        <div class="skill-name">Frameworks</div>
                        <div class="skill-items">Laravel, Flutter, Tailwind CSS</div>
                    </div>
                    <div class="skill-category">
                        <div class="skill-name">Database</div>
                        <div class="skill-items">MySQL, Firebase</div>
                    </div>
                    <div class="skill-category">
                        <div class="skill-name">Tools & Platforms</div>
                        <div class="skill-items">Git, VS Code, Figma, Docker</div>
                    </div>
                    <div class="skill-category">
                        <div class="skill-name">Focus Areas</div>
                        <div class="skill-items">Machine Learning, Backend Development, AI Systems</div>
                    </div>
                </div>
            </div>

            <div class="section">
                <h3 class="section-title">Certifications</h3>
                <div class="certification-item">
                    <div class="item-title">Add Class UI/UX Mobile Design</div>
                    <div class="item-subtitle">Himpunan Mahasiswa Teknik Informatika (HIMTI)</div>
                    <div class="item-details">
                        Tema: "Unlock Your Creative Power: Design Solutions for the Future"<br>
                        <span class="grade">Nilai: 73</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>';

// Create PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Save PDF file
$output = $dompdf->output();
file_put_contents('public/cv.pdf', $output);

echo "✅ CV Modern Dark Theme berhasil dibuat!\n";
echo "📁 File: public/cv.pdf\n";
echo "🌐 Akses: http://127.0.0.1:8000/cv.pdf\n";
echo "🎨 Tema: Dark Modern dengan aksen Galaxy\n";
