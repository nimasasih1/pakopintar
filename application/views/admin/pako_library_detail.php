
<?php $this->load->view('admin/base/header');  ?>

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
    iframe{
        width: 100% !important;
        height: 80vh !important;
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
                        <a href="#">Pako Library Detail</a>
                    </li>
                </ul>
            </div>
			
			<div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="col-12 text-right">
                                <a class="btn btn-sm btn-danger" href="<?= base_url('admin/delete_materi_library/'.$id_materi) ?>">Delete Materi</a>
                                <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#add-user">Add User</button>
                            </div>
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-lg-3 col-md-4 col-sm-6">
                                                    <img src="<?= base_url() ?>assets/img/cover-file.jpg" class="img-fluid">
                                                </div>
                                                <div class="col">
                                                    <h4><?= $detail_materi['title'] ?></h4>
                                                    <hr>
                                                    <span class="badge badge-primary"><?= $detail_materi['create_date'] ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <object data="your_url_to_pdf" type="application/pdf">
                                                <iframe src="<?= base_url().$detail_materi['src']?>"></iframe>
                                            </object>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="card-title fw-mediumbold">User</div>
                                            <small class="text-muted">Ini adalah list user yang bisa melihat materi ini.</small>
                                            <hr width="80%">
                                            <div class="card-list">
                                                <?php foreach($get_list_user as $user){ ?>
                                                <div class="item-list">
                                                    <div class="avatar">
                                                        <img src="http://<?= $_SERVER['HTTP_HOST'] ?>/foto_karyawan/<?= $user['npk'] ?>.png" alt="..." class="avatar-img rounded-circle">
                                                    </div>
                                                    <div class="info-user ml-3">
                                                        <div class="username"><?= $user['name'] ?></div>
                                                    </div>
                                                    <button class="btn btn-icon btn-danger btn-round btn-xs" onclick="location.href='<?= base_url('admin/delete_user_library/'.$user['npk'].'/'.$id_materi) ?>'">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <a href="#" class="text-primary" data-toggle="modal" data-target="#modal-all-user">See details...</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
			</div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>#</th>
                                            <th>NPK</th>
                                            <th>NAMA</th>
                                            <th>DEPT</th>
                                            <th>USER SEEN</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($get_list_log_library as $data){ ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $data['npk'] ?></td>
                                            <td><?= $data['name'] ?></td>
                                            <td><?= $data['dept'] ?></td>
                                            <td><?= $data['time_seen'] ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
		</div>
	</div>
</div>

<div class="modal fade" id="add-user">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <img src="<?= base_url('assets/img/add-user.jpg') ?>" alt="add-user" class="img-fluid">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="user">User</label>
                        <select name="user_add[]" id="user" class="select2 form-control" multiple style="width:100% !important;" required>
                            <?php foreach($list_user as $user){ ?>
                            <option value="<?= $user['NPK'] ?>"><?= $user['NAME'].' / '.$user['NPK'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button data-dismiss="modal" class="btn btn-secondary">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal-all-user">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <div class="text-right">
                    <button class="btn btn-sm btn-danger" data-dismiss="modal">Close</button>
                </div>
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead class="bg-primary text-white">
                            <tr>    
                                <th>NO</th>
                                <th>NPK</th>
                                <th>NAME</th>
                                <th>#</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($get_list_user_all as $val){ ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $val['npk'] ?></td>
                                <td><?= $val['name'] ?></td>
                                <td>
                                    <button class="btn btn-icon btn-danger btn-round btn-xs" onclick="location.href='<?= base_url('admin/delete_user_library/'.$val['npk'].'/'.$id_materi) ?>'">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('admin/base/base_js');  ?>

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
	$('.table').DataTable({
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
    $('.btn-input-detail').click(function(){
        var id_form = $(this).attr('item-id');
        $('#id_form').val(id_form);

        $('#modal-input-detail').modal('show');
    });

    $(".select2").select2({});
</script>

</body>
</html>