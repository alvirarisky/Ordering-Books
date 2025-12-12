<div class="bg-white border-end" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-white text-center py-4 fs-5 fw-bold text-primary">
        <i class="bi bi-book-half me-2"></i>LaporIn Admin
    </div>
    <div class="list-group list-group-flush">
        <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action p-3 {{ request()->routeIs('dashboard') ? 'sidebar-active text-white border-0' : 'list-group-item-light text-dark' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        <a href="{{ route('stock.list') }}" class="list-group-item list-group-item-action p-3 {{ request()->routeIs('stock.list') ? 'sidebar-active text-white border-0' : 'list-group-item-light text-dark' }}">
            <i class="bi bi-box-seam me-2"></i> Stock Buku
        </a>
        <a href="{{ route('tracking.do') }}" class="list-group-item list-group-item-action p-3 {{ request()->routeIs('tracking.do') ? 'sidebar-active text-white border-0' : 'list-group-item-light text-dark' }}">
            <i class="bi bi-truck me-2"></i> Tracking
        </a>
        <a href="{{ route('shipping.history') }}" class="list-group-item list-group-item-action p-3 {{ request()->routeIs('shipping.history') ? 'sidebar-active text-white border-0' : 'list-group-item-light text-dark' }}">
            <i class="bi bi-clock-history me-2"></i> Riwayat Pengiriman
        </a>
        <a href="{{ route('order.form') }}" class="list-group-item list-group-item-action p-3 {{ request()->routeIs('order.form') ? 'sidebar-active text-white border-0' : 'list-group-item-light text-dark' }}">
            <i class="bi bi-cart-plus me-2"></i> Order Baru
        </a>
    </div>
</div>