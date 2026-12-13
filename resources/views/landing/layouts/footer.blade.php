            <div class="footer" id="footer">
                <div class="container">
                    <div class="footer-appointment-data zoom_in">
                        <div class="row align-items-center footer-top">
                            <div class="col-lg-6 col-md-12">
                                <div class="data-footer-left-appoint">
                                    <p class="left-apooitn">Pusat Bantuan Pemilihan</p>
                                    <h3 class="last-title"><span>Ada Pertanyaan Seputar</span> <span class="dotter">E-Voting?</span>
                                    </h3>
                                    <p class="last-desc">
                                        Hubungi panitia pengawas dan helpdesk KPUM jika Anda mengalami kendala teknis pada Room Key atau proses pemilihan.
                                    </p>
                                    <a href="tel:+622188997766" class="last-btn">
                                        <img src="{{ asset('landing/images/footer/call.png') }}" alt="call">
                                        <div class="tele-data">
                                            <span>Layanan Helpdesk Panitia</span>
                                            <p>+62 (21) 8899-7766</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="last-image-data">
                                    <img src="{{ asset('landing/images/evote/footer-banner.jpg') }}" alt="Suasana Mahasiswa di Kampus">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="footer-main justify-content-between align-items-start row">
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                            <div class="left-main-footer">
                                <a href="{{ route('home') }}" class="logo-data">
                                    <img src="{{ asset('landing/images/evote/logo.svg') }}" alt="E-Vote Logo">
                                </a>
                                <p class="main-footer-desc">Platform pemilihan digital terpercaya untuk pemilihan raya kampus yang berintegritas, langsung, umum, bebas, rahasia, jujur, dan adil.</p>
                                <p class="social-footer">Social Media</p>
                                <div class="footer-social">
                                    <a href="https://www.facebook.com/" class="social-data-footer">
                                        <i class="ri-facebook-fill"></i>
                                    </a>
                                    <a href="https://twitter.com/" class="social-data-footer">
                                        <i class="ri-twitter-x-fill"></i>
                                    </a>
                                    <a href="https://www.linkedin.com/" class="social-data-footer">
                                        <i class="ri-linkedin-fill"></i>
                                    </a>
                                    <a href="https://www.instagram.com/" class="social-data-footer">
                                        <i class="ri-instagram-line"></i>
                                    </a>
                                    <a href="https://www.youtube.com/" class="social-data-footer">
                                        <i class="ri-youtube-fill"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                            <div class="row data-center-footer">
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 data-sponch-footer">
                                    <div class="line-footer-center">
                                        <p class="center-footer-title">Navigasi</p>
                                        <ul class="footer-ul">
                                            <li class="footer-li">
                                                <a href="{{ route('home') }}">Beranda</a>
                                            </li>
                                            <li class="footer-li">
                                                <a href="{{ url('/#masuk-bilik') }}">Bilik Suara</a>
                                            </li>
                                            <li class="footer-li">
                                                <a href="{{ url('/#kandidat') }}">Daftar Paslon</a>
                                            </li>
                                            <li class="footer-li">
                                                <a href="{{ url('/#services') }}">Keunggulan</a>
                                            </li>
                                            <li class="footer-li">
                                                <a href="{{ url('/#faq') }}">Panduan FAQs</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 data-sponch-footer">
                                    <div class="line-footer-center">
                                        <p class="center-footer-title">Prinsip Pemilu</p>
                                        <ul class="footer-ul">
                                            <li class="footer-li">
                                                <a href="javascript:void(0)">Langsung & Umum</a>
                                            </li>
                                            <li class="footer-li">
                                                <a href="javascript:void(0)">Bebas & Rahasia</a>
                                            </li>
                                            <li class="footer-li">
                                                <a href="javascript:void(0)">Jujur & Adil</a>
                                            </li>
                                            <li class="footer-li">
                                                <a href="javascript:void(0)">1 Token = 1 Vote</a>
                                            </li>
                                            <li class="footer-li">
                                                <a href="javascript:void(0)">Audit Digital</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                            <div class="last-main-data">
                                <div class="last-data-footer">
                                    <p class="data-contact-footer">Kontak Panitia</p>
                                    <a href="tel:+622188997766" class="data-flex-footer pt-0">
                                        <img src="{{ asset('landing/images/footer/call-data.svg') }}" alt="call">
                                        <p>+62 (21) 8899-7766</p>
                                    </a>
                                    <a href="mailto:helpdesk@evoting-kpum.ac.id" class="data-flex-footer ">
                                        <img src="{{ asset('landing/images/footer/mail-data.svg') }}" alt="mail">
                                        <p>helpdesk@evoting-kpum.ac.id</p>
                                    </a>
                                    <a href="{{ url('/#faq') }}" class="data-flex-footer ">
                                        <img src="{{ asset('landing/images/footer/location-data.svg') }}" alt="location">
                                        <p>Gedung Rektorat Lt. 2, Kampus Pusat</p>
                                    </a>
                                </div>
                                <a href="{{ url('/#masuk-bilik') }}" class="data-appoint">
                                    <p>Masuk Bilik Suara</p>
                                    <img src="{{ asset('landing/images/footer/trac.png') }}" alt="image">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="copy-right">
                        <p class="dato-copy">© {{ date('Y') }} <strong>E-Voting KPUM</strong>. Hak Cipta Dilindungi.</p>
                        <div class="data-bottm-text">
                            <p>Privacy Policy</p>
                            <p>Terms & Conditions</p>
                        </div>
                    </div>
                </div>
            </div> 