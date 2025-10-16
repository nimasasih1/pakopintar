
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

	input[type=text],
	input[type=number]{
		border-radius: 20px !important;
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
			<h1 class="text-white font-weight-bold">FORM KEBUTUHAN TRAINING</h1>
			
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover text-center">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th>NO</th>
                                                <th>KATEGORI</th>
                                                <th>NAMA TRAINING</th>
                                                <th>TUJUAN TRAINING</th>
                                                <th>BULAN PELAKSANAAN</th>
                                                <th>LEMBAGA PELATIHAN</th>
                                                <th>ESTIMASI BIAYA</th>
                                                <th>PESERTA</th>
                                            </tr>
                                        </thead>
                                        <input type="hidden" value="<?=$code?>" readonly name="code" class="form-control">
                                        <tbody>
                                            <?php $no=1; foreach($list as $value):  ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $value['category'] ?></td>
                                                    <td><?= $value['judul_training'] ?></td>
                                                    <td><?= $value['tujuan_training'] ?></td>
                                                    <td><?= $value['agenda'] ?></td>
                                                    <td><?= $value['lembaga'] ?></td>
                                                    <td><?= $value['biaya'] ?></td>
                                                    <?php if($value['peserta'] == 0){ ?>
                                                    <td><button onClick="input_peserta(<?= $value['id'] ?>)" class="btn btn-sm btn-warning">Lengkapi peserta</button></td>
                                                    <?php }else{ ?>
                                                    <td><?= $value['peserta'] ?> Peserta</td>
                                                    <?php } ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-right mt-3">
                                    <button class="btn btn-md btn-success" <?php if($filter > 0){echo"hidden";} ?> id="btn-submit">Selesai</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modal_input">
                    <div class="modal-dialog modal-md">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="text-center">
                                    <small class="badge badge-danger">Silakan pilih peserta.</small>
                                </div>
                                <form action="<?= base_url('app/submit_input_peserta') ?>" method="POST">
                                    <div class="form-group">
                                        <label for="">Input Users</label>
                                        <select name="select_peserta[]" required id="select-trainer" multiple="" class="form-control" style="width: 100% !important;">
                                            <?php foreach($list_user as $user){ ?>
                                            <option value="<?= $user['npk'] ?>"><?= $user['display_name'] ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <input type="hidden" readonly id="id" name="id" class="form-control">
                                    <input type="hidden" readonly value="<?= $code ?>" name="code" class="form-control">
                                    <div class="form-group text-right">
                                        <button type="submit" class="btn btn-sm btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
	$('.able').DataTable({});

    $("#select-trainer").select2({});

    $('#btn-submit').click(function(){
        location.href="<?=base_url('app/monitoring_form')?>"
    });
</script>

<script>
	function input_peserta(id){
        $('#id').val(id);

        $('#modal_input').modal('show');
	};
</script>

</body>
</html>