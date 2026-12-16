<nav class="dl-subnav px-4 sm:px-0">
    <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Ringkasan</a>
    <a href="{{ route('admin.orders.index') }}" @class(['active' => request()->routeIs('admin.orders.*')])>Pesanan</a>
    <a href="{{ route('admin.report.index') }}" @class(['active' => request()->routeIs('admin.report.*')])>Rekap</a>
    <a href="{{ route('admin.photos.index') }}" @class(['active' => request()->routeIs('admin.photos.*')])>Foto Menu</a>
</nav>
