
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
</style>

<div class="main-panel">
<!-- <div style="height:8%;"></div> -->
	<!-- <div class="bg-primary2 pt-4 pb-5"> -->
		<!-- <div class="container text-white py-4">
			
		</div> -->
	<!-- </div> -->

	<div class="container">
		<div class="page-inner">
            <div class="page-header">
                <h4 class="page-title text-primary">Pako Pintar</h4>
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
                        <a href="#">Form</a
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Detail Form</a>
                    </li>
                </ul>
            </div>
			
			<div class="row mt-4 pt-4">
				<div class="col-md-12">
					<div class="card" style="border-radius:15px !important;">
						<div class="card-body">
							<div class="row">
                                <div class="col-12 text-center">
                                    <h1>PAKO GROUP</h1>
                                    <!-- <button onClick="swal('success','sadsa','success')">ajsndasd</button> -->
                                </div>
                                <div class="col-12 text-center">
                                    <span class="badge badge-primary">DETAIL FORM</span>
                                </div>
                                <hr width="70%">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-1">
                                            <img src="<?= base_url('assets/img/logo-form.png') ?>" class="img-fluid" alt="logo">  
                                        </div>
                                        <div class="col">
                                            <tr>
                                                <td>PT.INKOASKU - PT.PAKOAKUINA</td><br>
                                                <td>Jl. Gaya Motor Raya - Sunter II; Jakarta-Indonesia. Telp. 651-1228 Fax. 6507502</td><br>
                                                <td>Jl. Surya Madya III, Kav I-35, Kawasan Industri Suryacipta, Karawang Timur. Jawa Barat Telp : (0267) 440710   Fax : (0267) 440665</td>
                                            </tr>
                                        </div>
                                    </div>
                                </div>
                                <hr width="90%">
                                <div class="col-12 text-center mt-2">
                                    <h3><i><b>Form Rencana Kebutuhan Training <?= ucfirst(strtolower($header['jenis_training'])) ?></b></i></h3>
                                </div>
                                <hr width="90%">
                                <div class="col-12">
                                    <table>
                                        <tr>
                                            <td>Departement</td>
                                            <td>:</td>
                                            <td><?= $header['dept'] ?></td>
                                        </tr>
                                        <tr>
                                            <td>Divisi</td>
                                            <td>:</td>
                                            <td><?= $header['divisi'] ?></td>
                                        </tr>
                                        <tr>
                                            <td>Periode (Tahun)</td>
                                            <td>:</td>
                                            <td><?= $header['tahun'] ?></td>
                                        </tr>
                                    </table>
                                    <tr class="mt-1">
                                        <td><u>PT PAKOAKUINA 2W/PT PAKOAKUINA 4W/INKOASKU</u></td>
                                    </tr>
                                </div>
                                <div class="col-12 mt-3">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped table-bordered text-center">
                                            <thead class="bg-primary text-white">
                                                <tr>
                                                    <th>NO</th>
                                                    <th>NAMA TRAINING</th>
                                                    <th>SASARAN</th>
                                                    <th>USULAN PELAKSANAAN</th>
                                                    <th>JUMLAH PESERTA</th>
                                                    <th>JENIS TRAINING</th>
                                                    <?php if($header['status'] >= '2'){ ?>
                                                    <th>PERMINTAAN TRAINING</th>
                                                    <?php } ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no=1; foreach($list_training as $data){ ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $data['judul_training'] ?></td>
                                                    <td><?= $data['sasaran_training'] ?></td>
                                                    <td><?= $data['agenda'] ?></td>
                                                    <td><?= $data['jml_peserta'] ?> Orang</td>
                                                    <td><?= $data['category'] ?></td>
                                                    <?php if($header['status'] >= '2'){
                                                        if($data['form_training'] == null){
                                                            if($header['npk'] == $npk){ ?>
                                                            <td style="padding: 10px !important;">
                                                                <button item-id="<?= $data['id'] ?>" class="btn-input-detail btn btn-sm btn-danger">Buat Laporan !</button>
                                                            </td>
                                                    <?php   }
                                                        }else{ ?>
                                                            <td style="padding: 10px !important;"> 
                                                                <a href="<?= base_url('app/show_detail_form/'.$data['id']) ?>" class='btn btn-sm btn-primary'><i class="fas fa-eye"></i></a>
                                                            </td>
                                                    <?php }
                                                    } ?>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-6"></div>
                                <div class="text-right col-6">
                                    <div class="table-responsive">
                                        <table class="table table-bordered text-center">
                                            <tr>
                                                <td>Diketahui</td>
                                                <td>Disetujui</td>
                                                <td>Dibuat</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:10px !important;">
                                                    <?php if($header['status'] == 1 && $header['kdiv'] == str_replace(' ','',$npk)){ ?>
                                                        <a class="btn btn-sm btn-success" href="<?= base_url('app/approve_kdiv/approve/'.$header['code_txn']) ?>">Approve</a>
                                                        <a class="btn btn-sm btn-danger" href="<?= base_url('app/approve_kdiv/reject/'.$header['code_txn']) ?>">Reject</a>
                                                    <?php }else if($header['status'] > 1){ ?>
                                                        <b><?= $header['kdiv_name'] ?></b><br>
                                                        <small class="text-muted">(Approve Generate By System)</small>
                                                    <?php } ?>
                                                </td>
                                                <td><b><?= $header['nama'] ?></b></td>  
                                                <td><b><?= $header['nama'] ?></b></td>
                                            </tr>
                                            <tr>
                                                <td>Div.Head</td>
                                                <td>Dept.Head</td>
                                                <td>Pemohon</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
						</div>
					</div>
				</div>
			</div>

            <div class="modal fade" id="modal-input-detail">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-body">
                            <div class="text-center">
                                <h3>FORM PERMINTAAN TRAINING</h3>
                                <span class="badge badge-primary" id="title"></span>
                            </div>
                            <hr width="70%">
                            <form action="<?= base_url('app/submit_form_permintaan_training/'.$code_txn) ?>" method="POST">
                                <div class="row mt-3">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for=""><b>Jenis Pelatihan</b></label>
                                            <input type="text" class="form-control" name="jenis_pelatihan" required>
                                            <input type="hidden" readonly id="id_form" name="id_form" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="form-group">
                                            <label for=""><b>Latar Belakang</b></label>
                                            <input type="text" class="form-control" name="latar_belakang" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="form-group">
                                            <label for=""><b>Tujuan Pelatihan</b></label>
                                            <input type="text" class="form-control" name="tujuan_pelatihan" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for=""><b>Materi</b></label>
                                            <input type="text" class="form-control" name="materi" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="">Peserta</label>
                                            <select name="peserta[]" style="width: 100% !important;" id="peserta" required class="form-control selectpicker select2" multiple>
                                                <?php foreach($list_user as $user){ ?>
                                                <option value="<?= $user['NPK'] ?>"><?= $user['NAME'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for=""><b>Tempat</b></label>
                                            <input type="text" class="form-control" required name="tempat">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for=""><b>Penyelenggara</b></label>
                                            <input type="text" class="form-control" required name="penyelenggara">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for=""><b>Instruktur</b></label>
                                            <input type="text" class="form-control" required name="instruktur">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for=""><b>Biaya</b></label>
                                            <input type="number" class="form-control" required name="biaya">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group text-right">
                                    <button class="btn btn-md btn-light text-dark" data-dismiss="modal">Cancel</button>
                                    <button class="btn btn-md btn-primary" type="submit">Submit</button>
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
    $('.btn-input-detail').click(function(){
        var id_form = $(this).attr('item-id');
        $('#id_form').val(id_form);

        $('#modal-input-detail').modal('show');
    });

    $("#peserta").select2({});
</script>

</body>
</html>