<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=RESUME DATA TRAINING-" . date('dmY') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>

<html>

<body>
     <h3><b>RESUME DATA TRAINING</b></h3>
     <!-- <h3>Periode : <? //= date('d F Y', strtotime($startdate)); 
                         ?></h3> -->
     <table border="1">
          <tr>
               <td>#</td>
               <td>TAHUN</td>
               <td>TANGGAL PELAKSANAAN</td>
               <td>NAMA TRAINING</td>
               <td>NPK</td>
               <td>PESERTA</td>
               <td>PLANT</td>
               <td>DEPARTMENT</td>
               <td>NILAI PRETEST</td>
               <td>NILAI POSTTEST</td>
               <td>LEVEL SKILL</td>
               <td>KETERANGAN</td>
          </tr>
          <?php $no = 1;
          foreach ($list_data as $key => $value): ?>
               <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $value['tahun'] ?></td>
                    <td><?= date('d F Y', strtotime($value['tgl_training'])) ?></td>
                    <td><?= $value['nama_training'] ?></td>
                    <td><?= $value['npk'] ?></td>
                    <td><?= $value['nama'] ?></td>
                    <td><?= $value['SUBAREA_NAME'] ?></td>
                    <td><?= $value['dept'] ?></td>
                    <td><?= $value['nilai_pretest'] ?></td>
                    <td><?= $value['nilai_posttest'] ?></td>
                    <td><?= $value['level_skill'] ?></td>
                    <td><?= $value['keterangan'] ?></td>
               </tr>
          <?php endforeach ?>

     </table>
</body>

</html>

<script>
     function closeWin() {
          myWindow.close();
     }
</script>