
    <style>
    :root{
      --card: #ffffff;
      --accent: #2563eb;
      --muted: #6b7280;
      --radius: 12px;
      --duration: 320ms;
      --shadow: 0 6px 18px rgba(20,20,40,0.06);
    }

    html,body{
      height:100%;
      margin:0;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(180deg,var(--bg),#eef2ff 60%);
      color:#111827;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    .container{
      max-width:900px;
      margin:40px auto;
      padding:24px;
    }

    header {
      margin-bottom:18px;
      display:flex;
      gap:16px;
      align-items:center;
    }
    header h1{
      font-size:20px;
      margin:0;
    }
    header p{
      margin:0;
      color:var(--muted);
      font-size:14px;
    }

    .accordion {
      display:block;
      gap:14px;
    }

    .accordion-item{
      background:var(--card);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      overflow:visible;
      border:1px solid rgba(15,23,42,0.04);
    }

    .accordion-header{
      margin:0;
    }

    .accordion-trigger{
      width:100%;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:12px;
      padding:18px 18px;
      font-size:16px;
      font-weight:600;
      background:transparent;
      border:0;
      cursor:pointer;
      text-align:left;
      border-radius:inherit;
    }
    .accordion-trigger:hover{ background:rgba(37,99,235,0.04); }
    .accordion-trigger:focus{
      outline:3px solid rgba(37,99,235,0.15);
      outline-offset:2px;
    }

    .title-left{
      display:flex;
      gap:12px;
      align-items:center;
    }
    .step-badge{
      min-width:36px;
      height:36px;
      display:inline-grid;
      place-items:center;
      border-radius:10px;
      background:linear-gradient(180deg,rgba(37,99,235,0.12),rgba(37,99,235,0.06));
      color:var(--accent);
      font-weight:700;
      font-size:14px;
    }

    .accordion-panel{
      padding:0 18px;
      overflow:hidden;
      max-height:0;
      transition: max-height var(--duration) cubic-bezier(.2,.9,.3,1);
      /* small visual padding at bottom when open */
    }

    .accordion-panel .panel-inner{
      padding:14px 0 18px 0;
      color:#374151;
      line-height:1.6;
    }

    /* Rotate chevron when open */
    .chev{
      transition: transform var(--duration) cubic-bezier(.2,.9,.3,1);
      width:18px;
      height:18px;
      display:inline-block;
      flex-shrink:0;
    }
    .accordion-item.is-open .chev{ transform: rotate(90deg); }

    /* small helper for meta text */
    .meta{ font-size:13px; color:var(--muted); margin-top:6px; }

    /* responsive tweaks */
    @media (max-width:520px){
      .accordion-trigger{ padding:14px; font-size:15px; }
      .container{ padding:16px; }
    }
  </style>
    
    <!-- Navbar & Carousel Start -->
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
            <a href="?h=home" class="navbar-brand d-flex align-items-center">
                <img src="img/logoklungkung.png" alt="Logo Pemkab Klungkung" height="40" class="me-2">
                <span class="fw-bold brand-text small d-inline">CSIRT KLUNGKUNG</span>
            </a>

            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="?h=home" class="nav-item nav-link">Home</a>
                    <a href="?h=tentang" class="nav-item nav-link">Tentang</a>
                    <a href="?h=blog" class="nav-item nav-link">Artikel</a>
                    <a href="?h=berita" class="nav-item nav-link">Berita</a>
                    <a href="https://csirtklungkung.klungkungkab.go.id/Dokumen_RFC2350.pdf" target='_blank' class="nav-item nav-link">RFC 2350</a>
                    <a href="https://csirtklungkung.klungkungkab.go.id/0x66635FFA4F0F7851.asc" target='_blank' class="nav-item nav-link">PGP Public Key</a>
                    <a href="https://aduancsirtklk.klungkungkab.go.id/" class="nav-item nav-link">Pengaduan</a>
                    <a href="?h=corpu" class="nav-item nav-link active">CORPU</a>
                    <a href="?h=kontak" class="nav-item nav-link">Kontak</a>
                </div>
            </div>
        </nav>

        <div class="container-fluid bg-primary py-5 bg-header">
    </div>
    <!-- Navbar & Carousel End -->

    <!-- About Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-0">
            <div class="container-fluid position-relative p-0">
              <p><img src="kiwatengen/banner_header_corpu.png" class="w-100 me-2" alt="banner header corpu"></p>
            </div>
            <div class="section-title text-center position-relative pb-3 mb-3">
                <h5 class="fw-bold text-primary text-uppercase">CORPU Kiwa Tengen</h5>
            </div>
            <p class="mb-4">Corpu (Corporate University) Kiwa Tengen merupakan platform pembelajaran digital yang dikembangkan TTIS/CSIRT Klungkung melalui pilar Education Network dalam rangka meningkatkan pemahaman dan kompetensi di bidang keamanan siber. Dengan konsep Kiwa Tengen para pembaca diajak untuk senantiasa menyadari bahwa era digital tak pernah lepas dari dua hal yang berlawanan (Rwa Bhineda), antara kiri (kiwa) dan tengen (kanan), antara faktor aneka manfaat era digital dan dampak negatif yang menyertainya ibarat sekeping mata uang.

            <p class="mb-4">Di sini pembaca akan mempelajari berbagai materi terkait tata kelola  keamanan siber, pencegahan serangan serta penanganan insiden keamanan siber. Materi disusun secara bertahap agar mudah diikuti  dan relevan dengan kebutuhan praktis di lapangan.</p>

            <p class="mb-4">Untuk mengukur tingkat penguasaan materi, tersedia kuis interaktif yang dapat membantu peserta mengevaluasi pemahaman sekaligus memperkuat kemampuan dalam merespon ancaman siber.</p>

            <p class="mb-4">Melalui Corpu Kiwa Tengen, TTIS/CSIRT Klungkung berkomitmen mendukung terciptanya ekosistem digital yang lebih aman, tangguh, dan berdaya saing. Bersama Kiwa Tengen, Klungkung Tangguh Hadapi Serangan Siber.</p>
        </div>

        <main class="container py-0" aria-labelledby="page-title">
            <header>
            <div>
                <h1 id="page-title">Topik 1 : Pengenalan Keamanan Siber</h1>
                <p><img src="kiwatengen/Topik_1.png" alt="Topik 1 : Pengenalan Keamanan Siber" height="450" class="me-2"></p>
            </div>
            </header>

            <section class="accordion" id="tutorial-accordion" aria-label="Langkah-langkah tutorial">
            <!-- Item 1 -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-1"
                    id="trigger-step-1"
                    >
                    <span class="title-left">
                    <span class="step-badge">1</span>
                    <span>Sub Topik 1.1 : Apa Itu Keamanan Siber?</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-1" role="region" aria-labelledby="trigger-step-1" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik 1.1.png" alt="Sub Topik 1.1 : Apa Itu Keamanan Siber?" height="450" class="me-2"></p>
                    <p>Keamanan siber adalah segala upaya untuk melindungi perangkat, jaringan, dan informasi yang kita gunakan dalam kehidupan sehari-hari maupun pekerjaan agar tidak disalahgunakan oleh pihak yang tidak bertanggung jawab. Informasi yang dimaksud bisa berupa data pribadi, seperti nomor identitas dan akun media sosial, maupun data penting milik pemerintah, seperti dokumen administrasi dan arsip layanan publik.</p>
                    <p class="meta">Estimasi: 5–10 menit</p>
                    <p><a href="kiwatengen/Subtopik_1_1.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-1-1" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-2"
                    id="trigger-step-2"
                    >
                    <span class="title-left">
                    <span class="step-badge">2</span>
                    <span>Sub Topik 1.2 : Pentingnya Keamanan Siber Untuk PemDa & Masyarakat</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-2" role="region" aria-labelledby="trigger-step-2" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik 1.2.png" alt="Sub Topik 1.2 : Pentingnya Keamanan Siber Untuk PemDa & Masyarakat" height="450" class="me-2"></p>
                    <p>Subtopik ini akan menjelaskan mengapa keamanan siber memiliki peran strategis, baik dalam menjaga keberlangsungan pemerintahan daerah maupun melindungi masyarakat dari kerugian pribadi.</p>
                    <p class="meta">Estimasi: 10–15 menit (tergantung koneksi)</p>
                    <p><a href="kiwatengen/Subtopik_1_2.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-1-2" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article> 

            <!-- Item  -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-3"
                    id="trigger-step-3"
                    >
                    <span class="title-left">
                    <span class="step-badge">3</span>
                    <span>Sub Topik 1.3 : Peraturan & Kebijakan Terkait</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik 1.3.png" alt="Sub Topik 1.3 : Peraturan & Kebijakan Terkait" height="450" class="me-2"></p>
                    <p>Melalui pemahaman regulasi ini, ASN dapat lebih disiplin dalam mengelola data instansi, sedangkan masyarakat semakin sadar akan hak dan kewajiban digitalnya. Dengan demikian, aturan bukan sekadar dokumen hukum, tetapi pedoman nyata untuk menciptakan ekosistem digital yang aman, terpercaya, dan bermanfaat bagi semua.</p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_1_3.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-1-3" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item 4 -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-4"
                    id="trigger-step-4"
                    >
                    <span class="title-left">
                    <span class="step-badge">4</span>
                    <span>Sub Topik 1.4 : Peran ASN dan Masyarakat dalam Menjaga Keamanan Data</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik 1.4.png" alt="Sub Topik 1.4 : Peran ASN dan Masyarakat dalam Menjaga Keamanan Data" height="450" class="me-2"></p>
                    <p>Melalui subtopik ini, peserta diharapkan tidak hanya mengetahui teori, tetapi juga mampu menerapkan langkah konkret sesuai perannya. Harapan kami, subtopik ini dapat menjadi panduan praktis yang memudahkan ASN dan masyarakat untuk bekerja sama dalam menjaga kerahasiaan, integritas, dan keamanan data. </p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_1_4.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-1-4" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item 5 
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-5"
                    id="trigger-step-5"
                    >
                    <span class="title-left">
                    <span class="step-badge">5</span>
                    <span>Quiz</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-4" role="region" aria-labelledby="trigger-step-4" class="accordion-panel">
                <div class="panel-inner">
                    <p>Setelah mempelajari materi, uji pemahaman Anda melalui kuis interaktif. Kuis ini dirancang untuk membantu mengukur penguasaan materi sekaligus memperkuat kesiapan dalam menghadapi insiden keamanan informasi.</p>
                    <p class="meta">Estimasi: 10-20 Menit</p>
                    <p><a href="https://corpukiwatengen.my.canva.site/dag0dkjqjq8" target="_blank" class="btn btn-primary py-2 px-4">Mulai Quiz</a></p>
                </div>
                </div>
            </article>-->
            </section>
        </main>

        <!-- Topik 2 -->
        <main class="container py-0" aria-labelledby="page-title">
            <header>
            <div>
                <h1 id="page-title">Topik 2 : Ancaman Siber yang Sering Terjadi</h1>
                <p><img src="kiwatengen/Topik_2.png" alt="Topik 2 : Ancaman Siber yang Sering Terjadi" height="450" class="me-2"></p>
            </div>
            </header>

            <section class="accordion" id="tutorial-accordion" aria-label="Langkah-langkah tutorial">
            <!-- Item 1 -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-1"
                    id="trigger-step-1"
                    >
                    <span class="title-left">
                    <span class="step-badge">1</span>
                    <span>Sub Topik 2.1 : Phishing</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-1" role="region" aria-labelledby="trigger-step-1" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_2_1.png" alt="Sub Topik 2.1 : Phishing" height="450" class="me-2"></p>
                    <p>Phishing merupakan salah satu ancaman siber paling sering terjadi di Indonesia, termasuk di lingkungan pemerintahan daerah maupun masyarakat umum. Modusnya semakin canggih dari tahun ke tahun, mulai dari email palsu, pesan WhatsApp, SMS penipuan, hingga kombinasi beberapa saluran komunikasi digital..</p>
                    <p class="meta">Estimasi: 5–10 menit</p>
                    <p><a href="kiwatengen/Subtopik_2_1.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-2-1" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-2"
                    id="trigger-step-2"
                    >
                    <span class="title-left">
                    <span class="step-badge">2</span>
                    <span>Sub Topik 2.2 : Malware & Ransomware</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-2" role="region" aria-labelledby="trigger-step-2" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_2_2.png" alt="Sub Topik 2.2 : Malware & Ransomware" height="450" class="me-2"></p>
                    <p>Malware merupakan singkatan dari malicious software, yaitu perangkat lunak berbahaya yang dirancang untuk merusak, mengambil alih, atau mencuri data dari perangkat digital tanpa izin pengguna.</p>
                    <p class="meta">Estimasi: 10–15 menit (tergantung koneksi)</p>
                    <p><a href="kiwatengen/Subtopik_2_2.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-2-2" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article> 

            <!-- Item  -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-3"
                    id="trigger-step-3"
                    >
                    <span class="title-left">
                    <span class="step-badge">3</span>
                    <span>Sub Topik 2.3 : Kebocoran Data</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_2_3.png" alt="Sub Topik 2.3 : Kebocoran Data" height="450" class="me-2"></p>
                    <p>Kebocoran data bukan lagi sekadar berita yang muncul sesekali di media nasional, ia sudah menjadi ancaman nyata yang menyentuh kehidupan masyarakat sehari-hari dan memengaruhi kepercayaan publik terhadap pemerintah.</p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_2_3.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-2-3" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item 4 -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-4"
                    id="trigger-step-4"
                    >
                    <span class="title-left">
                    <span class="step-badge">4</span>
                    <span>Sub Topik 2.4 : Ancaman Pada Media Sosial</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_2_4.png" alt="Sub Topik 2.4 : Ancaman Pada Media Sosial" height="450" class="me-2"></p>
                    <p>Media sosial kini menjadi bagian tak terpisahkan dari kehidupan masyarakat dan pemerintahan. Bagi ASN, media sosial adalah sarana komunikasi publik, promosi program pemerintah, serta alat untuk mendengarkan aspirasi masyarakat. </p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_2_4.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-2-4" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item 5  -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-4"
                    id="trigger-step-4"
                    >
                    <span class="title-left">
                    <span class="step-badge">5</span>
                    <span>Sub Topik 2.5 : Social Engineering</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_2_5.png" alt="Sub Topik 2.5 : Social Engineering" height="450" class="me-2"></p>
                    <p>Perkembangan teknologi membuat batas antara dunia digital dan dunia nyata semakin tipis. Masyarakat semakin bergantung pada layanan digital, baik untuk komunikasi, transaksi, hingga pelayanan publik. </p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_2_5.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-2-5" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>
            </section>
        </main>

        <!-- Topik 3 -->
        <main class="container py-0" aria-labelledby="page-title">
            <header>
            <div>
                <h1 id="page-title">Topik 3 : Perlindungan Data & Etika Digital</h1>
                <p><img src="kiwatengen/Topik_3.png" alt="Topik 3 : Perlindungan Data & Etika Digital" height="450" class="me-2"></p>
            </div>
            </header>

            <section class="accordion" id="tutorial-accordion" aria-label="Langkah-langkah tutorial">
            <!-- Item 1 -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-1"
                    id="trigger-step-1"
                    >
                    <span class="title-left">
                    <span class="step-badge">1</span>
                    <span>Sub Topik 3.1 : Cara Membuat Password Kuat & Manajemen Akun</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-1" role="region" aria-labelledby="trigger-step-1" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_3_1.png" alt="Sub Topik 3.1 : Cara Membuat Password Kuat & Manajemen Akun" height="450" class="me-2"></p>
                    <p>Setiap layanan itu membutuhkan akun digital dan setiap akun membutuhkan keamanan. Maka, menjaga akun bukan lagi hal sepele, melainkan fondasi utama perlindungan data pribadi dan institusi.</p>
                    <p class="meta">Estimasi: 5–10 menit</p>
                    <p><a href="kiwatengen/Subtopik_3_1.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-3-1-new" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-2"
                    id="trigger-step-2"
                    >
                    <span class="title-left">
                    <span class="step-badge">2</span>
                    <span>Sub Topik 3.2 : Perlindungan Data Pribadi</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-2" role="region" aria-labelledby="trigger-step-2" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_3_2.png" alt="Sub Topik 3.2 : Perlindungan Data Pribadi" height="450" class="me-2"></p>
                    <p>Perlindungan data bukan hanya kewajiban lembaga pemerintah, tetapi juga tanggung jawab individu setiap pengguna layanan digital. Dengan meningkatnya kesadaran dan kedisiplinan dalam mengelola data, kita turut berperan mencegah penyalahgunaan identitas, penipuan digital, serta kebocoran informasi yang dapat merugikan diri sendiri maupun instansi.</p>
                    <p class="meta">Estimasi: 10–15 menit (tergantung koneksi)</p>
                    <p><a href="kiwatengen/Subtopik_3_2.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-3-2-new" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article> 

            <!-- Item  -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-3"
                    id="trigger-step-3"
                    >
                    <span class="title-left">
                    <span class="step-badge">3</span>
                    <span>Sub Topik 3.3 : Etika Digital bagi ASN dan masyarakat</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_3_3.png" alt="Sub Topik 3.3 : Etika Digital bagi ASN dan masyarakat" height="450" class="me-2"></p>
                    <p>Etika digital adalah pedoman perilaku dalam menggunakan teknologi dan berinteraksi di dunia maya dengan tanggung jawab, kesadaran, dan rasa hormat terhadap sesama.</p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_3_3.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-3-3-new" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item 4 -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-4"
                    id="trigger-step-4"
                    >
                    <span class="title-left">
                    <span class="step-badge">4</span>
                    <span>Sub Topik 3.4 : Jejak Digital dan Keamanan Privasi Online</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_3_4.png" alt="Sub Topik 3.4 : Jejak Digital dan Keamanan Privasi Online" height="450" class="me-2"></p>
                    <p>ASN diharapkan dapat menjadi teladan dalam menjaga etika dan keamanan informasi di ruang siber, sementara masyarakat mampu melindungi diri dari risiko penyalahgunaan data dan reputasi di dunia maya</p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_3_4.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-3-4-new" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>
            </section>
        </main>

        <!-- Topik 4 -->
        <main class="container py-0" aria-labelledby="page-title">
            <header>
            <div>
                <h1 id="page-title">Topik 4 : Tanggap Insiden Siber</h1>
                <p><img src="kiwatengen/Topik_4.png" alt="Topik 4 : Tanggap Insiden Siber" height="450" class="me-2"></p>
            </div>
            </header>

            <section class="accordion" id="tutorial-accordion" aria-label="Langkah-langkah tutorial">
            <!-- Item 1 -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-1"
                    id="trigger-step-1"
                    >
                    <span class="title-left">
                    <span class="step-badge">1</span>
                    <span>Sub Topik 4.1 : Apa Itu Insiden Siber?</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-1" role="region" aria-labelledby="trigger-step-1" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_4_1.png" alt="Sub Topik 4.1 : Apa Itu Insiden Siber?" height="450" class="me-2"></p>
                    <p>Melalui subtopik ini, diharapkan ASN dan masyarakat Kabupaten Klungkung dapat lebih waspada dan bertanggung jawab dalam menjaga sistem serta data yang mereka gunakan setiap hari.</p>
                    <p class="meta">Estimasi: 5–10 menit</p>
                    <p><a href="kiwatengen/Subtopik_4_1.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-4-1" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-2"
                    id="trigger-step-2"
                    >
                    <span class="title-left">
                    <span class="step-badge">2</span>
                    <span>Sub Topik 4.2 : Tanda-Tanda Terjadinya Serangan Siber</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-2" role="region" aria-labelledby="trigger-step-2" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_4_2.png" alt="Sub Topik 4.2 : Tanda-Tanda Terjadinya Serangan Siber" height="450" class="me-2"></p>
                    <p>Melalui subtopik ini, diharapkan ASN dan masyarakat Kabupaten Klungkung mampu mengenali pola-pola serangan siber secara dini, mulai dari email mencurigakan, aktivitas jaringan yang tidak wajar, hingga munculnya notifikasi atau perubahan aneh pada sistem. Kesadaran dan respons cepat dari setiap pengguna menjadi bagian penting dari ketahanan siber daerah.</p>
                    <p class="meta">Estimasi: 10–15 menit (tergantung koneksi)</p>
                    <p><a href="kiwatengen/Subtopik_4_2.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-4-2" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article> 

            <!-- Item  -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-3"
                    id="trigger-step-3"
                    >
                    <span class="title-left">
                    <span class="step-badge">3</span>
                    <span>Sub Topik 4.3 : Langkah Awal Jika Mengalami Insiden Siber</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_4_3.png" alt="Sub Topik 4.3 : Langkah Awal Jika Mengalami Insiden Siber" height="450" class="me-2"></p>
                    <p>Melalui subtopik ini, ASN dan masyarakat Kabupaten Klungkung diharapkan mampu bertindak cepat, tepat, dan terkoordinasi dengan mengikuti tiga tahapan utama penanganan insiden: Lapor – Isolasi – Recovery. Pendekatan ini sesuai dengan pedoman Badan Siber dan Sandi Negara (BSSN, 2024) dan praktik terbaik Computer Security Incident Response Team (CSIRT) tingkat nasional.</p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_4_3.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-4-3" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item 4 -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-4"
                    id="trigger-step-4"
                    >
                    <span class="title-left">
                    <span class="step-badge">4</span>
                    <span>Sub Topik 4.4 : Peran Tim Tanggap Insiden Siber (TTIS) Klungkung</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_4_4.png" alt="Sub Topik 4.4 : Peran Tim Tanggap Insiden Siber (TTIS) Klungkung" height="450" class="me-2"></p>
                    <p>Melalui subtopik ini, diharapkan ASN dan masyarakat Kabupaten Klungkung mampu memahami bagaimana TTIS Klungkung berperan penting dalam menangani, memitigasi, dan mencegah serangan siber di lingkungan pemerintahan daerah</p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_4_4.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-4-4" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>

            <!-- Item 5 -->
            <article class="accordion-item">
                <h3 class="accordion-header">
                <button
                    class="accordion-trigger"
                    aria-expanded="false"
                    aria-controls="panel-step-5"
                    id="trigger-step-5"
                    >
                    <span class="title-left">
                    <span class="step-badge">5</span>
                    <span>Sub Topik 4.5 : Pemulihan dan Evaluasi Pasca-Insiden</span>
                    </span>
                    <svg class="chev" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M8 6L16 12L8 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                </h3>
                <div id="panel-step-3" role="region" aria-labelledby="trigger-step-3" class="accordion-panel">
                <div class="panel-inner">
                    <p class="text-center"><img src="kiwatengen/Subtopik_4_5.png" alt="Sub Topik 4.5 : Pemulihan dan Evaluasi Pasca-Insiden" height="450" class="me-2"></p>
                    <p>Melalui subtopik ini, diharapkan ASN dan masyarakat Kabupaten Klungkung mampu memahami pentingnya pemulihan yang aman, evaluasi berbasis data, dan penerapan pembelajaran dari setiap insiden agar tidak terulang. Prinsip “Recover, Reflect, Reinforce” menjadi dasar utama dalam membangun ketahanan siber daerah yang tangguh dan berkelanjutan</p>
                    <p class="meta">Estimasi: 10–15 menit</p>
                    <p><a href="kiwatengen/Subtopik_4_5.pdf" target="_blank" class="btn btn-primary py-2 px-4">Mulai Materi</a>
                    <a href="https://corpukiwatengen.my.canva.site/quiz-subtopik-4-5" target="_blank" class="btn btn-primary py-2 px-4">Quiz</a></p>
                </div>
                </div>
            </article>
            </section>
        </main>

    </div>
    <!-- About End -->

    <script>
    // Accordion (one-open-only) dengan animasi tinggi dinamis & aksesibilitas
    (function(){
      const triggers = document.querySelectorAll('.accordion-trigger');

      function closeItem(item) {
        const btn = item.querySelector('.accordion-trigger');
        const panel = item.querySelector('.accordion-panel');

        // set current height (so transition has a start value), lalu ke 0
        panel.style.maxHeight = panel.scrollHeight + 'px';
        // Force repaint to ensure transition
        requestAnimationFrame(() => {
          panel.style.maxHeight = '0';
        });

        btn.setAttribute('aria-expanded', 'false');
        item.classList.remove('is-open');
      }

      function openItem(item) {
        const btn = item.querySelector('.accordion-trigger');
        const panel = item.querySelector('.accordion-panel');

        // tutup item lain (behaviour accordion)
        document.querySelectorAll('.accordion-item.is-open').forEach(other => {
          if (other !== item) closeItem(other);
        });

        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');

        // set maxHeight ke scrollHeight agar animasi bekerja
        panel.style.maxHeight = panel.scrollHeight + 'px';

        // Setelah transisi selesai, maxHeight dibiarkan (bisa dihapus jika ingin)
        panel.addEventListener('transitionend', function handler(e){
          // pastikan event berasal dari max-height
          if (e.propertyName !== 'max-height') return;
          // jika masih terbuka, set maxHeight ke 'none' agar panel bisa tumbuh jika konten berubah
          if (item.classList.contains('is-open')) {
            panel.style.maxHeight = panel.scrollHeight + 'px';
          }
          panel.removeEventListener('transitionend', handler);
        });
      }

      triggers.forEach(btn => {
        btn.addEventListener('click', (ev) => {
          const item = btn.closest('.accordion-item');
          const expanded = btn.getAttribute('aria-expanded') === 'true';
          if (expanded) {
            closeItem(item);
          } else {
            openItem(item);
          }
        });

        // Keyboard interaction (Enter/Space sudah bekerja untuk button by default)
        // But keep space handling consistent across browsers:
        btn.addEventListener('keydown', (e) => {
          if (e.key === ' ' || e.key === 'Spacebar') {
            // prevent jump page
            e.preventDefault();
            btn.click();
          }
        });
      });

      // Update max-heights on resize for any open panels
      window.addEventListener('resize', () => {
        document.querySelectorAll('.accordion-item.is-open .accordion-panel').forEach(p => {
          p.style.maxHeight = p.scrollHeight + 'px';
        });
      });

      // OPTIONAL: buka langkah pertama secara default
      // const first = document.querySelector('.accordion-item');
      // if (first) openItem(first);

    })();
  </script>