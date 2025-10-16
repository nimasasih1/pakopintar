<?php
$roles_id      = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name     = $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>
<div class="main-panel">
     <div style="height:8%;"></div>

     <div class="panel-header bg-primary-gradient bg-class">
          <div class="page-inner py-5">
               <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row ">
                    <div>
                         <h2 class="text-light pb-2 fw-bold">MANDATORY CLASS TRAINING</h2>
                         <!-- <h1 class="mb-3 mt-3">MAPPING CLASS TRAINING </h1> -->
                    </div>
                    <div class="ml-md-auto py-2 py-md-0">
                         <a href="<?= base_url('admin/monitoring_agenda') ?>" class="btn btn-white btn-border btn-round mr-2">Monitoring</a>
                         <a href="<?= base_url('admin/tna_request'); ?>" class="btn btn-success btn-round">ADDITIONAL TRAINING</a>
                    </div>
               </div>
          </div>
     </div>

     <div class="container mt--5">
          <div class="page-inner mt--3">

               <div class="card">
                    <div class="card-body">

                         <div class="row mt-4">
                              <div class="col-md-8 mx-auto text-center">
                                   <h1 class="mt-0"><b>MAPPING CLASS TRAINING</b></h1>
                                   <h5 class="mt-0"><b>PAKO GROUP</b></h5>
                              </div>
                         </div>

                         <hr width="50%">
                         <div class="table-responsive">
                              <table id="basic-datatables" class="table table-striped">
                                   <thead class="text-center thead-light">
                                        <tr>
                                             <th>No</th>
                                             <th>Kurikulum</th>
                                             <th>Jenis Training</th>
                                             <th>Sub Training</th>
                                             <th>Nama Training</th>
                                             <th>Target </th>
                                             <th>User </th>
                                             <th>Semester</th>
                                             <!-- <th>Agenda</th> -->
                                             <th>Detail</th>
                                        </tr>
                                   </thead>
                                   <tbody>
                                        <?php $no = 1;
                                        foreach ($monclass as $key => $value) : ?>
                                             <?php if ($value['start_date'] == null) : ?>
                                                  <tr>
                                                       <td><span class="badge badge-primary"><?= $no++; ?></span></td>
                                                       <td><?= $value['kurikulum']; ?></td>
                                                       <td><?= $value['jenis_training'] ?></td>
                                                       <td class="text-center"><?= $value['sub_training']; ?></td>
                                                       <td class="text-center"><?= $value['nama_training']; ?></td>
                                                       <td class="text-center"><?= $value['sub_gol']; ?></td>
                                                       <td class="text-center"><?= $value['nama_user']; ?></td>
                                                       <td>
                                                            <?php
                                                            if ($value['semester'] == 1) {
                                                                 echo 'Semester 1';
                                                            } else {
                                                                 echo 'Semester 2';
                                                            }
                                                            ?>
                                                       </td>
                                                       <!-- <td>
                                                       <?php if (empty($value['start_date'])) {
                                                            echo 'Belum Ada Agenda';
                                                       } else {
                                                            echo date("j F Y", strtotime($value['start_date'])) . ' s/d ' . date("j F Y", strtotime($value['end_date']));
                                                       } ?>
                                                  </td> -->
                                                       <td>
                                                            <button class="btn btn-primary btn-sm" onclick="showdetail(<?= $value['id_trx_class'] ?>);" name="id_trx_class" title="Show Detail"><i class="fas fa-eye"></i></button>
                                                            <button class="btn btn-warning btn-sm" onclick="editdetail(<?= $value['id_trx_class'] ?>);" title="Edit Detail"><i class="fas fa-edit"></i></button>
                                                            <button class="btn btn-danger btn-sm" onclick="deletedetail(<?= $value['id_trx_class'] ?>);" title="Delete Detail"><i class="fas fa-trash"></i></button>
                                                       </td>
                                                  </tr>
                                             <?php endif; ?>
                                        <?php endforeach; ?>
                                   </tbody>
                              </table>
                         </div>
                    </div>
               </div>

               <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                         <div class="modal-content">
                              <form id="editForm" method="POST" action="<?= base_url('admin/update_training_details'); ?>">
                                   <div class="modal-header">
                                        <h5 class="modal-title" id="editModalLabel">Edit Training</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                             <span aria-hidden="true">&times;</span>
                                        </button>
                                   </div>
                                   <div class="modal-body">
                                        <input type="hidden" name="id_trx_class" id="edit-id_trx_class">
                                        <div class="row">
                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="edit-kurikulum">Kurikulum</label>
                                                       <input type="text" class="form-control" id="edit-kurikulum" name="kurikulum" readonly>
                                                       <input type="hidden" class="form-control" id="edit-npk" name="npk">
                                                  </div>
                                             </div>
                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="edit-jenis_training">Jenis Training</label>
                                                       <input type="text" class="form-control" id="edit-jenis_training" name="jenis_training" readonly>
                                                  </div>
                                             </div>
                                        </div>
                                        <div class="row">
                                             <div class="col-md-4">
                                                  <div class="form-group">
                                                       <label for="edit-sub_training">Sub Training</label>
                                                       <input type="text" class="form-control" id="edit-sub_training" name="sub_training" readonly>
                                                  </div>
                                             </div>
                                             <div class="col-md-8">
                                                  <div class="form-group">
                                                       <label for="edit-nama_training">Nama Training</label>
                                                       <input type="text" class="form-control" id="edit-nama_training" name="nama_training" readonly>
                                                  </div>
                                             </div>
                                        </div>
                                        <div class="row">
                                             <div class="col-md-3">
                                                  <div class="form-group">
                                                       <label for="edit-sub_gol">Target</label>
                                                       <input type="text" class="form-control" id="edit-sub_gol" name="sub_gol" readonly>
                                                  </div>
                                             </div>
                                             <div class="col-md-8">
                                                  <div class="form-group">
                                                       <label for="edit-nama_user">User</label>
                                                       <input type="text" class="form-control" id="edit-nama_user" name="nama_user" readonly>
                                                  </div>
                                             </div>
                                        </div>
                                        <div class="form-group">
                                             <label for="edit-semester">Semester</label>
                                             <input type="text" class="form-control" id="edit-semester" name="semester" readonly>
                                        </div>
                                        <div class="row">
                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="edit-start_date">Tanggal Mulai</label>
                                                       <input type="date" class="form-control" id="edit-start_date" name="start_date">
                                                  </div>
                                             </div>
                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="edit-end_date">Tanggal Akhir</label>
                                                       <input type="date" class="form-control" id="edit-end_date" name="end_date">
                                                  </div>
                                             </div>
                                        </div>
                                   </div>
                                   <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" id="saveChangesButton">Save changes</button>
                                   </div>
                              </form>
                         </div>
                    </div>
               </div>


               <div class="modal fade" id="detailmodal" tabindex="-1" role="dialog" aria-labelledby="detailmodal" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                         <div class="modal-content">
                              <form id="detailform" method="POST" action="update_training.php">
                                   <div class="modal-header">
                                        <h5 class="modal-title" id="detailmodal">Detail Trainings</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                             <span aria-hidden="true">&times;</span>
                                        </button>
                                   </div>
                                   <div class="modal-body">
                                        <div class="row">
                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="detail-kurikulum">Kurikulum</label>
                                                       <input type="text" class="form-control" id="detail-kurikulum" name="kurikulum" readonly>
                                                  </div>
                                             </div>
                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="detail-jenis_training">Jenis Training</label>
                                                       <input type="text" class="form-control" id="detail-jenis_training" name="jenis_training" readonly>
                                                  </div>
                                             </div>
                                        </div>
                                        <div class="row">
                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="detail-sub_training">Sub Training</label>
                                                       <input type="text" class="form-control" id="detail-sub_training" name="sub_training" readonly>
                                                  </div>
                                             </div>
                                             <div class="col-md-6">
                                                  <div class="form-group">
                                                       <label for="detail-nama_training">Nama Training</label>
                                                       <input type="text" class="form-control" id="detail-nama_training" name="nama_training" readonly>
                                                  </div>
                                             </div>
                                        </div>
                                        <div class="row">
                                             <div class="col-md-3">
                                                  <div class="form-group">
                                                       <label for="detail-sub_gol">Target</label>
                                                       <input type="text" class="form-control" id="detail-sub_gol" name="sub_gol" readonly>
                                                  </div>
                                             </div>
                                             <div class="col-md-9">
                                                  <div class="form-group">
                                                       <label for="detail-nama_user">User</label>
                                                       <input type="text" class="form-control" id="detail-nama_user" name="nama_user" readonly>
                                                  </div>
                                             </div>
                                        </div>
                                        <div class="form-group">
                                             <label for="detail-semester">Semester</label>
                                             <input type="text" class="form-control" id="detail-semester" name="semester" readonly>
                                        </div>
                                   </div>
                                   <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                   </div>
                              </form>
                         </div>
                    </div>
               </div>


          </div>
     </div>
