{{--
    Menu aplikasi sesuai peran. Dipakai di header desktop dan panel menu ponsel.
    Menu aktif ditandai aria-current="page" (bukan hanya warna).
--}}
@props(['ponsel' => false])

@php
    use App\Enums\UserRole;

    $user = auth()->user();
    $icons = ['dashboard' => 'grid', 'provider.offers.index' => 'box', 'provider.requests.index' => 'inbox',
        'buyer.needs.index' => 'clipboard', 'buyer.plans.index' => 'clipboard', 'buyer.procurement.index' => 'inbox', 'marketplace.index' => 'box',
        'admin.categories.index' => 'tag', 'admin.users.index' => 'users', 'admin.reports.index' => 'flag',
        'provider.demand' => 'tag', 'admin.analytics' => 'grid'];

    // label => [nama route, pola route yang membuat menu ini aktif]
    $menu = ['Dashboard' => ['dashboard', ['provider.dashboard', 'buyer.dashboard', 'admin.dashboard']]];

    if ($user->isRole(UserRole::Provider)) {
        $menu['Penawaran saya'] = ['provider.offers.index', ['provider.offers.*']];
        $menu['Permintaan masuk'] = ['provider.requests.index', ['provider.requests.*']];
        $menu['Pasar'] = ['provider.demand', ['provider.demand']];
    } elseif ($user->isRole(UserRole::Buyer)) {
        $menu['Kebutuhan saya'] = ['buyer.needs.index', ['buyer.needs.*', 'buyer.matching.*']];
        $menu['Rencana'] = ['buyer.plans.index', ['buyer.plans.*']];
        $menu['Permintaan saya'] = ['buyer.procurement.index', ['buyer.procurement.*']];
    }

    $menu['Katalog'] = ['marketplace.index', ['marketplace.*']];

    if ($user->isAdmin()) {
        $menu['Kategori'] = ['admin.categories.index', ['admin.categories.*']];
        $menu['Pengguna'] = ['admin.users.index', ['admin.users.*']];
        $menu['Analitik'] = ['admin.analytics', ['admin.analytics']];
        $menu['Laporan'] = ['admin.reports.index', ['admin.reports.*']];
    }
@endphp

<ul {{ $attributes->class([$ponsel ? 'grid gap-1' : 'flex items-center gap-1']) }}>
    @foreach ($menu as $label => [$route, $pola])
        @php($aktif = request()->routeIs(...$pola))
        <li>
            <a href="{{ route($route) }}"{!! $aktif ? ' aria-current="page"' : '' !!}
               @class([
                   'nav-app flex min-h-12 items-center rounded-full px-4 font-bold tracking-[-0.01em] no-underline',
                   'text-[17px]' => ! $ponsel,
                   'text-lg' => $ponsel,
               ])>
                @if (request()->routeIs('buyer.*', 'provider.*', 'admin.*', 'marketplace.*'))
                    <x-ikon :nama="$icons[$route]" ukuran="size-4" />
                @endif
                {{ $label }}
            </a>
        </li>
    @endforeach
</ul>
