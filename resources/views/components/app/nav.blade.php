{{--
    Menu aplikasi sesuai peran, dengan ikon + tulisan.
    Dipakai dua kali di layouts/app: pita menu di desktop dan bar menu bawah di ponsel (bawah).
    Menu aktif ditandai aria-current="page" (bukan hanya warna).
--}}
@props(['bawah' => false])

@php
    use App\Enums\UserRole;

    $user = auth()->user();

    // label => [nama route, pola route yang membuat menu ini aktif, ikon]
    $menu = ['Dashboard' => ['dashboard', ['provider.dashboard', 'buyer.dashboard', 'admin.dashboard'], 'home']];

    if ($user->isRole(UserRole::Provider)) {
        $menu['Penawaran saya'] = ['provider.offers.index', ['provider.offers.*'], 'box'];
        $menu['Permintaan masuk'] = ['provider.requests.index', ['provider.requests.*'], 'inbox'];
    } elseif ($user->isRole(UserRole::Buyer)) {
        $menu['Kebutuhan saya'] = ['buyer.needs.index', ['buyer.needs.*', 'buyer.matching.*'], 'clipboard'];
        $menu['Permintaan saya'] = ['buyer.procurement.index', ['buyer.procurement.*'], 'inbox'];
    }

    $menu['Katalog'] = ['marketplace.index', ['marketplace.*'], 'grid'];

    if ($user->isAdmin()) {
        $menu['Kategori'] = ['admin.categories.index', ['admin.categories.*'], 'tag'];
        $menu['Pengguna'] = ['admin.users.index', ['admin.users.*'], 'users'];
        $menu['Laporan'] = ['admin.reports.index', ['admin.reports.*'], 'flag'];
    }
@endphp

<ul {{ $attributes->class([$bawah ? 'flex' : 'flex flex-wrap items-center gap-1.5']) }}>
    @foreach ($menu as $label => [$route, $pola, $ikon])
        @php($aktif = request()->routeIs(...$pola))
        <li @class(['min-w-0 flex-1' => $bawah])>
            <a href="{{ route($route) }}"{!! $aktif ? ' aria-current="page"' : '' !!}
               @class([
                   'flex items-center font-bold no-underline',
                   'nav-bawah min-h-[68px] flex-col justify-center gap-1 px-0.5 text-[15px] leading-tight' => $bawah,
                   'nav-utama min-h-14 gap-2.5 rounded-2xl px-5 text-base' => ! $bawah,
               ])>
                <x-ikon :nama="$ikon" :ukuran="$bawah ? 'size-7' : 'size-6'" />
                <span @class(['text-center' => $bawah])>{{ $label }}</span>
            </a>
        </li>
    @endforeach
</ul>
