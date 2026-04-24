<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header justify-content-center">
            <a href="/dashboard-superadmin" class="b-brand text-primary">
                <img src="{{ asset('gambar/logobaru.png') }}" alt="Logo" style="height: 60px;">
            </a>
        </div>
        @if (Auth::user()->role == 'superadmin')
            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item">
                        <a href="/dashboard-superadmin" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                            <span class="pc-mtext">Dashboard</span>
                        </a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label>Data Pengguna</label>
                        <i class="ti ti-dashboard"></i>
                    </li>


                    <li class="pc-item">
                        <a href="{{ route('data-uc.index') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-device-mobile"></i></span>
                            <span class="pc-mtext">Data Akun UC</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif
    </div>
</nav>
