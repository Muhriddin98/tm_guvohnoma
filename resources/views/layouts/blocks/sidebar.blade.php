<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
                aria-controls="sidebar-menu" aria-expanded="false" aria-label="Menyuni ochish">
            <span class="navbar-toggler-icon"></span>
        </button>

        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="{{ route('dashboard') }}" class="fs-6 fw-bold" style="white-space: normal; line-height: 1.2;">
                &ldquo;TRAKTORCHI-MASHINIST TALABI&rdquo; MChJ
            </a>
        </h1>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-home"></i>
                        </span>
                        <span class="nav-link-title">Bosh sahifa</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('certificates.index') || request()->routeIs('certificates.show') || request()->routeIs('certificates.edit') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('certificates.index') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-certificate"></i>
                        </span>
                        <span class="nav-link-title">Guvohnomalar</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('certificates.create') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('certificates.create') }}">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-file-plus"></i>
                        </span>
                        <span class="nav-link-title">Yangi guvohnoma</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</aside>
