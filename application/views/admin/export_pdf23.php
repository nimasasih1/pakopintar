<?php 
    
  // echo "bos";echo $tanggal;
?>
<!DOCTYPE html>
<html>
<head>
  <style type="text/css">
    body {
      font-family: arial;
      font-size: 10px;
    }
  #tableheader table{
    border: 1px solid;
    border-collapse: collapse;
  }
  #tableheader tr{
    border: 1px solid;
    border-collapse: collapse;
  }
  #tableheader td{
    border: 1px solid;
    border-collapse: collapse;
    text-align: center;
    padding: 3px;
  }
    .tablebody table{
    border: 1px solid;
    border-collapse: collapse;
  }
  .tablebody tr{
    border: 1px solid;
    color: black;
    border-collapse: collapse;
  }
  .tablebody td{
    border: 1px solid;
    border-collapse: collapse;
    text-align: center;
  }

    .ttd table{
    border: 0px solid;
    border-collapse: collapse;
  }
  .ttd tr{
    border: 0px solid;
    border-collapse: collapse;
  }
  .ttd td{
    border: 0px solid;
    border-collapse: collapse;
  }

  .tdborder{
    border: 1px solid;
    padding: 5px;
  }

  p{
    padding: 0px;margin: 0px;
    font-size: 12px;
  } 
  </style>
