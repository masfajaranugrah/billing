@php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

// Ambil user dari default guard atau guard customer
$user = Auth::check() ? Auth::user() : (Auth::guard('customer')->check() ? Auth::guard('customer')->user() : null);
$currentUserRole = $user ? strtolower($user->role ?? 'customer') : '';

// Ambil menu data
$menuData = $menuData ?? []; // pastikan $menuData ada
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  {{-- Brand --}}
  @if (!isset($navbarFull))
    <div class="app-brand demo">
      <a href="{{ url('/') }}" class="app-brand-link">
        <span class="app-brand-logo demo">
          @include('_partials.macros', ['width' => 25, 'withbg' => 'var(--bs-primary)'])
        </span>
        <span class="app-brand-text demo menu-text fw-semibold ms-2">
          {{ config('variables.templateName') }}
        </span>
      </a>

      <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
          xmlns="http://www.w3.org/2000/svg">
          <path d="M8.47 11.72C8.12 12.07 8.12 12.65 8.47 13.01L12.07 16.61C12.46 17.00 12.46 17.63 12.07 18.02C11.68 18.41 11.05 18.41 10.66 18.02L5.83 13.19C5.37 12.74 5.37 11.99 5.83 11.53L10.66 6.71C11.05 6.32 11.68 6.32 12.07 6.71C12.46 7.10 12.46 7.73 12.07 8.12L8.47 11.72Z" fill-opacity="0.9" />
          <path d="M14.36 11.83C14.07 12.13 14.07 12.60 14.36 12.89L18.07 16.61C18.46 17.00 18.46 17.63 18.07 18.02C17.68 18.41 17.05 18.41 16.66 18.02L11.68 13.05C11.31 12.67 11.31 12.06 11.68 11.68L16.66 6.71C17.05 6.32 17.68 6.32 18.07 6.71C18.46 7.10 18.46 7.73 18.07 8.12L14.36 11.83Z" fill-opacity="0.4" />
        </svg>
      </a>
    </div>
  @endif

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    @if (!empty($menuData) && isset($menuData[0]->menu))
@foreach ($menuData[0]->menu as $menu)

        {{-- 🔒 Cek role user terhadap menu --}}
           @php
    $menuRoles = $menu->roles ?? null;
    $isAllowed = true;

    if ($menuRoles) {
        if (is_array($menuRoles)) {
            $isAllowed = in_array($currentUserRole, array_map('strtolower', $menuRoles));
        } else {
            $isAllowed = strtolower($menuRoles) === $currentUserRole;
        }
    }
    @endphp

        @if ($isAllowed)
          {{-- Menu Header --}}
          @if (isset($menu->menuHeader))
            <li class="menu-header mt-5">
              <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
            </li>
          @else
            @php
              $activeClass = '';
              $currentRouteName = Route::currentRouteName();
              $slug = $menu->slug ?? '';

              if ($currentRouteName === $slug) {
                $activeClass = 'active';
              } elseif (isset($menu->submenu)) {
                foreach ($menu->submenu as $sub) {
                  if (str_contains($currentRouteName, $sub->slug ?? '')) {
                    $activeClass = 'active open';
                    break;
                  }
                }
              }
            @endphp

            <li class="menu-item {{ $activeClass }}">
              <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}"
                class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}"
                @if (isset($menu->target) && !empty($menu->target)) target="_blank" @endif>

                @isset($menu->icon)
                  <i class="{{ $menu->icon }}"></i>
                @endisset

                <div>{{ $menu->name ?? '' }}</div>

                @isset($menu->badge)
                  <div class="badge bg-{{ $menu->badge[0] }} rounded-pill ms-auto">
                    {{ $menu->badge[1] }}
                  </div>
                @endisset
              </a>

              {{-- Submenu --}}
              @isset($menu->submenu)
                <ul class="menu-sub">
                  @foreach ($menu->submenu as $submenu)
                    @php
                      $submenuRoles = $submenu->roles ?? null;
                      $submenuAllowed = true;

                      if ($submenuRoles) {
                        if (is_array($submenuRoles)) {
                          $submenuAllowed = in_array($currentUserRole, array_map('strtolower', $submenuRoles));
                        } else {
                          $submenuAllowed = strtolower($submenuRoles) === $currentUserRole;
                        }
                      }
                    @endphp

                    @if ($submenuAllowed)
                      <li class="menu-item">
                        <a href="{{ url($submenu->url) }}" class="menu-link">
                          <div>{{ $submenu->name }}</div>
                        </a>
                      </li>
                    @endif
                  @endforeach
                </ul>
              @endisset
            </li>
          @endif
        @endif
      @endforeach
    @else
      <li class="menu-item">
        <a href="#" class="menu-link disabled">
          <i class="ti ti-alert-triangle"></i>
          <div>No menu data found</div>
        </a>
      </li>
    @endif
  </ul>
</aside>
