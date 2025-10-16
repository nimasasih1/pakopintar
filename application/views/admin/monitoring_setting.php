<?php
$roles_id      = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name     = $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>
<div class="main-panel">
     <div style="height:8%;"></div>
     <div class="bg-primary2 pt-4 pb-5">
          <div class="container text-white py-2">
               <div class="d-flex align-items-center">
                    <div class="mr-3">
                         <h1 class="mb-3 mt-3">MONITORING KELAS</h1>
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
                                   <h1 class="mt-0"><b>MONITORING CLASS TRAINING</b></h1>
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
                                             <th>Tahun </th>
                                             <th>Semester</th>
                                             <th class="text-center">Action</th>
                                        </tr>
                                   </thead>
                                   <tbody>
                                        <?php $no = 1;
                                        foreach ($monclass as $key => $value) : ?>
                                             <tr>
                                                  <td><span class="badge badge-primary"><?= //$no++;
                                                                                          $value['id_trainings'] ?></span></td>
                                                  <td><?= $value['kurikulum']; ?></td>
                                                  <td><?= $value['jenis_training'] ?></td>
                                                  <td><?= $value['sub_training']; ?></td>
                                                  <td><?= $value['nama_training']; ?></td>
                                                  <td><?= $value['sub_gol']; ?></td>
                                                  <td><?= $value['tahun']; ?></td>
                                                  <td><?php
                                                       if ($value['semester'] == 1) {
                                                            echo 'Semester 1';
                                                       } else {
                                                            echo 'Semester 2';
                                                       }
                                                       ?></td>
                                                  <td>
                                                       <button class="btn btn-danger btn-sm" onclick="deletedetail(<?= $value['id_trainings'] ?>);" title="Delete Detail"><i class="fas fa-trash"></i></button>
                                                       <?php if ($value['is_hold'] == 'locked') { ?>
                                                            <button class="btn btn-success btn-sm" onclick="unlock(<?= $value['id_trainings'] ?>);" title="Unlock Class"><i class="fas fa-unlock"></i></button>
                                                       <?php } else { ?>
                                                            <button class="btn btn-warning btn-sm" title="Locked Class"><i class="fas fa-lock"></i></button>
                                                       <?php }; ?>
                                                  </td>
                                             </tr>
                                        <?php endforeach; ?>
                                   </tbody>
                              </table>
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

          $("#add").click(function() {
               $("#add-tna").modal();
               $('.datepicker').datepicker();
               $('.select-modal').select2({
                    theme: "bootstrap",
               });
          });
     });

     function deletedetail(id) {
          console.log(id);
          Swal.fire({
               title: 'Are you sure?',
               text: "You won't be able to revert this!",
               icon: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#3085d6',
               cancelButtonColor: '#d33',
               confirmButtonText: 'Yes, delete it!'
          }).then((result) => {
               if (result.value) {
                    $.ajax({
                         url: "<?= base_url('admin/delete_detail/') ?>" + id,
                         type: "POST",
                         // data: {
                         //      id_publish: id
                         // },
                         success: function(data) {
                              console.log(data);
                              Swal.fire(
                                   'Deleted!',
                                   'Your file has been deleted.',
                                   'success'
                              ).then((result) => {
                                   location.reload();
                              });
                         }
                    });
               }
          });
     }

     function unlock(id) {
          console.log(id);
          Swal.fire({
               title: 'Are you sure?',
               text: "You want to unlock this class!",
               icon: 'warning',
               showCancelButton: true,
               confirmButtonColor: '#3085d6',
               cancelButtonColor: '#d33',
               confirmButtonText: 'Yes, unlock it!'
          }).then((result) => {
               if (result.value) {
                    $.ajax({
                         url: "<?= base_url('admin/unlock_class/') ?>" + id,
                         type: "POST",
                         data: {
                              setup_id: id
                         },
                         success: function(data) {
                              console.log(data);
                              Swal.fire(
                                   'Unlocked!',
                                   'Your class has been unlocked.',
                                   'success'
                              ).then((result) => {
                                   location.reload();
                              });
                         }
                    });
               }
          });
     }
</script>
</body>

</html>