</div>



<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
     $(document).ready(function() {
          $('#basic-datatables').DataTable({
               dom: 'Bfrtip',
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
          });
     });
</script>

<script>
     $(document).ready(function() {
          $("#add").click(function() {
               $("#add-tna").modal();
               $('.datepicker').datepicker();
               $('.select-modal').select2({
                    theme: "bootstrap",
               });
          });
     });
</script>

<script>
     function editdetail(id_trx_class) {
          $('#edit-id_trx_class').val('');
          $('#edit-kurikulum').text('');
          $('#edit-jenis_training').val('');
          $('#edit-sub_training').val('');
          $('#edit-nama_training').val('');
          $('#edit-sub_gol').val('');
          $('#edit-nama_user').val('');
          $('#edit-semester').val('');
          $('#edit-start_date').val('');
          $('#edit-end_date').val('');

          $.ajax({
               url: '<?= base_url('admin/get_training_details'); ?>',
               type: 'POST',
               dataType: 'JSON',
               data: {
                    id_trx_class: id_trx_class
               },
               success: function(response) {
                    console.log('ini respon', response);
                    $('#edit-id_trx_class').val(response.id_trx_class);
                    $('#edit-npk').val(response.npk);
                    $('#edit-kurikulum').val(response.kurikulum);
                    $('#edit-jenis_training').val(response.jenis_training);
                    $('#edit-sub_training').val(response.sub_training);
                    $('#edit-nama_training').val(response.nama_training);
                    $('#edit-sub_gol').val(response.sub_gol);
                    $('#edit-nama_user').val(response.nama_user);
                    $('#edit-semester').val(response.semester);
                    $('#edit-start_date').val(response.start_date);
                    $('#edit-end_date').val(response.end_date);

                    $('#editModal').modal('show');
               }
          });
     }
</script>


<script>
     function showdetail(id_trx_class) {
          $('#detail-kurikulum').text('');
          $('#detail-jenis_training').val('');
          $('#detail-sub_training').val('');
          $('#detail-nama_training').val('');
          $('#detail-sub_gol').val('');
          $('#detail-nama_user').val('');
          $('#detail-semester').val('');
          $('#detail-available_waktu').text('');

          $.ajax({
               url: '<?= base_url('admin/get_training_details'); ?>',
               type: 'POST',
               dataType: 'JSON',
               data: {
                    id_trx_class: id_trx_class
               },
               success: function(response) {
                    console.log(response);
                    $('#detail-kurikulum').val(response.kurikulum);
                    $('#detail-jenis_training').val(response.jenis_training);
                    $('#detail-sub_training').val(response.sub_training);
                    $('#detail-nama_training').val(response.nama_training);
                    $('#detail-sub_gol').val(response.sub_gol);
                    $('#detail-nama_user').val(response.nama_user);
                    $('#detail-semester').val(response.semester);
                    $('#detail-available_waktu').val(response.available_waktu);

                    $('#detailmodal').modal('show');
               }
          });
     }
</script>
</body>

</html>