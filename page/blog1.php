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
                    <a href="?h=blog" class="nav-item nav-link active">Artikel</a>
                    <a href="?h=berita" class="nav-item nav-link">Berita</a>
                    <a href="https://csirtklungkung.klungkungkab.go.id/Dokumen_RFC2350.pdf" target='_blank' class="nav-item nav-link">RFC 2350</a>
                    <a href="https://csirtklungkung.klungkungkab.go.id/0x66635FFA4F0F7851.asc" target='_blank' class="nav-item nav-link">PGP Public Key</a>
                    <a href="https://aduancsirtklk.klungkungkab.go.id/" class="nav-item nav-link">Pengaduan</a>
                    <a href="?h=corpu" class="nav-item nav-link">CORPU</a>
                    <a href="?h=kontak" class="nav-item nav-link">Kontak</a>
                </div>
            </div>
        </nav>

        <div class="container-fluid bg-primary py-5 bg-header">
           
        </div>
    </div>
    <!-- Navbar & Carousel End -->

    <!-- Blog Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-12">
                    <!-- Blog Detail Start -->
                    <div class="mb-5">
                        <img class="img-fluid w-100 rounded mb-5" src="img/blog-1.jpg" alt="">
                        <h1 class="mb-4">Imbauan Keamanan Kerentanan Pada Apache HTTP Server (CVE 2019-17567)</h1>

                        <p><b>Ringkasan Eksekutif</b></p>
                        <ol type=1>
                            <li>Pada 06 Oktober 2021, Apache Software Foundation merilis himbauan keamanan di httpd.apache.org. untuk kerentanan mod_proxy_wstunnel pada URL yang belum tentu ditingkatkan oleh server asal. Kerentanan tersebut diidentifikasi sejak 14 Oktober 2019 dan kemudian dilacak sebagai CVE 2019-17567</li>
                            <li>Penyebab utama kerentanan ini berkaitan dengan mod_proxy_wstunnel yang dikonfigurasikan pada URL belum tentu ditingkatkan oleh server asal, sehingga memungkinkan request berikutnya pada koneksi yang sama untuk lewat tanpa validasi HTTP, autentikasi atau otorisasi.</li>
                            <li>Kerentanan ini dideskripsikan pada CVE 2019-17567 sebagai kerentanan yang memiliki dampak Medium dengan nilai 5,3.</li>
                            <li>Mengingat dampak yang mungkin muncul dari eksploitasi kerentanan ini, diharapkan pengguna dari produk terdampak ataupun pengguna pemerintah dan publik lainnya untuk segera melakukan tindakan-tindakan mitigasi yang dijelaskan pada imbauan keamanan ini.</li>
                        </ol>

                        <p><b>Pendahuluan</b></p>
                        <p>Apache HTTP Server atau Server Web/WWW Apache adalah server web yang dapat dijalankan di banyak sistem operasi yang berguna untuk melayani dan memfungsikan situs web. Protokol yang digunakan untuk melayani fasilitas web/www ini menggunakan HTTP. Apache memiliki fitur-fitur seperti pesan kesalahan yang dapat dikonfigur, autentikasi berbasis basis data, dan lain-lain. Apache juga didukung oleh sejumlah user interface berbasis grafik (GUI) yang memungkinkan penanganan server menjadi mudah. Apache merupakan perangkat lunak sumber terbuka dikembangkan oleh komunitas terbuka yang terdiri dari pengembang-pengembang di bawah naungan Apache Software Foundation.</p>

                        <p><b>Nilai Kerentanan</b></p>
                        <p>Berdasarkan CVSS 3.1, kerentanan ini memiliki nilai 5.3 yang dideskripsikan dalam CVE 2019-17567 dan dikategorikan sebagai severity Medium.</p>
                        <p align="center"><img class="img-fluid w-100 rounded mb-5" src="img/blog1-1.png" alt=""></p>
                        

                        <p><b>Produk Terdampak</b></p>
                        <p>Produk yang terdampak oleh CVE 2019-17567 adalah Apache HTTP Server versi 2.4.46 hingga 2.4.6.</p>
                        
                        <p><b>Detail dan Dampak Kerentanan</b></p>
                        <p>Pada tanggal 6 Oktober 2021, Apache Software Foundation merilis himbauan keamanan di httpd.apache.org. untuk kerentanan mod_proxy_wstunnel pada URL yang belum tentu ditingkatkan oleh server asal. Kerentanan tersebut diidentifikasi sejak 14 Oktober 2019 dan kemudian dilacak sebagai CVE 2019-17567. CVE 2019-17567 merupakan serangan mempengaruhi fungsionalitas yang tidak diketahui dari komponen mod_proxy_wstunnel. Penyebab utama kerentanan ini berkaitan dengan mod_proxy_wstunnel yang dikonfigurasikan pada URL belum tentu ditingkatkan oleh server asal, sehingga memungkinkan request berikutnya pada koneksi yang sama untuk lewat tanpa validasi HTTP, autentikasi atau otorisasi. Pada kerentanan ini, Penyerang dapat memulai serangan dari jarak jauh tanpa dibutuhkan autentikasi untuk melakukan eksploitasi. Manipulasi dengan input yang tidak diketahui dapat menyebabkan kerentanan autentikasi yang lemah.</p>

                        <p>Berdasarkan perhitungan yang dilakukan, diperoleh informasi bahwa jaringan sebagai Attack Vector (AV), memiliki Attack Complexity (AC) yang rendah, tidak memerlukan privilege maupun user interaction. Hal ini semakin memperbesar nilai dampak karena memiliki pengertian bahwa penyerang dapat menyerang sistem tanpa membutuhkan persetujuan/interaksi dari pengguna. Selain itu, jika kerentanan ini berhasil dieksploitasi, maka akan memiliki nilai resiko yang rendah terhadap aspek integritas tanpa mempengaruhi aspek kerahasiaan dan ketersediaan. Dampak dari kerentanan ini adalah adanya request selanjutnya pada koneksi yang sama dapat melewati tanpa adanya validasi HTTP, autentikasi, dan otorisasi. Hal tersebut berdampak pada kerahasiaan, integritas, dan ketersediaan. Serangan dapat dilakukan dari jarak jauh. Tidak ada bentuk autentikasi yang diperlukan untuk eksploitasi yang berhasil.</p>

                        <p><b>Panduan Mitigasi</b></p>
                        <p>Deputi Bidang Operasi Keamanan Siber dan Sandi mengimbau agar segera melakukan langkah mitigasi lebih lanjut yang direkomendasikan untuk pihak pengelola sistem informasi. Untuk melakukan pencegahan terhadap kerentanan CVE 2019-17567, terdapat beberapa rekomendasi perbaikan yang dapat dilakukan, yaitu:</p>

                        <ol type=1>
                            <li>Melakukan pembaruan Apache HTTP Server ke versi terbaru;</li>
                            <li>Melakukan konfigurasi mod_proxy_wstunnel pada URL yang selalu di-upgrade oleh server asal;</li>
                            <li>Hanya konfigurasi yang menggunakan mod_proxy_wstunnel yang terpengaruh oleh kerentanan ini. Untuk meningkatkan keamanan dapat ditambahkan komentar baris “LoadModule proxy_wstunnel_module …” di /etc/httpd/conf.modules.d/00-proxy.conf untuk konfigurasi yang tidak bergantung pada websockets reverse proxy</li>
                        </ol>
                    </div>
                    <!-- Blog Detail End -->
    
                    <!-- Comment Form Start -->
                    <div class="bg-light rounded p-5">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Leave A Comment</h3>
                        </div>
                        <form>
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <input type="text" class="form-control bg-white border-0" placeholder="Your Name" style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="email" class="form-control bg-white border-0" placeholder="Your Email" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <input type="text" class="form-control bg-white border-0" placeholder="Website" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control bg-white border-0" rows="5" placeholder="Comment"></textarea>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Leave Your Comment</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- Comment Form End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Blog End -->


   