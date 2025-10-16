<?php $this->load->view('admin/base/header');  ?>

<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}
	.td-link:hover {
		color: #000;
	}

    .card-active {
        border: 1px solid;
        padding: 10px;
        box-shadow: 15px 14px 12px 2px rgba(8,245,101,0.57);
            -webkit-box-shadow: 15px 14px 12px 2px rgba(8,245,101,0.57);
            -moz-box-shadow: 15px 14px 12px 2px rgba(8,245,101,0.57);
    }

    .card-disabled {
        border: 1px solid;
        padding: 10px;
        box-shadow: 15px 14px 12px 2px rgba(85,85,85,0.57);
            -webkit-box-shadow: 15px 14px 12px 2px rgba(85,85,85,0.57);
            -moz-box-shadow: 15px 14px 12px 2px rgba(85,85,85,0.57);
    }

    .btn-grey {
        background-color: grey;
    }    

    /* .shadow-active {
        border: 1px solid;
        padding: 10px;
        box-shadow: 5px 10px #90EE90;
    } */

</style>

<div class="main-panel">
    <div style="height:5%;"></div>
	<div class="bg-primary2 pt-5 pb-5">
		<div class="container d-flex justify-content-center text-white row">
            <div class="col-12 text-center">
				<h1 class="mb-3 mt-3">SETTING</h1>
            </div>
            <div class="col-12 text-center">
                <span class="badge bg-warning">Cut Off Pengajuan Permintaan Training</span>
            </div>
		</div>
	</div>

	<div class="container mt--4">
		<div class="page-inner mt--4">
			<div class="row">
				
				<div class="col-md-6 d-flex justify-content-center ">  
					<div class="card <?php if( $status == "PLANNED" ){echo "card-active";}else{echo "card-disabled";} ?>" style="width: 70%;">
                        <img src="<?php echo base_url() ?>assets/img/card/planned.jpg" style="" class="img-fluid card-img-top" alt="">
						<div class="card-body text-center">
                            <h3 class="<?php if( $status == "PLANNED" ){echo "text-success";} ?>">PLANNED</h3>
                            <div class="text-center d-flex justify-content-center">
                                <?php if( $status == "PLANNED" ){ ?>
                                <button class="btn btn-md btn-rounded btn-success" disabled>On Active</button>
                                <?php }else{ ?>
                                <button class="btn btn-md btn-rounded btn-grey" onClick="location.href='<?=base_url('admin/change_status_/PLANNED')?>'">Activated</button>
                                <?php } ?>
                            </div>
						</div>
					</div>
				</div>
				<div class="col-md-6 d-flex justify-content-center">
                    <div class="card <?php if( $status == "UNPLANNED" ){echo "card-active";}else{echo "card-disabled";} ?>" style="width: 70%; border:green;">
                        <img src="<?php echo base_url() ?>assets/img/card/cutoff.jpg" style="" class="img-fluid card-img-top" alt="">
                        <div class="card-body text-center">
                            <h3 class="<?php if( $status == "UNPLANNED" ){echo "text-success";} ?>">UNPLANNED</h3>
                            <div class="text-center d-flex justify-content-center">
                                <?php if( $status == "UNPLANNED" ){ ?>
                                <button class="btn btn-md btn-rounded btn-success" disabled>On Active</button>
                                <?php }else{ ?>
                                <button class="btn btn-md btn-rounded btn-grey" onClick="location.href='<?=base_url('admin/change_status_/UNPLANNED')?>'">Activated</button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>








</div>
	
	<!--   Core JS Files   -->
	<?php $this->load->view('admin/base/base_js');  ?>

	<script type="text/javascript">
		$(document).ready(function() {
			$('#basic-datatables').DataTable({
				"pageLength": 10
			});

			$('#multi-filter-select').DataTable( {
				"pageLength": 10,
				initComplete: function () {
					this.api().columns().every( function () {
						var column = this;
						var select = $('<select class="form-control"><option value=""></option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
								);

							column
							.search( val ? '^'+val+'$' : '', true, false )
							.draw();
						} );

						column.data().unique().sort().each( function ( d, j ) {
							select.append( '<option value="'+d+'">'+d+'</option>' )
						} );
					} );
				}
			});

			$('#add-row').DataTable({
				"pageLength": 8,
			});	

			$('#addRowModal').on('shown.bs.modal', function (e) {
			  	$('#addName').val('');
			  	$('#addName').focus();
			  	
			});

		});
	</script>

</body>
</html>