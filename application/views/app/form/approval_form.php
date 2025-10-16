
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
        white-space: nowrap !important;
    }
</style>

<div class="main-panel">
<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-4">
			
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--4">
			<h1 class="text-white font-weight-bold">MENU MONITORING</h1>
			
			<div class="row mt-4 pt-4">

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="col-12 text-center">
                                <h1>PAKO GROUP</h1>
                            </div>
                            <div class="col-12 text-center">
                                <span class="badge badge-primary">APPROVAL FORM</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-pills nav-secondary  nav-pills-no-bd nav-pills-icons justify-content-center" id="pills-tab-with-icon" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="pills-home-tab-icon" data-toggle="pill" href="#pills-home-icon" role="tab" aria-controls="pills-home-icon" aria-selected="true">
                                        <i class="flaticon-home"></i>
                                        Form Training
                                        <?php if (count($data) > 0) { ?>
                                        <span class="badge badge-danger"><?= count($data) ?></span>
                                        <?php } ?>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-profile-tab-icon" data-toggle="pill" href="#pills-profile-icon" role="tab" aria-controls="pills-profile-icon" aria-selected="false">
                                        <i class="flaticon-user-4"></i>
                                        Permintaan Training
                                        <?php if (count($list_approval) > 0) { ?>
                                        <span class="badge badge-danger"><?= count($list_approval) ?></span>
                                        <?php } ?>
                                    </a>
                                </li>
                                <!-- <li class="nav-item">
                                    <a class="nav-link" id="pills-contact-tab-icon" data-toggle="pill" href="#pills-contact-icon" role="tab" aria-controls="pills-contact-icon" aria-selected="false">
                                        <i class="flaticon-mailbox"></i>
                                        Contact
                                    </a>
                                </li> -->
                            </ul>
                            <div class="tab-content mt-2 mb-3" id="pills-with-icon-tabContent">
                                <div class="tab-pane fade show active" id="pills-home-icon" role="tabpanel" aria-labelledby="pills-home-tab-icon">
                                    <div class="table-responsive">
                                        <table class="table table-hover text-center table-striped" id="table">
                                            <thead class="bg-primary text-white">
                                                <tr>
                                                    <th>NO</th>
                                                    <th>PEMOHON</th>
                                                    <th>JENIS TRAINING</th>
                                                    <th>JUMLAH TRAINING</th>
                                                    <th>TOTAL PESERTA</th>
                                                    <th>TGL PENGAJUAN</th>
                                                    <th>STATUS</th>
                                                    <th>DETAIL</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no=1; foreach($data as $data){ ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $data['pemohon'] ?></td>
                                                    <td><?= $data['jenis_training'] ?></td>
                                                    <td><?= $data['jml_training'] ?></td>
                                                    <td><?= $data['jml_peserta'] ?> Peserta</td>
                                                    <td><?= $data['tgl'] ?></td>
                                                    <td><span class="badge badge-warning"><?= $data['status_'] ?></span></td>
                                                    <td><button class="btn btn-sm btn-primary" onClick="location.href='<?= base_url('app/detail_form/'.$data['code_txn']) ?>'"><i class="fas fa-eye"></i></button></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-profile-icon" role="tabpanel" aria-labelledby="pills-profile-tab-icon">
                                    <div class="table-responsive">
                                        <table class="table dataTable table-hover table-striped text-center table-bordered">
                                            <thead class="bg-primary2 text-white">
                                                <tr>
                                                    <th>NO</th>
                                                    <th>JENIS TRAINING</th>
                                                    <th>JUDUL TRAINING</th>
                                                    <th>JUMLAH PESERTA</th>
                                                    <th>AGENDA</th>
                                                    <th>TGL PENGJUAN</th>
                                                    <th>STATUS</th>
                                                    <th>DETAIL</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no=1; foreach($list_approval as $data) :?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $data['jenis_training'] ?></td>
                                                    <td><?= $data['judul_training'] ?></td>
                                                    <td><?= $data['peserta'] ?></td>
                                                    <td><?= $data['agenda'] ?></td>
                                                    <td><?= $data['tgl_pembuatan'] ?></td>
                                                    <td><span class="badge badge-primary"><?= $data['status_desc'] ?></span></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-icon btn-primary" onClick="location.href='<?= base_url('app/show_detail_form/'.$data['id'])?>'"><i class="fas fa-eye"></i></button>
                                                    </td>
                                                    <td>
                                                        <a href="<?= base_url('app/approve_form_training/approve/'.$data['id_form']) ?>" class="btn btn-sm btn-success"><i class="fas fa-check"></i></a>
                                                        <a href="<?= base_url('app/approve_form_training/reject/'.$data['id_form']) ?>" class="btn btn-sm btn-danger"><i class="fas fa-times"></i></a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- <div class="tab-pane fade" id="pills-contact-icon" role="tabpanel" aria-labelledby="pills-contact-tab-icon">
                                    <p>Pityful a rethoric question ran over her cheek, then she continued her way. On her way she met a copy. The copy warned the Little Blind Text, that where it came from it would have been rewritten a thousand times and everything that was left from its origin would be the word "and" and the Little Blind Text should turn around and return to its own, safe country.</p>

                                    <p> But nothing the copy said could convince her and so it didnâ€™t take long until a few insidious Copy Writers ambushed her, made her drunk with Longe and Parole and dragged her into their agency, where they abused her for their</p>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
                
			</div>

            <div class="modal fade" id="modal_detail">
                <div class="modal-dialog modal-lg" style="width: 100% !important;">
                    <div class="modal-content">
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table text-center">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>NO</th>
                                            <th>KATEGORY</th>
                                            <th>JUDUL TRAINING</th>
                                            <th>LEMBAGA</th>
                                            <th>PESERTA</th>
                                            <th>TUJUAN TRAINING</th>
                                            <th>AGENDA</th>
                                            <th>BIAYA</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tb-body">
                                    </tbody>
                                </table>
                            </div>
                            <input type="hidden" class="form-control" id="code" readonly>
                            <div class="row">
                                <div class="col-12 text-right">
                                    <button class="btn btn-sm btn-success" id="btn-approve">Approve</button>
                                    <button class="btn btn-sm btn-danger" id="btn-reject">Reject</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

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

 	$("#main-cb").click(function () {
    	$('#tb_approve tbody input[type="checkbox"]').prop('checked', this.checked);
	});

	$('.table tbody').on('change', '.child-cb', function(e){
		var n_child_cb 	= $('.child-cb').length;
	    var n_checked 	= $('.child-cb:checked').length;

	    if(n_child_cb == n_checked) {
	        $("#main-cb").prop('checked', true);
	    }else{
	    	$("#main-cb").prop('checked', false);
	    }
	});
</script>

<script>
    function detail(code){
        $('#code').val(code);
        var no = 1;
        $.ajax({
            type: "POST",
            url: "<?=base_url('app/ajax_check_detail')?>",
            data: {
                code: code,
            },
            dataType: "JSON",
            success: function(result){
                // console.log(result);
                var content="";
                for (var i = 0; i < result.length; ++i){
                    content+="<tr><td>"+no+"</td><td>"+result[i]['category']+"</td><td>"+result[i]['judul_training']+"</td><td>"+result[i]['lembaga']+"</td><td>- "+result[i]['participant']+"</td><td>"+result[i]['tujuan_training']+"</td><td>"+result[i]['agenda']+"</td><td>Rp "+result[i]['biaya']+"</td></tr>";
                    no++;
                }

                $('#tb-body').html(content);
            }
        });
        
        $('#modal_detail').modal('show');
    }

    $('#btn-approve').click(function(){
        code_txn = $('#code').val();
        location.href="<?= base_url('app/approve_kdiv/approve/') ?>"+code_txn;
    });

    $('#btn-reject').click(function(){
        code_txn = $('#code').val();
        location.href="<?= base_url('app/approve_kdiv/reject/') ?>"+code_txn;
    });
</script>

<script>
    <?php if($this->session->flashdata('success') != null){ ?>
        swal('success','<?=$this->session->flashdata('success')?>','success');
    <?php }elseif($this->session->flashdata('error') != null){ ?>
        swal('success',"<?=$this->session->flashdata('error')?>",'success');
    <?php } ?>
</script>

</body>
</html>