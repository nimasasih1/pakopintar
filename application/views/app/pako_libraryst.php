
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.table tr td {
		font-size: 12px;
		height: 30px;
	}

	table.dataTable thead .sorting, 
    table.dataTable thead .sorting_asc, 
    table.dataTable thead .sorting_desc {
	    background : none;
	}

	.href-menu,.href-menu:hover {
		text-decoration: none !important;
	}
    table {
        /* white-space: nowrap !important; */
    }
    .card {
        box-shadow: rgb(38, 57, 77) 0px 20px 30px -10px;
    }
    input {
        border-radius: 30px !important;
    }
    .td {
        padding: 20px !important;
    }
    .w-20 {
        width: 20% !important;
    }
</style>

<div class="main-panel">
	<div class="container">
		<div class="page-inner">
            <div class="page-header">
                <h4 class="page-title text-primary">PAKO PINTAR</h4>
                <ul class="breadcrumbs">
                    <li class="nav-home">
                        <a href="<?= base_url() ?>">
                            <i class="flaticon-home"></i>
                        </a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Pako Library</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Spesific Technical</a>
                    </li>
                </ul>
            </div>

            <p>Path : <?= $current_path ?></p>

			<div class="row mt-4 pt-4">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="row">

                        <?php foreach ($list_dir as $key => $value) { ?>
                            <div class="col-lg-3">
                                <a href="<?= $value['is_files'] ? base_url('app/download_filedir?furl=') . urldecode($current_path) . $value['dir_name'] : base_url('app/pako_libraryst?furl=') . urldecode($current_path) . $value['dir_name'] .'/'?>">
                                    
                                    <div class="card files" data-id="<?=$key?>" style="cursor: pointer;">
                                        <div class="card-body p-0">
                                            <img src="<?= base_url('assets/img/icons/' . ($value['is_files'] ? 'file.png' :  'folder.png')) ?>?" class="img-fluid" style="max-height: 70px;">
                                            <?php if($value['is_files']){ ?>
                                            <span class="text-sm" style="font-size: 10px;"><?= $value['dir_name'] ?></span>
                                            <?php }else{ ?>
                                            <span class="text-sm"><?= $value['dir_name'] ?></span>
                                            <?php } ?>
                                        </div>
                                    </div>
                                    
                                </a>
                            </div>
                        <?php } ?>

                    </div>
                </div>
			</div>
            
		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

<script>
    $(document).ready(function(){
        <?php if($this->session->flashdata('success') != null){ ?>
            swal('success','<?=$this->session->flashdata('success')?>','success');
        <?php }elseif($this->session->flashdata('error') != null){ ?>
            swal('Warning','<?=$this->session->flashdata('error')?>','error');
        <?php } ?>
    });
</script>

<script type="text/javascript">
	$('#table').DataTable({
		// "bPaginate" : false,
		// "bInfo": false,
		// "bSortable": false,
		// "searching": false,
		// "bSorting" : false,
		// "ordering": false,
		// dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'print'
        ]
	});
</script>

<script>
    $('.files').click(function(){
        var id = $(this).data('id');
        // $('#form'+id).submit();
    });
</script>

</body>
</html>