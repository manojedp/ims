<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="<?= site_url('/') ?>" class="app-brand-link d-flex align-items-center gap-2 px-3">
            <span class="brand-mark rounded bg-primary text-white"><i class="fa-solid fa-shield-halved"></i></span>
            <span class="brand-text fw-semibold">IMS Enterprise</span>
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Primary navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                <li class="nav-item">
                    <a href="<?= site_url('/') ?>" class="nav-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-gauge-high"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('incidents') ?>" class="nav-link <?= ($activeMenu ?? '') === 'incidents' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-circle-exclamation"></i><p>Incident</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/department') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.department' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-building"></i><p>Department</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/role') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.role' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-user-shield"></i><p>Role</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/user') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.user' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-user"></i><p>User</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/designation') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.designation' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-user-tie"></i><p>Designation</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/vendor') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.vendor' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-truck"></i><p>Vendor</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/location') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.location' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-location-dot"></i><p>Location</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/category') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.category' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-tags"></i><p>Category</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/subcategory') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.subcategory' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-layer-group"></i><p>Sub Category</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/priority') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.priority' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-exclamation-circle"></i><p>Priority</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('masters/item') ?>" class="nav-link <?= ($activeMenu ?? '') === 'masters.item' ? 'active' : '' ?>">
                        <i class="nav-icon fa-solid fa-box"></i><p>Item</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
