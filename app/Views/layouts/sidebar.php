<?php
$uri = service('uri');
$segment1 = $uri->getSegment(1);

// Ambil role user dari session
$roleId = session()->get('role_id'); 

$db = \Config\Database::connect();

// Ambil menu berdasarkan role
$menus = $db->table('tbl_menus')
    ->select('tbl_menus.*')
    ->join('tbl_role_menu', 'tbl_role_menu.id_menu = tbl_menus.id_menu')
    ->where('tbl_role_menu.id_role', $roleId)
    ->where('tbl_menus.deleted_at', null)
    ->orderBy('tbl_menus.order_no', 'ASC')
    ->get()
    ->getResult();
?>

<ul class="nav flex-column mt-5">
    <?php foreach ($menus as $menu) : ?>
        <li class="nav-item mb-2 fs-5">
            <a href="<?= base_url($menu->url) ?>"
                class="nav-link text-black <?= $segment1 == trim($menu->url, '/') ? 'fw-bold' : '' ?>">
                <i class="<?= $menu->icon ?>" style="color: #8746ffff;"></i> 
                <span class="ms-2"><?= $menu->title ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
