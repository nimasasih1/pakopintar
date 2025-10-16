<?php $this->load->view('app/base/header');  ?>

<style>
     .td-link {
          font-weight: bold;
          color: #0b0b0b;
     }

     .td-link:hover {
          color: #000;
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
                              <a href="#">Developmet - Program</a>
                         </li>
                         <li class="separator">
                              <i class="flaticon-right-arrow"></i>
                         </li>
                         <li class="nav-item">
                              <a href="#">Laporan Hasil</a>
                         </li>
                    </ul>
               </div>
               <div class="row">

                    <div class="col-md-12">
                         <div class="card">
                              <form method="GET">
                                   <div class="card-header">
                                        <div class="row">

                                             <div class="col-lg-2">
                                                  <div class="form-group">

                                                       <label>Year</label>
                                                       <div class="input-group">
                                                            <select class="form-control select" name="opt_tahun">
                                                                 <option selected disabled value="">-</option>
                                                                 <?php $year = date('Y');
                                                                 for ($i = 2020; $i <= $year; $i++) : ?>
                                                                      <option value="<?= $i; ?>" <?php if ($tahun == $i) {
                                                                                                         echo 'selected';
                                                                                                    } ?>><?= $i; ?></option>
                                                                 <?php endfor ?>
                                                            </select>
                                                       </div>
                                                  </div>
                                             </div>

                                             <div class="col-md-4">
                                                  <div class="form-group">
                                                       <label>Semester</label>
                                                       <div class="input-group">
                                                            <select class="form-control select" name="opt_plant">
                                                                 <option selected value="">-</option>
                                                                 <option select value="">SEMESTER 1</option>
                                                                 <option select value="">SEMESTER 2</option>
                                                                 <!-- <?php foreach ($list_plant as $key => $value) { ?>
                                                                      <option value="<?= $value['SUBAREA_NAME'] ?>" <?= $plant == $value['SUBAREA_NAME'] ? 'selected' : null ?>><?= $value['AREA'] . ' - (' . $value['SUBAREA_NAME'] . ')' ?></option>
                                                                 <?php } ?> -->
                                                            </select>
                                                       </div>
                                                  </div>
                                             </div>

                                             <!-- <div class="col-md-4">
                                                  <div class="form-group">
                                                       <label>Class <span class="text-danger">*</span></label>
                                                       <div class="input-group">
                                                            <select class="form-control select" name="opt_training">
                                                                 <option selected value="">-</option>
                                                                 <?php foreach ($list_category as $key => $value) { ?>
                                                                      <option value="<?= $value['id'] ?>" <?php if ($training == $value['id']) {
                                                                                                                   echo 'selected';
                                                                                                              } ?>><?= $value['class_name'] ?></option>
                                                                 <?php } ?>
                                                            </select>
                                                       </div>
                                                  </div>
                                             </div> -->

                                             <div class="col-md-2">
                                                  <div class="form-group">
                                                       <div class="input-group mt-4">
                                                            <button type="submit" class="btn btn-rounded btn-primary">Show</button>
                                                       </div>
                                                  </div>
                                             </div>

                                        </div>
                                   </div>
                                   <?php echo form_close(); ?>

                              </form>
                              <div class="card-body">
                                   <label></label>
                                   <div class="table-responsive">
                                        <table id="basic-datatables" class="table table-striped">
                                             <thead class="thead-light">
                                                  <tr>
                                                       <th class="font-weight-bold">KURIKULUM</th>
                                                       <th class="font-weight-bold">JENIS TRAINING</th>
                                                       <th class="font-weight-bold">SUB TRAINING</th>
                                                       <th class="font-weight-bold">NAMA TRAINING</th>
                                                       <th class="font-weight-bold">AVAIBLE (WAKTU)</th>
                                                       <th class="font-weight-bold text-center">PENYELESAIAN STATUS</th>
                                                       <th class="font-weight-bold">NILAI KNOWLEDGE</th>
                                                       <th class="font-weight-bold">NILAI SKILL(PROJECT)</th>
                                                       <th class="font-weight-bold">NILAI ATTITUDE</th>
                                                       <th class="font-weight-bold">KETERANGAN</th>
                                                       <!-- <th class="font-weight-bold">MATERI STEPS</th> -->
                                                       <!-- <th class="font-weight-bold text-center">FEEDBACK</th> -->
                                                       <!-- <th class="font-weight-bold">DATE ENROLL</th> -->
                                                  </tr>
                                             </thead>
                                             <tbody>
                                                  <?php $no = 1;
                                                  foreach ($list_nilai as $val) : ?>
                                                       <tr>
                                                            <td><span class="badge badge-primary"><?= $no++; ?></span></td>
                                                            <!-- <td><?= $val['npk'] ?></td> -->
                                                            <!-- <td><?= $val['nama'] ?></td> -->
                                                            <!-- <td><?= $val['plant'] ?></td>  -->
                                                            <td><?= $val['nama_dept'] ?></td>
                                                            <td><?= $val['class_name'] ?></td>
                                                            <td class="text-center"><?= isset($val['nilai_pretest']) ? '<i class="fas fa-star" style="color:yellow;"></i><br>' . $val['nilai_pretest'] : null ?></td>
                                                            <td class="text-center"><?= isset($val['nilai_posttest']) ? '<i class="fas fa-star" style="color:yellow;"></i><br>' . $val['nilai_posttest'] : null ?></td>
                                                            <td class="text-center"><?= isset($val['nilai_assignment']) ? '<i class="fas fa-star" style="color:yellow;"></i><br>' . $val['nilai_assignment'] : null ?></td>
                                                            <td class="text-center"><?= $val['progress_materi'] ?></td>
                                                            <td class="text-center"><span class="badge <?= $val['enroll_status'] == 'SELESAI' ? 'badge-success' : 'badge-warning' ?>""><?= $val['enroll_status'] ?></span></td>
												<td class=" text-center"><?= isset($val['score_feedback']) ? '<i class="fas fa-star" style="color:yellow;"></i><br>' . $val['score_feedback'] : null ?></td>
                                                            <td><?= $val['enroll_time'] ?></td>
                                                       </tr>
                                                  <?php endforeach ?>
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


</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
     $(document).ready(function() {
          $('#basic-datatables').DataTable({
               dom: 'Bfrtip',
               buttons: {
                    buttons: [{
                              extend: 'copy',
                              className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                         },
                         {
                              extend: 'excel',
                              className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                         },
                         {
                              extend: 'pdf',
                              className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                         },
                         {
                              extend: 'print',
                              className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                         },
                         {
                              extend: 'csv',
                              className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                         }
                    ]
               }
          });

          // $('#multi-filter-select').DataTable({
          // 	"pageLength": 5,
          // 	initComplete: function() {
          // 		this.api().columns().every(function() {
          // 			var column = this;
          // 			var select = $('<select class="form-control"><option value=""></option></select>')
          // 				.appendTo($(column.footer()).empty())
          // 				.on('change', function() {
          // 					var val = $.fn.dataTable.util.escapeRegex(
          // 						$(this).val()
          // 					);

          // 					column
          // 						.search(val ? '^' + val + '$' : '', true, false)
          // 						.draw();
          // 				});

          // 			column.data().unique().sort().each(function(d, j) {
          // 				select.append('<option value="' + d + '">' + d + '</option>')
          // 			});
          // 		});
          // 	}
          // });

          $('#add-row').DataTable({
               "pageLength": 5,
          });

          $('.datepicker').datetimepicker({
               format: 'YYYY-MM-DD',
          });

          $('.select').select2({
               theme: 'bootstrap'
          });

     });
</script>

</body>

</html>