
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
                </ul>
            </div>
			
            <div class="row">
                <div class="col-12 text-left">
                    <button class="btn btn-primary btn-rounded" data-toggle="modal" data-target="#add-materi">+ Add Materi</button>
                </div>
            </div>
			<div class="row mt-2">
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="row">
                        <div class="col-12">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon1">Search ..</span>
                                </div>
                                <input type="text" id="search" class="form-control" autofocus="true" autocomplete="off" style="border-radius:0px !important;">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="row" id="list_materi">
                                <?php foreach($get_pako_library as $list){ ?>
                                <div class="col-md-4">
                                    <div class="card card-post card-round">
                                        <img class="card-img-top" src="<?= base_url() ?>assets/img/cover-file.jpg" alt="Card image cap">
                                        <div class="card-body">
                                            <div class="row"> 
                                                <div class="col-12">
                                                    <h3 class="card-title">
                                                        <h6><?= $list['title'] ?></h6>
                                                        <!-- <a href="#">
                                                            HRD Admin
                                                        </a> -->
                                                    </h3>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12">
                                                    <small class="badge badge-info" style="font-size: 8px !important;"><?= $list['create_date'] ?></small>
                                                </div>
                                            </div>
                                            <hr width="80%">
                                            <div class="text-right">
                                                <a href="<?= base_url('admin/pako_library_detail/'.$list['id']) ?>" class="btn btn-primary btn-rounded btn-sm">Setting</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="card card-round">
                        <div class="card-body">
                            <div class="card-title fw-mediumbold">List User</div>
                            <small class="text-muted" style="font-size:10px !important;">List user dari semua materi library.</small>
                            <hr width="80%">
                            <div class="card-list">
                                <?php foreach($get_list_user as $user){ ?>
                                <div class="item-list">
                                    <div class="avatar">
                                        <img src="http://<?= $_SERVER['HTTP_HOST'] ?>/foto_karyawan/<?= $user['npk'] ?>.png" alt="..." class="avatar-img rounded-circle">
                                    </div>
                                    <div class="info-user ml-3">
                                        <div class="username"><?= $user['name'] ?></div>
                                        <!-- <div class="status">Graphic Designer</div> -->
                                    </div>
                                    <button class="btn btn-icon btn-danger btn-round btn-xs" onclick="location.href='<?= base_url('admin/delete_all_class_user/'.$user['npk']) ?>'">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
            
		</div>
	</div>
</div>

<div class="modal fade" id="add-materi">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-body">
                <div class="col-6 ml-auto mr-auto">
                    <img src="<?= base_url() ?>assets/img/education.jpg" alt="materi" class="img-fluid">
                </div>
                <form action="<?= base_url('admin/submit_materi_library') ?>" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Tittle</label>
                        <input type="text" required name="tittle" class="form-control" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="materi">Materi</label>
                        <input type="file" accept="pdf" required name="materi" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="user">User</label>
                        <select name="user[]" id="user" class="select2 form-control" multiple style="width:100% !important;" required>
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
    $('#search').keyup(function(){
        var title = $('#search').val();
        $.ajax({
            type: "POST",
            url: "<?= base_url('admin/ajax_search_materi') ?>",
            data: {
                tittle: title,
            },
            dataType: "JSON",
            success: function(result){
                // console.log(result);
                var content='';
                for(var i = 0; i < result.length; ++i){
                    content+="<div class='col-md-4'><div class='card card-post card-round'><img class='card-img-top' src='<?= base_url() ?>assets/img/cover-file.jpg' alt='Card image cap'><div class='card-body'><div class='row'><div class='col-12'><h3 class='card-title'><h6>"+result[i]['title']+"</h6></h3></div></div><div class='row'><div class='col-12'><small class='badge badge-info' style='font-size: 8px !important;'>"+result[i]['create_date']+"</small></div></div><hr width='80%'><div class='text-right'><a href='<?= base_url('admin/pako_library_detail/') ?>"+result[i]['id']+"' class='btn btn-primary btn-rounded btn-sm'>Setting</a></div></div></div></div>";
                }
                $('#list_materi').html(content);
            }
        });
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