<?php
// 1. LOAD HELPER
helper('text');

// 2. MODEL & DATA USER
$menuModel = new \App\Models\UserMenuModel();
$role      = session()->get('role');
$id_guru   = session()->get('id_guru');

// 3. LOGIK WALI KELAS
$db = \Config\Database::connect();
$ta_aktif = (new \App\Models\TahunAjaranModel())->getAktif();
$is_walas_aktif = false;

if ($role == 'guru' || $role == 'wali') {
    $cek = $db->table('mapping_wali')
        ->where(['id_guru' => $id_guru, 'id_ta' => $ta_aktif['id_tahun'] ?? 0])
        ->countAllResults();
    $is_walas_aktif = ($cek > 0);
}

// 4. AMBIL DATA MENU
$rawMenus = $menuModel->getMenuByRole($role);
$currentPath = uri_string();

// 5. FILTER MENU GURU
if ($role == 'guru' && !$is_walas_aktif) {
    foreach ($rawMenus as $key => $m) {
        if (strpos($m['url'], 'walikelas') !== false) {
            unset($rawMenus[$key]);
        }
    }
}

// 6. REKONSTRUKSI HIERARKI MENU
$menuTree = [];
foreach ($rawMenus as $m) {
    if ($m['parent_id'] == 0) {
        $menuTree[$m['id']] = $m;
        $menuTree[$m['id']]['children'] = [];
    }
}
foreach ($rawMenus as $m) {
    if ($m['parent_id'] != 0) {
        if (isset($menuTree[$m['parent_id']])) {
            $menuTree[$m['parent_id']]['children'][] = $m;
        }
    }
}
?>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        <?php foreach ($menuTree as $parent): ?>

            <?php
            $hasChildren = !empty($parent['children']);
            $isActive = ($currentPath == $parent['url'] || strpos($currentPath, $parent['url']) === 0);

            if ($hasChildren) {
                foreach ($parent['children'] as $child) {
                    if ($currentPath == $child['url'] || strpos($currentPath, $child['url']) === 0) {
                        $isActive = true;
                        break;
                    }
                }
            }
            ?>

            <?php if (isset($parent['type']) && $parent['type'] == 'header'): ?>
                <li class="nav-item sidebar-actions">
                    <span class="nav-link">
                        <div class="border-bottom">
                            <h6 class="font-weight-normal mb-3"><?= $parent['title'] ?></h6>
                        </div>
                    </span>
                </li>

            <?php elseif ($hasChildren): ?>
                <li class="nav-item <?= $isActive ? 'active' : '' ?>">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menu-<?= $parent['id'] ?>" aria-expanded="<?= $isActive ? 'true' : 'false' ?>" aria-controls="menu-<?= $parent['id'] ?>">
                        <span class="menu-title"><?= $parent['title'] ?></span>
                        <i class="menu-arrow"></i>
                        <i class="<?= $parent['icon'] ?> menu-icon"></i>
                    </a>

                    <div class="collapse <?= $isActive ? 'show' : '' ?>" id="menu-<?= $parent['id'] ?>">
                        <ul class="nav flex-column sub-menu">
                            <?php foreach ($parent['children'] as $child): ?>
                                <?php $isChildActive = ($currentPath == $child['url']) ? 'active' : ''; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $isChildActive ?>" href="<?= base_url($child['url']) ?>">
                                        <?= $child['title'] ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>

            <?php else: ?>
                <li class="nav-item <?= $isActive ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url($parent['url']) ?>">
                        <span class="menu-title"><?= $parent['title'] ?></span>
                        <i class="<?= $parent['icon'] ?> menu-icon"></i>
                    </a>
                </li>
            <?php endif; ?>

        <?php endforeach; ?>

        <li class="nav-item sidebar-actions mt-4">
            <span class="nav-link">
                <div class="mt-4">
                    <a href="<?= base_url('logout') ?>" class="btn btn-block btn-lg btn-gradient-primary mt-4 w-100 text-white">
                        <i class="mdi mdi-power me-2"></i> Log Out
                    </a>
                </div>
            </span>
        </li>
    </ul>
</nav>