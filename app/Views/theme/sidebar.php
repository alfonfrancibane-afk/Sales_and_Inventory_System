<nav id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-store me-2"></i>Sari-Store</h3>
        <small>Version 1.0</small>
    </div>

    <ul class="list-unstyled components">
        <!-- Dashboard Link -->
        <li class="<?= (url_is('admin/dashboard')) ? 'active' : '' ?>">
            <a href="<?= base_url('admin/dashboard') ?>"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        </li>

        <!-- User Management Link (This is what you were looking for!) -->
        <li class="<?= (url_is('admin/users*')) ? 'active' : '' ?>">
            <a href="<?= base_url('admin/users') ?>"><i class="fas fa-users me-2"></i> User Management</a>
        </li>

        <li>
            <a href="#"><i class="fas fa-box me-2"></i> Inventory</a>
        </li>
        <li>
            <a href="#"><i class="fas fa-shopping-cart me-2"></i> POS / Sales</a>
        </li>
        <li>
            <a href="#"><i class="fas fa-chart-line me-2"></i> Reports</a>
        </li>
        <li>
            <a href="#"><i class="fas fa-cog me-2"></i> Settings</a>
        </li>
    </ul>
</nav>