</head>
<body>
  <!-- <?php print_r($data) ?> -->

  <table id="" style="width: 100%; border-collapse: collapse;">
    <tr><td colspan="30"></td></tr>
    <tr>
      <td rowspan="4" colspan="12" style="text-align: left;"><img src="<?=base_url()?>assets/img/logopako1.png" style="max-height: 45px;"></td>
      <td rowspan="4" colspan="12"></td>
      <td colspan="2" style="text-align: left;" class="tdborder"><b>Kode</b></td>
      <td colspan="4" style="text-align: left;" class="tdborder"> : QF.02.TRN.04.11</td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;" class="tdborder"><b>Rev. </b></td>
      <td colspan="4" style="text-align: left;" class="tdborder"> : 1</td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;" class="tdborder"><b>Tanggal</b></td>
      <td colspan="4" style="text-align: left;" class="tdborder"> : 2 Juli 2013</td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;" class="tdborder"><b>Pemilik</b></td>
      <td colspan="4" style="text-align: left;" class="tdborder"> : Dept.Training</td>
    </tr>
    <tr><td colspan="30" style=""></td></tr>
    <tr>
      <td rowspan="4" colspan="12" style="text-align: center;font-size: 20px;font-weight: bold;border-left: 1px solid;border-top: 1px solid;">Laporan Aktivitas Training</td>
      <td rowspan="4" colspan="12" style="border-top: 1px solid;"></td>
      <td colspan="2" style="text-align: left;border-top: 1px solid;" class=""></td>
      <td colspan="4" style="text-align: left;border-top: 1px solid;border-right: 1px solid" class=""></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: right;" class="tdborder"><b>Dibuat Oleh : </b></td>
      <td colspan="4" style="text-align: left;" class="tdborder"> <?=$data_header[0]['create_by']?></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: right;" class="tdborder"><b>Disetujui Oleh :</b></td>
      <td colspan="4" style="text-align: left;" class="tdborder"> Septhri Siringoringo</td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;" class=""></td>
      <td colspan="4" style="text-align: left;" class=""></td>
    </tr>
    <tr>
      <td colspan="4" class="tdborder"><b>Nama Training</b></td>
      <td colspan="14" class="tdborder"><?=$data_header[0]['nama_training']?></td>
      <td colspan="12" class="tdborder" style="text-align: center;">Instruktur :</td>
    </tr>
    <tr>
      <td colspan="4" class="tdborder"><b>Lokasi Training</b></td>
      <td colspan="14" class="tdborder"><?=$data_header[0]['lokasi']?></td>
      <td colspan="12" rowspan="3" class="tdborder" style="text-align: center;"><?=$data_header[0]['instruktur']?></td>
    </tr>
    <tr>
      <td colspan="4" class="tdborder"><b>Hari/Tanggal</b></td>
      <td colspan="14" class="tdborder"><?=$data_header[0]['tgl_training']?></td>
    </tr>
    <tr>
      <td colspan="4" class="tdborder"><b>Durasi Training</b></td>
      <td colspan="14" class="tdborder"><?=$data_header[0]['durasi_training']?></td>
    </tr>
    <tr><td colspan="30" style="" class="tdborder"></td></tr>
    <tr>
      <td colspan="6" class="tdborder">Tingkat Pemahaman Peserta</td>
      <td colspan="24" style="text-align: left;" class="tdborder"> : <?=$data_header[0]['tingkat_pemahaman']?></td>
    </tr>
    <tr>
      <td colspan="6" class="tdborder">Catatan</td>
      <td colspan="24" style="text-align: left;" class="tdborder"> : <?=$data_header[0]['catatan']?></td>
    </tr>
    <tr>
      <td colspan="30" class="tdborder">Detail Kepesertaan Training<br>Standar nilai minimal kelulusan : &ge; 75</td>
    </tr>
    <tr>
      <td class="tdborder" colspan="1" rowspan="2" style="font-weight: bold;text-align: center;">No</td>
      <td class="tdborder" colspan="7" rowspan="2" style="font-weight: bold;text-align: center;">NPK</td>
      <td class="tdborder" colspan="5" rowspan="2" style="font-weight: bold;text-align: center;">Nama</td>
      <td class="tdborder" colspan="5" rowspan="2" style="font-weight: bold;text-align: center;">Bagian</td>
      <td class="tdborder" colspan="2" style="font-weight: bold;text-align: center;">Nilai</td>
      <td class="tdborder" colspan="5" rowspan="2" style="font-weight: bold;text-align: center;">Level Skill</td>
      <td class="tdborder" colspan="5" rowspan="2" style="font-weight: bold;text-align: center;">Keterangan</td>
    </tr>
    <tr>
      <td class="tdborder" style="font-weight: bold;text-align: center;">Pretest</td>
      <td class="tdborder" style="font-weight: bold;text-align: center;">Posttest</td>
    </tr>
    <?php
      for($i=0;$i<count($data_employee);$i++){
    ?>
    <tr>
      <td class="tdborder" colspan="3" style="text-align: center;"><?=($i+1)?></td>
      <td class="tdborder" colspan="4" style="text-align: center;" ><?=$data_employee[$i]['npk']?></td>
      <td class="tdborder" colspan="6" style="text-align: center;" ><?=$data_employee[$i]['nama']?></td>
      <td class="tdborder" colspan="5" style="text-align: center;" ><?=$data_employee[$i]['dept']?></td>
      <td class="tdborder" colspan="1" style="text-align: center;" ><?=$data_employee[$i]['nilai_pretest']?></td>
      <td class="tdborder" colspan="1" style="text-align: center;" ><?=$data_employee[$i]['nilai_posttest']?></td>
      <td class="tdborder" colspan="5" style="text-align: center;" ><?=$data_employee[$i]['level_skill']?></td>
      <td class="tdborder" colspan="5" style="text-align: center;" ><?=$data_employee[$i]['keterangan']?></td>
    </tr>
    <?php
      } 
    ?>
    
    <tr>
      <td colspan="30" class="tdborder"><b>Dokumentasi Aktivitas Training</b></td>
    </tr>
    <?php
      if(count($data_dok) >0 and count($data_dok) <3){
    ?>
    <tr>
      <?php
       $colspan = 30 / count($data_dok);
        foreach ($data_dok as $key => $value) {
            echo "<td class='tdborder' colspan='".$colspan."' style='text-align:center;'><img src='".base_url()."/uploads/report_attachment/".$value['file']."' style='max-width: 300px;max-height: 300px;'></td>";
          }
      ?>

    </tr>
    <?php
      }else{
        $index=1;
        echo "<tr>";
        foreach ($data_dok as $key => $value) {
          echo "<td class='tdborder' colspan='10' style='text-align:center;'><img src='".base_url()."/uploads/report_attachment/".$value['file']."' style='max-width: 300px;max-height: 300px;'></td>";
          if($index==3){
            $index = 1;
            echo "</tr><tr>";
          }else{
            $index++;
          }
        }
        echo "<td colspan='".($index*10)."' class='tdborder'>";
      }
    ?>
    <tr>
      <td colspan="30" class=""></td>
    </tr>
    <tr>
      <td colspan="30" class=""><b>Standar Level Skill</b></td>
    </tr>
    <tr>
      <td colspan="2" class="tdborder" style="text-align: center;"><b>LEVEL</b></td>
      <td colspan="3" class="tdborder" style="text-align: center;"><b>VISUALISASI</b></td>
      <td colspan="21" class="tdborder" style="text-align: center;"><b>KETERANGAN</b></td>
      <td colspan="4" style="text-align: center;"><b></b></td>
    </tr>
    <tr>
      <td colspan="2" class="tdborder" style="text-align: center;"><b>0</b></td>
      <td colspan="3" class="tdborder" style="text-align: center;"><img src="<?=base_url()?>assets/img/icon_wip/0.PNG" style="max-width: 30px;max-width: 30px;"></td>
      <td colspan="11" class="tdborder"><b>Belum mampu menjalankan pekerjaan</b></td>
      <td colspan="10" class="tdborder">1. Karyawan baru <br>2. Belum mendapatkan training</td>
      <td colspan="4"><b></b></td>
    </tr>
    <tr>
      <td colspan="2" class="tdborder" style="text-align: center;"><b>1</b></td>
      <td colspan="3" class="tdborder" style="text-align: center;"><img src="<?=base_url()?>assets/img/icon_wip/1.PNG" style="max-width: 30px;max-width: 30px;"></td>
      <td colspan="11" class="tdborder"><b>Mampu bekerja sesuai standar, dengan pengawasan</b></td>
      <td colspan="10" class="tdborder">1. Sudah mendapatkan training inclass. (rata-rata nilai ≥70) <br>2. Mampu implementasi materi training. (praktek saat WS/ FS) <br>3. Dapat dibuktikan dengan laporan training. (DOJO/ SLC FS)</td>
      <td colspan="4"><b></b></td>
    </tr>
    <tr>
      <td colspan="2" class="tdborder" style="text-align: center;"><b>2</b></td>
      <td colspan="3" class="tdborder" style="text-align: center;"><img src="<?=base_url()?>assets/img/icon_wip/2.PNG" style="max-width: 30px;max-width: 30px;"></td>
      <td colspan="11" class="tdborder"><b>Mampu bekerja sesuai standar tanpa pengawasan <br>Mampu mengidentifikasi abnormality</b></td>
      <td colspan="10" class="tdborder">1. Proses/ hasil kerja telah sesuai standar. (urutan kerja & CT) <br>2. Proses/ hasil kerja dapat dibuktikan dengan evaluasi. (JO, F-WI, dll)</td>
      <td colspan="4" class="tdborder"><b> &#x25C0; Minimum Requirement Level untuk semua jenis pekerjaan.</b></td>
    </tr>
    <tr>
      <td colspan="2" class="tdborder" style="text-align: center;"><b>3</b></td>
      <td colspan="3" class="tdborder" style="text-align: center;"><img src="<?=base_url()?>assets/img/icon_wip/3.PNG" style="max-width: 30px;max-width: 30px;"></td>
      <td colspan="11" class="tdborder"><b>Mampu bekerja sesuai standar tanpa pengawasan <br>Mampu mengidentifikasi dan melakukan tindakan corrective pada abnormality</b></td>
      <td colspan="10" class="tdborder">1. Proses/ hasil perbaikan telah diakui pimpinan. (abnormality) <br>2. Proses/ hasil kerja dapat dibuktikan dengan lembar evaluasi skill.</td>
      <td colspan="4"><b></b></td>
    </tr>
    <tr>
      <td colspan="2" class="tdborder" style="text-align: center;"><b>4</b></td>
      <td colspan="3" class="tdborder" style="text-align: center;"><img src="<?=base_url()?>assets/img/icon_wip/4.PNG" style="max-width: 30px;max-width: 30px;"></td>
      <td colspan="11" class="tdborder"><b>Mampu bekerja sesuai standar tanpa pengawasan.  <br>Mampu mengidentifikasi dan melakukan tindakan corrective pada abnormality. <br> Mampu mengajar</b></td>
      <td colspan="10" class="tdborder">1. Mampu mengajar sebagai Instruktur sesuai kaidah TJI. <br>2. Proses/ hasil mengajar dapat dibuktikan dengan laporan training.</td>
      <td colspan="4"><b></b></td>
    </tr>
    <tr>
      <td colspan="30" class=""><i>*Laporan dibuat oleh sistem sehingga tidak membutuhkan tanda tangan</i></td>
    </tr>

    <!-- <tr>
      <td rowspan="16"></td>
      <td rowspan="7" colspan="30" class="tdborder">
        <table id="" style="width: 100%; border-collapse: collapse;">
          <tr>
            <td colspan="30"></td>
          </tr>
          <tr>
            <td colspan="18" rowspan="5" style="text-align: center;"><b>LAPORAN AKTIVITAS TRAINING</b></td>
            <td colspan="4" rowspan="5"></td>
            <td colspan="4"></td>
            <td colspan="4"></td>
          </tr>
          <tr>
            <td colspan="4" class="tdborder">Dibuat Oleh</td>
            <td colspan="4" class="tdborder"> : </td>
          </tr>
          <tr>
            <td colspan="4" class="tdborder">Disetujui Oleh</td>
            <td colspan="4" class="tdborder"> : </td>
          </tr>
        </table>
      </td>
      <td rowspan="16"></td>
    </tr> -->
    <!-- <tr><td colspan="32"></td></tr> -->
  </table>
</body>
</html>