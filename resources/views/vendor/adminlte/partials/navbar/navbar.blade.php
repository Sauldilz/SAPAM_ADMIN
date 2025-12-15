@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@auth
    @php
        $user = auth()->user();

        // 1. ✅ Detectar admin con Spatie
        $esAdmin = method_exists($user, 'hasRole') && $user->hasRole('ADMINISTRADOR'); 
        
        // 2. 🌟 NUEVO: Obtener el primer rol del usuario 🌟
        $roleName = null;
        if (method_exists($user, 'getRoleNames')) {
            $roles = $user->getRoleNames();
            if ($roles->isNotEmpty()) {
                // Obtenemos el primer rol. Si necesitas el principal, ajusta la lógica.
                $roleName = $roles->first(); 
            }
        }

        // 3. ✅ Revisar si corte está abierto (solo no-admin)
        $corteAbierto = true;
        if (!$esAdmin && $user->id_caja) {
            $corteAbierto = \App\Models\CorteCaja::where('id_caja', $user->id_caja)
                ->where('user_id', $user->id)
                ->whereNull('fecha_cierre')
                ->exists();
        }
    @endphp
@endauth


<nav class="main-header navbar
    {{ config('adminlte.classes_topnav_nav', 'navbar-expand') }}
    {{ config('adminlte.classes_topnav', 'navbar-white navbar-light') }}">

    {{-- Navbar left links --}}
    <ul class="navbar-nav">
        {{-- Left sidebar toggler link --}}
        @include('adminlte::partials.navbar.menu-item-left-sidebar-toggler')

        {{-- Configured left links --}}
        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-left'), 'item')

        {{-- Custom left links --}}
        @yield('content_top_nav_left')
    </ul>

    {{-- Navbar right links --}}
    <ul class="navbar-nav ml-auto">
        @auth
            @if(isset($roleName) && $roleName)
                <li class="nav-item d-none d-sm-inline-block">
                    <a class="nav-link text-primary font-weight-bold" style="cursor: default;">
                        <i class="fas fa-user-tag"></i> {{ strtoupper($roleName) }}
                    </a>
                </li>
            @endif
        @endauth
        {{-- ✅ AVISO DE CORTE (solo no-admin y sin corte abierto) --}}
        @auth
            @if(!$esAdmin && !$corteAbierto)
                <li class="nav-item">
                    <a href="{{ route('admin.cortecaja.create') }}"
                       class="nav-link text-danger font-weight-bold"
                       title="Debes aperturar caja">
                        <i class="fas fa-exclamation-triangle"></i>
                        Caja sin aperturar
                    </a>
                </li>
            @endif
            @if(!$esAdmin && $corteAbierto)
                <li class="nav-item">
                    <a href="{{ url('admin/cortecaja/cerrar') }}"
                       class="nav-link text-success font-weight-bold"
                       title="Cerrar caja">
                        <i class="fas fa-scissors"></i>
                        hacer corte de caja
                    </a>
                </li>
            @endif
        @endauth
        {{-- Custom right links --}}
        @yield('content_top_nav_right')

        {{-- Configured right links --}}
        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-right'), 'item')

        {{-- User menu link --}}
        @if(Auth::user())
            @if(config('adminlte.usermenu_enabled'))
                @include('adminlte::partials.navbar.menu-item-dropdown-user-menu')
            @else
                @include('adminlte::partials.navbar.menu-item-logout-link')
            @endif
        @endif

        {{-- Right sidebar toggler link --}}
        @if($layoutHelper->isRightSidebarEnabled())
            @include('adminlte::partials.navbar.menu-item-right-sidebar-toggler')
        @endif
    </ul>

</nav>
