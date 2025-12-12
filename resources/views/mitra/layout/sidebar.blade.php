 <aside class="left-sidebar">
     <!-- Sidebar scroll-->
     <div>
         <div class="brand-logo d-flex flex-column align-items-center justify-content-center mt-4">

             {{-- LOGO --}}
             <a href="#" class="text-nowrap logo-img mb-2">

                 @php
                     $user = Auth::user();
                 @endphp

                 <img src="{{ $user->photos ? asset('storage/' . $user->photos) : asset('assets/images/logos/lgo.png') }}"
                  width="100" height="100" class="rounded-circle shadow" alt="Logo Usaha" />


             </a>

             {{-- NAMA USAHA --}}
             <div class="text-center mt-0">
                 <h4 class="business-name">{{ $user->business_name ?? 'Nama Usaha' }}</h4>
             </div>

             {{-- CLOSE BTN --}}
             <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer mt-2" id="sidebarCollapse">
                 <i class="ti ti-x fs-8"></i>
             </div>

         </div>

         <!-- Sidebar navigation-->
         <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
             <ul id="sidebarnav">
                 <li class="nav-small-cap">
                     <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                     <span class="hide-menu">Home</span>
                 </li>
                 <li class="sidebar-item">
                     <a class="sidebar-link" href="{{ route('mitra.dashboard') }}" aria-expanded="false">
                         <span>
                             <i class="ti ti-layout-dashboard"></i>
                         </span>
                         <span class="hide-menu">Dashboard</span>
                     </a>
                 </li>

                 <li class="nav-small-cap">
                     <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                     <span class="hide-menu">MANAJEMEN PESANAN</span>
                 </li>
                 <li class="sidebar-item">
                     <a class="sidebar-link" href="{{ route('mitra.pesananMasuk') }}" aria-expanded="false">
                         <span>
                             <i class="ti ti-sort-descending-2"></i>
                         </span>
                         <span class="hide-menu">Pesanan Masuk</span>
                     </a>
                 </li>
                 <li class="sidebar-item">
                     <a class="sidebar-link" href="{{ route('mitra.dataPesanan') }}" aria-expanded="false">
                         <span>
                             <i class="ti ti-list"></i>
                         </span>
                         <span class="hide-menu">Data Pesanan</span>
                     </a>
                 </li>

                 <li class="nav-small-cap">
                     <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                     <span class="hide-menu">MANAJEMEN LAYANAN</span>
                 </li>
                 <li class="sidebar-item">
                     <a class="sidebar-link" href="{{ route('mitra.layananLaundry') }}" aria-expanded="false">
                         <span>
                             <i class="ti ti-home-cog"></i>
                         </span>
                         <span class="hide-menu">Layanan Laundry</span>
                     </a>
                 </li>
                 <li class="sidebar-item">
                     <a class="sidebar-link" href="{{ route('mitra.ulasan') }}" aria-expanded="false">
                         <span>
                             <i class="ti ti-stars"></i>
                         </span>
                         <span class="hide-menu">Ulasan Pelanggan</span>
                     </a>
                 </li>

                 <li class="nav-small-cap">
                     <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                     <span class="hide-menu">MANAJEMEN USER</span>
                 </li>
                 <li class="sidebar-item">
                     <a class="sidebar-link" href="{{ route('mitra.dataPelanggan') }}" aria-expanded="false">
                         <span>
                             <i class="ti ti-user"></i>
                         </span>
                         <span class="hide-menu">Data Pelanggan</span>
                     </a>
                 </li>

                 <li class="nav-small-cap">
                     <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                     <span class="hide-menu">MANAJEMEN KEUANGAN</span>
                 </li>
                 <li class="sidebar-item">
                     <a class="sidebar-link" href="{{ route('mitra.dataTransaksi') }}" aria-expanded="false">
                         <span>
                             <i class="ti ti-cash-banknote"></i>
                         </span>
                         <span class="hide-menu">Data Transaksi</span>
                     </a>
                 </li>

                 <li class="nav-small-cap">
                     <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                     <span class="hide-menu">LAPORAN</span>
                 </li>
                 <li class="sidebar-item">
                     <a class="sidebar-link" href="{{ route('mitra.laporanPendapatan') }}" aria-expanded="false">
                         <span>
                             <i class="ti ti-file-description"></i>
                         </span>
                         <span class="hide-menu">Laporan Pendapatan</span>
                     </a>
                 </li>

                 <li class="nav-small-cap">
                     <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                     <span class="hide-menu">PENGATURAN SISTEM</span>
                 </li>
                 <li class="sidebar-item">
                     <a class="sidebar-link" href="{{ route('mitra.kelolaCRM') }}" aria-expanded="false">
                         <span>
                             <i class="ti ti-assembly"></i>
                         </span>
                         <span class="hide-menu">Kelola CRM & Promo</span>
                     </a>
                 </li>


                 <li class="nav-small-cap">
                     <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                     <span class="hide-menu">AUTH</span>
                 </li>
                 <li class="sidebar-item">
                     <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                         @csrf
                         <button type="submit"
                             class="sidebar-link bg-transparent border-0 text-danger d-flex align-items-center w-100">
                             <span class="me-2">
                                 <i class="ti ti-login"></i>
                             </span>
                             <span class="hide-menu">Logout</span>
                         </button>
                     </form>
                 </li>

             </ul>
         </nav>
         <!-- End Sidebar navigation -->
     </div>
     <!-- End Sidebar scroll-->
 </aside>
