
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
				<div class="col-md-12">
					<div class="card" style="border-radius:15px !important;">
						<div class="card-body">
							<div class="row">
                                <div class="col-12 text-center">
                                    <h1>PAKO GROUP</h1>
                                </div>
                                <div class="col-12 text-center">
                                    <span class="badge badge-primary">MONITORING FORM</span>
                                </div>
                                <hr width="70%">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-hover text-center table-striped" id="table">
                                            <thead class="bg-primary text-white">
                                                <tr>
                                                    <th>NO</th>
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
                                                    <td><?= $data['jenis_training'] ?></td>
                                                    <td><?= $data['jml_training'] ?></td>
                                                    <td><?= $data['jml_peserta'] ?> Peserta</td>
                                                    <td><?= $data['tgl'] ?></td>
                                                    <td><span class="badge badge-warning"><?= $data['status_'] ?></span></td>
                                                    <td><button class="btn btn-sm btn-primary btn-icon" onClick="location.href='<?= base_url('app/detail_form/'.$data['code_txn']) ?>'"><i class="fas fa-eye"></i></button></td>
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
                        </div>
                    </div>
                </div>
            </div>

		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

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
</script>

</body>
</html>