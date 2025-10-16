<?php
function is_navmenu($txt_menu, $cur_menu)
{

	if ($txt_menu == $cur_menu) {
		echo 'active';
	}
}
?>

<div class="nav-scroller mb-3">
    <div class="nav nav-tabs nav-line nav-color-secondary d-flex align-items-center justify-contents-center w-100">
        <a class="nav-link mr-5 <?= is_navmenu('details', $nav_menu) ?>"
            href="<?= base_url('admin/learning_package_setup/') . $id_package . '/details' ?>">Detail Package</a>
        <a class="nav-link mr-5 <?= is_navmenu('materi', $nav_menu) ?>"
            href="<?= base_url('admin/learning_package_setup/') . $id_package . '/materi' ?>">Class List</a>
        <a class="nav-link mr-5 <?= is_navmenu('assignment', $nav_menu) ?>"
            href="<?= base_url('admin/learning_package_setup/') . $id_package . '/assignment' ?>">Assignment</a>
    </div>
</div>