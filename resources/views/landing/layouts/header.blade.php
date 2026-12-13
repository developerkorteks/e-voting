        <div class="header" id="header">
            <div class="design-data {{ Request::is('/') ? '' : 'data-all-page' }}" data-header>
                <div class="logo-nav">
                    <a href="{{ route('home') }}" class="logo-data">
                        <img src="{{ asset('landing/images/evote/logo.svg') }}" alt="E-Vote Logo">
                    </a>
                    <ul class="ul-nav">
                        <li class="li-nav">
                            <a href="{{ route('home') }}" class="nav-link-item {{ Request::is('/') ? 'active' : '' }}">Beranda</a>
                        </li>
                        <li class="li-nav">
                            <a href="{{ url('/#masuk-bilik') }}" class="nav-link-item">Bilik Suara</a>
                        </li>
                        <li class="li-nav">
                            <a href="{{ url('/#kandidat') }}" class="nav-link-item">Daftar Kandidat</a>
                        </li>
                        <li class="li-nav">
                            <a href="{{ url('/#services') }}" class="nav-link-item">Keunggulan</a>
                        </li>
                        <li class="li-nav">
                            <a href="{{ url('/#faq') }}" class="nav-link-item">Panduan & FAQs</a>
                        </li>
                        <li class="li-nav">
                            <a href="{{ route('order.create') }}" class="nav-link-item {{ Request::routeIs('order.create') ? 'active' : '' }}">Pesan Room</a>
                        </li>
                        <li class="li-nav">
                            <a href="{{ route('order.tracking') }}" class="nav-link-item {{ Request::routeIs('order.tracking') ? 'active' : '' }}">Tracking</a>
                        </li>
                    </ul>
                </div>
                <div class="contact-data">
                    <a href="{{ url('/#masuk-bilik') }}" class="button-design">
                        <span class="btn-text">Input Token</span>
                        <img src="{{ asset('landing/images/hero/btn-image-two.svg') }}" alt="img">
                    </a>
                    <a href="javascript:void(0)" class="menu-design">
                        <img src="{{ asset('landing/images/hero/menu.svg') }}" alt="menu">
                    </a>
                </div>
            </div>
        </div>
        <!-- ================== menubar Responsive Start ================== -->
        <div class="menu" id="menu">
            <div class="left-design">
                <div class="d-flex align-items-center justify-content-between">
                    <a href="{{ route('home') }}" class="logo-data">
                        <img src="{{ asset('landing/images/evote/logo.svg') }}" alt="E-Vote Logo">
                    </a>
                    <div class="data-close docts-responsive">
                        <button class="close-btn ">
                            <span class="data-closed data-btn">close</span>
                            <img src="{{ asset('landing/images/header/close-white.svg') }}" alt="close">
                        </button>
                    </div>
                </div>
                <div class="data-page">
                    <ul class="menu-ul">
                        <li class="menu-li">
                            <a href="{{ url('/') }}" class="menu-anhor">
                                <p class="text-menu">Beranda</p>
                            </a>
                        </li>
                        <li class="menu-li">
                            <a href="{{ url('/#masuk-bilik') }}" class="menu-anhor">
                                <p class="text-menu">Bilik Suara (Token)</p>
                            </a>
                        </li>
                        <li class="menu-li">
                            <a href="{{ url('/#kandidat') }}" class="menu-anhor">
                                <p class="text-menu">Daftar Kandidat</p>
                            </a>
                        </li>
                        <li class="menu-li">
                            <a href="{{ url('/#services') }}" class="menu-anhor">
                                <p class="text-menu">Keunggulan</p>
                            </a>
                        </li>
                        <li class="menu-li">
                            <a href="{{ url('/#faq') }}" class="menu-anhor">
                                <p class="text-menu">Panduan & FAQs</p>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="data-main-contact">
                    <p class="mex-tilte">Get In Touch</p>
                    <div class="design-call-left">
                        <p>Phone</p>
                        <a href="tel:+911234567890" class="call-data-left">+1 (234) 567 8899</a>
                    </div>
                    <div class="design-call-left">
                        <p>Email</p>
                        <a href="mailto:example@gmail.com" class="call-data-left">hello@sunstar.com</a>
                    </div>
                    <div class="design-call-left">
                        <p>Address</p>
                        <a href="https://www.google.com/maps/search/121+Parkview+Square+St,+NY+10012/@40.807134,-74.5522902,107839m/data=!3m2!1e3!5s0x89c2f60ced07bf3f:0xe8e0c9ebf4c283b4?authuser=0&entry=ttu&g_ep=EgoyMDI1MDkwMy4wIKXMDSoASAFQAw%3D%3D"
                            target="_blank" class="call-data-left">121 Parkview Square St, NY 10012</a>
                    </div>
                </div>
            </div>
            <div class="right-design">
                <div class="data-close">
                    <button class="close-btn">
                        <span class="data-closed">close</span>
                        <img src="{{ asset('landing/images/header/close.svg') }}" alt="close">
                    </button>
                </div>
                <div class="data-contact">
                    <p class="title-get-data">Get In Touch</p>
                    <div class="design-call">
                        <p>Phone</p>
                        <a href="tel:+911234567890" class="call-data">+1 (234) 567 8899</a>
                    </div>
                    <div class="design-call">
                        <p>Email</p>
                        <a href="mailto:example@gmail.com" class="call-data">hello@sunstar.com</a>
                    </div>
                    <div class="design-call">
                        <p>Address</p>
                        <a href="https://www.google.com/maps/search/121+Parkview+Square+St,+NY+10012/@40.807134,-74.5522902,107839m/data=!3m2!1e3!5s0x89c2f60ced07bf3f:0xe8e0c9ebf4c283b4?authuser=0&entry=ttu&g_ep=EgoyMDI1MDkwMy4wIKXMDSoASAFQAw%3D%3D"
                            target="_blank" class="call-data">121 Parkview Square St, NY 10012</a>
                    </div>
                    <div class="design-call">
                        <p>Follow us</p>
                        <div class="social-data-design">
                            <a href="http://dribbble.com/" target="_blank" class="social-design">
                                <i class="ri-dribbble-line"></i>
                            </a>
                            <a href="https://www.instagram.com/" target="_blank" class="social-design">
                                <i class="ri-instagram-line"></i>
                            </a>
                            <a href="https://www.youtube.com/" target="_blank" class="social-design">
                                <i class="ri-youtube-line"></i>
                            </a>
                            <a href="https://web.whatsapp.com/" target="_blank" class="social-design">
                                <i class="ri-whatsapp-line"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>