<?php 	 
	function is_navmenu($txt_menu,$cur_menu) {
	
		if ($txt_menu == $cur_menu) {
			echo 'active';
		}
	}
?>

<div class="nav-scroller mb-3">
	<div class="nav nav-tabs nav-line nav-color-secondary d-flex align-items-center justify-contents-center w-100">
		<a class="nav-link mr-5 <?= is_navmenu('details',$nav_menu) ?>"  href="<?= base_url('admin/learning_class_setup/') . $id_class . '/details' ?>">Detail Kelas</a>
		<a class="nav-link mr-5 <?= is_navmenu('materi',$nav_menu) ?>"  href="<?= base_url('admin/learning_class_setup/') . $id_class . '/materi' ?>">Materi</a>
		<a class="nav-link mr-5 <?= is_navmenu('pretest',$nav_menu) ?>"  href="<?= base_url('admin/learning_class_setup/') . $id_class . '/pretest' ?>">Pre Test</a>
		<a class="nav-link mr-5 <?= is_navmenu('posttest',$nav_menu) ?>"  href="<?= base_url('admin/learning_class_setup/') . $id_class . '/posttest' ?>">Post Test</a>
		<a class="nav-link mr-5 <?= is_navmenu('assignment',$nav_menu) ?>"  href="<?= base_url('admin/learning_class_setup/') . $id_class . '/assignment' ?>">Assignment</a>
		
		

		<!-- <a class="nav-link mr-5 <?= is_navmenu('trainer',$nav_menu) ?>"  href="<?= base_url('admin/learning_class_setup/') . $id_class . '/trainer' ?>">Trainer</a> -->
		
	</div>
</div>