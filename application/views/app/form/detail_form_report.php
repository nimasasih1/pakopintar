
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
                        <a href="#">Form</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Detail Form</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Report</a>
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
                                </div>
                                <div class="col-12 text-center">
                                    <span class="badge badge-primary">DETAIL FORM</span>
                                </div>
                                <hr width="70%">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col">
                                            <img src="<?= base_url('assets/img/pako.png') ?>" style="max-height:50% !important;" class="img-fluid" alt="logo">
                                            <p>Jl. Gaya Motor Raya Sunter II, Jakarta-Indonesia. Telp 021-6511228, Fax 021-6507502 <br>
                                            JL. Surya Madya III Kav 1/35, Kawasan Industri Surya Cipta, Karawang Timur-Indonesia. Telp 0267- 440689, Fax 0267-440665</p>
                                        </div>
                                        <div class="col-6">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td>No. Dok</td>
                                                    <td>:</td>
                                                    <td>QF.02.TRN.09.02</td>
                                                </tr>
                                                <tr>
                                                    <td>Rev.</td>
                                                    <td>:</td>
                                                    <td>1</td>
                                                </tr>
                                                <tr>
                                                    <td>Tanggal</td>
                                                    <td>:</td>
                                                    <td><?= $detail['agenda'] ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Pemilik</td>
                                                    <td>:</td>
                                                    <td><?= $detail['unit_name'] ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Hal</td>
                                                    <td>:</td>
                                                    <td>1</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <hr width="90%">
                                <div class="col-12 text-center">
                                    <h3><b>FORM PERMINTAAN TRAINING</b></h3>
                                    <p>Jenis Pelatihan : <b><?= $detail['jenis_training'] ?></b></p>
                                </div>
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="padding:30px !important;" width="30%">Jenis Pelatihan</th>
                                                    <td width="70%"><?= $detail['jenis_pelatihan'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th style="padding:30px !important;" width="30%">Latar belakang diadakannya pelatihan</th>
                                                    <td width="70%"><?= $detail['latar_belakang'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th style="padding:30px !important;" width="30%">Tujuan Pelatihan</th>
                                                    <td width="70%"><?= $detail['tujuan'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th style="padding:30px !important;" width="30%">Materi</th>
                                                    <td width="70%"><?= $detail['materi'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th style="padding:30px !important;" width="30%">Peserta</th>
                                                    <td width="70%"><?= $detail['peserta'] ?></td>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <table class="table">
                                        <tr>
                                            <th width="10%">Waktu</th>
                                            <td width="1%">:</td>
                                            <td><?= $detail['agenda'] ?></td>
                                        </tr>
                                        <tr>
                                            <th width="10%">Tempat</th>
                                            <td width="1%">:</td>
                                            <td><?= $detail['tempat'] ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-12 mt-4">
                                    <table class="table">
                                        <tr>
                                            <th width="10%">Penyelenggara</th>
                                            <td width="1%">:</td>
                                            <td><?= $detail['penyelenggara'] ?></td>
                                        </tr>
                                        <tr>
                                            <th width="10%">Instruktur</th>
                                            <td width="1%">:</td>
                                            <td><?= $detail['instruktur'] ?></td>
                                        </tr>
                                        <tr>
                                            <th width="10%">Biaya</th>
                                            <td width="1%">:</td>
                                            <td>Rp. <?= number_format($detail['biaya'],0,',','.') ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <?php if( $detail['jenis_training'] === "INTERNAL"){ ?>
                                    <div class="col-6 mt-5">
                                        <table class="table table-bordered">
                                        <tr>
                                                <th width="1%">1.</th>
                                                <th class="text-right w-20">Pemohon:</th>
                                                <td><?= $detail['user'] ?> - Ka.Dept</td>
                                        </tr>
                                        <tr> <!-- DIV USER -->
                                                <th width="1%">2.</th>
                                                <th class="text-right w-20">Mengetahui:</th>
                                                <td><?= $detail['kdiv_user'] ?></td>
                                        </tr>
                                        <tr> <!-- DEPT HRD -->
                                                <th width="1%">3.</th>
                                                <th class="text-right w-20">Menyetujui:</th>
                                                <td><?= $detail['dept_hrd'] ?></td>
                                        </tr>
                                        </table>
                                    </div>
                                <?php }elseif($detail['jenis_training'] === "EXTERNAL"){ ?>
                                    <div class="col-6 mt-5">
                                    <table class="table table-bordered">
                                       <tr>
                                            <th width="1%">1.</th>
                                            <th class="text-right w-20">Pemohon:</th>
                                            <td><?= $detail['user'] ?> - Ka.Dept</td>
                                       </tr>
                                       <tr> <!-- DIV USER -->
                                                <th width="1%">2.</th>
                                                <th class="text-right w-20">Mengetahui:</th>
                                                <td><?= $detail['kdiv_user'] ?></td>
                                        </tr>
                                        <tr> <!-- DIC USER -->
                                                <th width="1%">3.</th>
                                                <th class="text-right w-20">Menyetujui:</th>
                                                <td><?= $detail['dic_user'] ?></td>
                                        </tr>
                                        <tr> <!-- DEPT HRD -->
                                                <th width="1%">4.</th>
                                                <th class="text-right w-20">Menyetujui:</th>
                                                <td><?= $detail['dept_hrd'] ?></td>
                                        </tr>
                                        <tr> <!-- DIC HRD -->
                                                <th width="1%">5.</th>
                                                <th class="text-right w-20">Menyetujui:</th>
                                                <td><?= $detail['dic_hrd'] ?></td>
                                        </tr>
                                    </table>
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