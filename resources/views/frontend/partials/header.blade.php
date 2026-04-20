<header class="main-header">
                <!--  logo  -->
                <div class="logo-holder"><a href="{{ route('home') }}"><img src="{{ asset('frontend/images/logo.png') }}" alt=""></a></div>
                <!-- logo end  -->
                <!-- nav-button-wrap--> 
                <div class="nav-button-wrap color-bg nvminit">
                    <div class="nav-button">
                        <span></span><span></span><span></span>
                    </div>
                </div>
               
                <div class="add-list_wrap">
    @auth
        <a href="{{ url('backend/dashboard') }}" class="add-list color-bg" onmousedown="window.location.href='{{ url('backend/dashboard') }}';">
            <i class="fal fa-tachometer-alt"></i> <span>Dashboard Admin</span>
        </a>
    @else
        <a href="{{ route('login') }}" class="add-list color-bg" onmousedown="window.location.href='{{ route('login') }}';">
            <i class="fal fa-user"></i> <span>Sign in</span>
        </a>
    @endauth
</div>
              
                <div class="nav-holder main-menu">
                    <nav>
                        <ul class="no-list-style">
                            <li>
                                <a href="{{ route('home') }}" class="act-link">Home </a>
                               
                            </li>
                            <li>
                                <a href="{{ route('about') }}" >Profil </a>
                               
                            </li>
                            <li>
                                <a href="#">Visualisasi Peta<i class="fa fa-caret-down"></i></a>
                                <!--second level -->   
                                <ul>
                                    <li><a href="agent-list.html">Insight</a></li>
                                    <li><a href="agency-list.html">Tematik/Geostories/Kategori</a></li>
                                    <li><a href="agent-single.html">Geostatistik</a></li>
                                    <li><a href="agency-single.html">Infografis</a></li>
                                </ul>
                                <!--second level end-->
                            </li>
                            <li>
                                <a href="blog.html">Mapset</a>
                            </li>
                            <li>
                                <a href="#">Katalog <i class="fa fa-caret-down"></i></a>
                                <!--second level -->   
                                <ul>
                                    <li><a href="about.html">Katalog Map</a></li>
                                    <li><a href="contacts.html">Kataglog Metadata</a></li>
                                    <li><a href="help.html">Katalog Service</a></li>
                                </ul>
                                <!--second level end-->                                
                            </li>
							
							<li>
                                <a href="#">Layanan <i class="fa fa-caret-down"></i></a>
                                <!--second level -->   
                                <ul>
                                    <li><a href="{{ route('jdih.index') }}">JDIH</a></li>
                                    <li><a href="{{ route('berita.index') }}">Berita & Galeri Foto</a></li>                                    <li><a href="help.html">Permintaan Data</a></li>
                                    <li><a href="about.html">Pengaduan Error</a></li>
                                    <li><a href="contacts.html">Integrasi</a></li>
                                    <li><a href="help.html">Download Data</a></li>
                                    <li><a href="about.html">Cetak Data</a></li>
                                    <li><a href="contacts.html">Panduan Pengguna</a></li>
                                </ul>
                                <!--second level end-->                                
                            </li>
							 <li>
                                <a href="blog.html">Kontak</a>
                            </li>
                        </ul>
                    </nav>
                </div>
               
            </header>