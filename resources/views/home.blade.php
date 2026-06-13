<x-app-layout>
    @section('guest')
        <link rel="stylesheet" href="{{ asset('css/main.css') }}">
        <header id="header" class="header fixed-top shadow-lg">
            <div class="branding d-flex align-items-cente">

                <div class="container position-relative d-flex align-items-center justify-content-between">
                    <a href="index.html" class="logo d-flex align-items-center">
                        <!-- Uncomment the line below if you also wish to use an image logo -->
                        <!-- <img src="assets/img/logo.png" alt=""> -->
                        <img src="{{ asset('images/bahana-logo.png') }}" width="150" height="50"
                            class="d-inline-block align-top" alt="Logo">
                        <span>.</span>
                    </a>

                    <nav id="navmenu" class="navmenu">
                        <ul>
                            <li><a href="#hero" class="active">Home<br></a></li>
                            <li><a href="{{ route('login.index') }}">Admin<br></a></li>
                        </ul>
                        {{-- <i class="mobile-nav-toggle d-xl-none fa-solid fa-list"></i> --}}
                    </nav>

                </div>

            </div>

        </header>

        <main class="main">

            <!-- element atas gambar kantor cabang Section -->
            <section id="hero"
                class="hero section vh-100"style="background-image: url({{ asset('images/asset/background.jpg') }});background-position: center;background-size: cover;background-repeat: no-repeat;width: 100%;height: 500px; ">

                <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
                    <div class="row gy-5 justify-content-between">
                        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
                            <h2><span>PT BAHANA MEGA PRESTASI CABANG BLITAR</span></h2>
                        </div>
                        <div class="col-lg-5 order-1 order-lg-2">

                        </div>
                    </div>
                </div>

            </section><!-- /Hero Section -->

            <!-- element tentang perusahaan Section -->
          
            <!-- About Section -->
            <section id="about" class="about section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Tentang Kami<br></h2>
                    <p>PT BAHANA MEGA PRESTASI</p>
                </div><!-- End Section Title -->

                <div class="container">

                    <div class="row gy-4">
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="content ps-0 ps-lg-5">
                                <p>PT BAHANA MEGA PRESTASI, perusahaan penempatan pekerja migran Indonesia (P3MI) yang
                                    didirikan
                                    pada tahun 2007, telah berhasil menyediakan layanan penempatan di Taiwan dan menambahkan
                                    Dominika sebagai negara penempatan baru. Fokus penempatan di Taiwan mencakup
                                    sektor-sektor
                                    seperti pabrik, industri, perawatan lansia, pembantu rumah tangga, dan peternakan ayam.
                                    Sementara itu, Dominika menjadi tujuan baru dengan sektor pekerjaan melibatkan tenaga
                                    konstruksi, tenaga ahli, dan operator alat berat. Kesuksesan PT BAHANA MEGA PRESTASI
                                    diakui
                                    oleh lembaga-lembaga lokal, nasional, dan internasional melalui studi perbandingan,
                                    menegaskan reputasinya sebagai perusahaan yang terpercaya dan inovatif di bidangnya.
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="content ps-0 ps-lg-5">
                                <p>Untuk memastikan perekrutan pekerja migran yang berkualitas, PT BAHANA MEGA PRESTASI
                                    telah
                                    mendirikan 7 cabang, 3 pusat pelatihan kerja (BLK – LN), dan beberapa lembaga pendidikan
                                    kejuruan (LPK) di berbagai wilayah. Kerjasama dengan pusat pelatihan kerja pemerintah
                                    juga
                                    terjalin untuk beberapa profesi tertentu. Cabang-cabang, pusat pelatihan, dan lembaga
                                    kejuruan berperan dalam perekrutan, seleksi, dan pelatihan pekerja dari berbagai daerah.
                                    Semua kegiatan ini dilakukan dengan manajemen yang kuat, memastikan proses yang tepat
                                    waktu,
                                    pengendalian terhadap pekerja dalam pembelajaran di daerah, dan menghasilkan pekerja
                                    terampil, profesional, serta disiplin yang bertanggung jawab atas pekerjaan mereka di
                                    negara
                                    penempatan.
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
                            <div class="content ps-0 ps-lg-5">
                                <img src="{{ asset('images/asset/visi.jpg') }}" class="img-fluid rounded-4 mb-4"
                                    alt="">
                                <h3>Visi</h3>
                                <p>Mengantarkan PT Bahana Mega Prestasi menjadi salah satu perusahaan penempatan terdepan di
                                    Indonesia dan perusahaan yang dapat diandalkan baik secara Nasional maupun
                                    Internasional.
                                </p>

                                <h3>Misi</h3>
                                <ul>
                                    <li><i class="fa-solid fa-check"></i> <span>Pekerja migran yang terampil, profesional,
                                            disiplin, dan bertanggung jawab.</span></li>
                                    <li><i class="fa-solid fa-check"></i> <span>Proses yang cepat dan Terjangkau.</span>
                                    </li>
                                    <li><i class="fa-solid fa-check"></i> <span>Penempatan pekerjaan yang luas.
                                        </span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="350">
                            <div class="content ps-0 ps-lg-5">
                                <img src="{{ asset('images/asset/tujuan.jpg') }}" class="img-fluid rounded-4 mb-4"
                                    alt="">
                                <h3>Tujuan</h3>
                                <ul>
                                    <li><i class="fa-solid fa-check"></i> <span>Melaksanakan penempatan pekerja migran
                                            Indonesia sesuai dengan hukum Indonesia dan peraturan yang berlaku di negara
                                            penempatan.</span></li>
                                    <li><i class="fa-solid fa-check"></i> <span>Mendapatkan keuntungan dari operasional
                                            tersebut.</span></li>
                                    <li><i class="fa-solid fa-check"></i> <span>Mendukung kebijakan dan program pemerintah
                                            di bidang ekspansi lapangan kerja, peningkatan standar hidup, pembangunan
                                            daerah, dan kesejahteraan warga negara Indonesia secara umum.</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>

            </section><!-- /About Section -->
         

            <!-- element Team Section -->
            <section id="team" class="team section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">

                    <h2>Bahana Tim</h2>
                </div><!-- End Section Title -->

                <div class="container">

                    <div class="row gy-4">
{{-- edit foto team --}}
                        <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                            <div class="member">
                                <img src="{{ asset('images/team/teambahana.png') }}" class="img-fluid" alt="">
                                <h4>Arief Suryopranoto</h4>
                                <span>Direktur Utama</span>
                                <div class="social">
                                    <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                                    {{-- <a href=""><i class="fa-brands fa-facebook"></i></a> iki panggo icon e --}}
                                    <a href=""><i class="fa-brands fa-instagram"></i></a>
                                    <a href=""><i class="fa-brands fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div><!-- End Team Member -->

                        <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
                            <div class="member">
                                <img src="{{ asset('images/team/teambahana.png') }}" class="img-fluid" alt="">
                                <h4>Majid</h4>
                                <span>Kepala Cabang</span>
                                <div class="social">
                                    <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                                    {{-- <a href=""><i class="fa-brands fa-facebook"></i></a> --}}
                                    <a href=""><i class="fa-brands fa-instagram"></i></a>
                                    <a href=""><i class="fa-brands fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div><!-- End Team Member -->

                        <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
                            <div class="member">
                                <img src="{{ asset('images/team/teambahana.png') }}" class="img-fluid" alt="">
                                <h4>Binti Hidayati</h4>
                                <span>Kepala BLKLN</span>
                                <div class="social">
                                    <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                                    {{-- <a href=""><i class="fa-brands fa-facebook"></i></a> --}}
                                    <a href=""><i class="fa-brands fa-instagram"></i></a>
                                    <a href=""><i class="fa-brands fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div><!-- End Team Member -->

                        <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                            <div class="member">
                                <img src="{{ asset('images/team/teambahana.png') }}" class="img-fluid" alt="">
                                <h4>Elsa Nanda Sari</h4>
                                <span>Staff Dokumen</span>
                                <div class="social">
                                    <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                                    {{-- <a href=""><i class="fa-brands fa-facebook"></i></a> --}}
                                    <a href=""><i class="fa-brands fa-instagram"></i></a>
                                    <a href=""><i class="fa-brands fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div><!-- End Team Member -->

                        <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                            <div class="member">
                                <img src="{{ asset('images/team/teambahana.png') }}" class="img-fluid" alt="">
                                <h4>Tri Wahono</h4>
                                <span>Staff Lapangan</span>
                                <div class="social">
                                    <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                                    <a href=""><i class="fa-brands fa-facebook"></i></a>
                                    <a href=""><i class="fa-brands fa-instagram"></i></a>
                                    <a href=""><i class="fa-brands fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div><!-- End Team Member -->

                        <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                            <div class="member">
                                <img src="{{ asset('images/team/teambahana.png') }}" class="img-fluid" alt="">
                                <h4>Astutik</h4>
                                <span>Guru Bahasa Mandarin</span>
                                <div class="social">
                                    <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                                    <a href=""><i class="fa-brands fa-facebook"></i></a>
                                    <a href=""><i class="fa-brands fa-instagram"></i></a>
                                    <a href=""><i class="fa-brands fa-linkedin"></i></a>
                                </div>
                            </div>
                        </div><!-- End Team Member -->

                    </div>

                </div>

            </section><!-- /Team Section -->

            <!-- element tujuan negara -->
            <section id="services" class="services section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Tujuan Negara</h2>
                    <p></p>
                </div><!-- End Section Title -->

                <div class="container">

                    <div class="row d-flex justify-content-center align-items-center">

                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="service-item  position-relative">

                                <i class="fa-solid fa-flag"></i>
                                <h3>Taiwan</h3>
                                <a href="service-details.html" class="readmore stretched-link"><i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div><!-- End Service Item -->

                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="service-item position-relative">

                                <i class="fa-solid fa-flag"></i>
                                <h3>Dominika</h3>
                                <a href="service-details.html" class="readmore stretched-link"><i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div><!-- End Service Item -->

                    </div>

                </div>            
            </section><!-- element logo dan alamat cabang --> 
            <div class="container section-title" data-aos="fade-up">
                <img src="{{ asset('images/bahana-logo.png') }}" class="d-inline-block align-top" alt="Logo">
                <h3 class="mt-5">Jl. Cut Nyak Din No.5 RT.003/009 Ds. Sentul, Kec.Kepanjen Kidul, Blitar Jawa Timur.</h3>
            </div><!-- End Section Title -->


              
              <!-- Portfolio Section -->
                <section id="portfolio" class="portfolio section">
    
                    <!-- Section Title -->
                    <div class="container section-title" data-aos="fade-up">
                        <h2>Bahana Cabang Blitar</h2>
                        {{-- <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p> --}}
                    </div><!-- End Section Title -->
    
                    <div class="container">
    
                        <div class="isotope-layout" data-default-filter="*" data-layout="masonry"
                            data-sort="original-order">
    
                            <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
    
                                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                                    <div class="portfolio-content h-100">
                                        <a href="{{ asset('images/new/p1.jpg') }}" data-gallery="portfolio-gallery-app"
                                            class="glightbox"><img src="{{ asset('images/new/p1.jpg') }}" class="img-fluid"
                                                alt=""></a>
                                    </div>
                                </div><!-- End Portfolio Item -->
                                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                                    <div class="portfolio-content h-100">
                                        <a href="{{ asset('images/new/p2.jpg') }}" data-gallery="portfolio-gallery-app"
                                            class="glightbox"><img src="{{ asset('images/new/p2.jpg') }}" class="img-fluid"
                                                alt=""></a>
                                    </div>
                                </div><!-- End Portfolio Item -->
                                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                                    <div class="portfolio-content h-100">
                                        <a href="{{ asset('images/new/p3.jpg') }}" data-gallery="portfolio-gallery-app"
                                            class="glightbox"><img src="{{ asset('images/new/p3.jpg') }}" class="img-fluid"
                                                alt=""></a>
                                    </div>
                                </div><!-- End Portfolio Item -->
                                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                                    <div class="portfolio-content h-100">
                                        <a href="{{ asset('images/new/p4.jpg') }}" data-gallery="portfolio-gallery-app"
                                            class="glightbox"><img src="{{ asset('images/new/p4.jpg') }}" class="img-fluid"
                                                alt=""></a>
                                    </div>
                                </div><!-- End Portfolio Item -->
                                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                                    <div class="portfolio-content h-100">
                                        <a href="{{ asset('images/new/p5.jpg') }}" data-gallery="portfolio-gallery-app"
                                            class="glightbox"><img src="{{ asset('images/new/p5.jpg') }}" class="img-fluid"
                                                alt=""></a>
                                    </div>
                                </div><!-- End Portfolio Item -->
                                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                                    <div class="portfolio-content h-100">
                                        <a href="{{ asset('images/new/p6.jpg') }}" data-gallery="portfolio-gallery-app"
                                            class="glightbox"><img src="{{ asset('images/new/p6.jpg') }}" class="img-fluid"
                                                alt=""></a>
                                    </div>
                                </div><!-- End Portfolio Item -->
    
    
                            </div><!-- End Portfolio Container -->
    
                        </div>
    
                    </div>
    
                </section><!-- /Portfolio Section -->
  


            <!-- Contact Section -->
            <section id="contact" class="contact section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Contact</h2> {{--halaman kirim pesan email dll--}}
                </div><!-- End Section Title -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row gx-lg-0 gy-4">

                        <div class="col-lg-4">
                            <div class="info-container d-flex flex-column align-items-center justify-content-center">
                                <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                                    <i class="fa-solid fa-map-location-dot flex-shrink-0"></i>
                                    <div>
                                        <h3>Alamat</h3>
                                        <p>Jl. Cut Nyak Din No.5 RT.003/009 Ds. Sentul, Kec.Kepanjen Kidul, Blitar Jawa
                                            Timur.</p>
                                    </div>
                                </div><!-- End Info Item -->

                                <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                                    <i class="fa-solid fa-phone flex-shrink-0"></i>
                                    <div>
                                        <h3>Telepon</h3>
                                        <p>0813-3390-6717</p>
                                    </div>
                                </div><!-- End Info Item -->

                                {{-- <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                                <i class="bi bi-envelope flex-shrink-0"></i>
                                <div>
                                    <h3>Email Us</h3>
                                    <p>info@example.com</p>
                                </div>
                            </div><!-- End Info Item -->

                            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
                                <i class="bi bi-clock flex-shrink-0"></i>
                                <div>
                                    <h3>Open Hours:</h3>
                                    <p>Mon-Sat: 11AM - 23PM</p>
                                </div>
                            </div><!-- End Info Item --> --}}

                            </div>

                        </div>

                        <div class="col-lg-8">
                            <form action="{{ route('send.email') }}" method="POST" class="php-email-form" data-aos="fade" data-aos-delay="100" enctype="multipart/form-data">
                                @csrf
                                <div class="row gy-4">
                                    <div class="col-md-6">
                                        <input type="text" name="nama" class="form-control" placeholder="Nama"
                                            required="">
                                    </div>
                                    <div class="col-md-6 ">
                                        <input type="email" class="form-control" name="email" placeholder="Email"
                                            required="">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="subjek" placeholder="Subjek"
                                            required="">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="file" class="form-control" name="lampiran"
                                            placeholder="Lampiran" required="">
                                    </div>
                                    <div class="col-md-12">
                                        <textarea class="form-control" name="pesan" rows="8" placeholder="Pesan" required=""></textarea>
                                    </div>
                                    <div class="col-md-12 text-center">
                                        <button type="submit">Kirim Pesan</button>
                                    </div>
                                </div>
                            </form>
                        </div><!-- End Contact Form -->

                    </div>

                </div>

            </section><!-- /Contact Section -->

        </main>

        <footer id="footer" class="footer accent-background">
            <div class="container copyright text-center mt-4">
                <p>© <span>PT. BAHANA MEGA PRESTASI</span>
                </p>
                <div class="credits">
                    <!-- All the links in the footer should remain intact. -->
                    <!-- You can delete the links only if you've purchased the pro version. -->
                </div>
            </div>

        </footer>

        <!-- Scroll Top -->
        <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
                class="fa-solid fa-arrow-up"></i></a>

        <!-- Preloader -->
        <div id="preloader"></div>
        <script src="{{ asset('js/main.js') }}"></script>
    @endsection
</x-app-layout>
