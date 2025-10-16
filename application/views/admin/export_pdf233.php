<?php
  $content="
  <!DOCTYPE html>
<html>
<head>
  <style type='text/css'>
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
    border: 0px solid;
    padding: 0px;
  }

  p{
    padding: 0px;margin: 0px;
    font-size: 12px;
  } 
  .tdborderlbt {
    border-left: 0px solid;
    border-bottom: 0px solid;
    border-top: 0px solid;
  }
  .tdborderl{
    border-left: 0px solid;
  }
  .tdborderr{
    border-right: 0px solid;
  }
  .tdborderlr{
    border-left: 0px solid;
    border-right: 0px solid;
  }
  .tdbordelrb{
    border-left: 0px solid;
    border-right: 0px solid;
    border-bottom: 0px solid;
  }
  .tdbordelrt{
    border-left: 0px solid;
    border-right: 0px solid;
    border-top: 0px solid;
  }
  .tdborderbrt{
    border-bottom: 0px solid;
    border-right: 0px solid;
    border-top: 0px solid;
  }
  .tdborderrt{
    border-right: 0px solid;
    border-top: 0px solid;
  }
  </style>
</head>
<body>
<table id='tableheader' style='width: 100%; border-collapse: collapse;'>
";
$content.="
    <tr>
      <td class='tdborder' rowspan='4' colspan='12' style='text-align: left;'><img src='".base_url()."assets/img/logopako1.png' style='max-height: 45px;'></td>
      <td class='tdborderlbt' rowspan='4' colspan='12'></td>
      <td class='tdborderl' colspan='2' style='text-align: left;' class=''><b>Kode</b></td>
      <td colspan='4' style='text-align: left;' class=''> : QF.02.TRN.04.11</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;' class='tdborderl'><b>Rev. </b></td>
      <td colspan='4' style='text-align: left;' class=''> : 1</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;' class='tdborderl'><b>Tanggal</b></td>
      <td colspan='4' style='text-align: left;' class=''> : 2 Juli 2013</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;' class='tdborderl'><b>Pemilik</b></td>
      <td colspan='4' style='text-align: left;' class=''> : Dept.Training</td>
    </tr>
    <tr><td colspan='30' class='tdborderlr'></td></tr>
    <tr>
      <td class='tdborderr' rowspan='4' colspan='12' style='text-align: center;font-size: 20px;font-weight: bold;'>Laporan Aktivitas Training</td>
      <td rowspan='4' colspan='12' style='' class='tdborderlr'></td>
      <td colspan='2' style='' class='tdborderlr'></td>
      <td colspan='4' style='' class='tdborderl'></td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: right;' class=''><b>Dibuat Oleh : </b></td>
      <td colspan='4' style='text-align: left;' class=''> ".$data_header[0]['create_by']."</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: right;' class=''><b>Disetujui Oleh :</b></td>
      <td colspan='4' style='text-align: left;' class=''> Septhri Siringoringo</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;' class='tdborderlr'></td>
      <td colspan='4' style='text-align: left;' class='tdborderl'></td>
    </tr>
    <tr>
      <td colspan='4' class='' style='text-align:left;'><b>Nama Training</b></td>
      <td colspan='14' class='' style='text-align:left;'>".$data_header[0]['nama_training']."</td>
      <td colspan='12' class='' style='text-align: center;'>Instruktur :</td>
    </tr>
    <tr>
      <td colspan='4' class='' style='text-align:left;'><b>Lokasi Training</b></td>
      <td colspan='14' class='' style='text-align:left;'>".$data_header[0]['lokasi']."</td>
      <td colspan='12' rowspan='3' class='' style='text-align: center;'>".$data_header[0]['instruktur']."</td>
    </tr>
    <tr>
      <td colspan='4' class='' style='text-align:left;'><b>Hari/Tanggal</b></td>
      <td colspan='14' class='' style='text-align:left;'>".$data_header[0]['tgl_training']."</td>
    </tr>
    <tr>
      <td colspan='4' class='' style='text-align:left;'><b>Durasi Training</b></td>
      <td colspan='14' class='' style='text-align:left;'>".$data_header[0]['durasi_training']."</td>
    </tr>
    <tr><td colspan='30' style='height:10px;' class=''></td></tr>
    <tr>
      <td colspan='6' class='tdborderr' style='text-align:left;'>Tingkat Pemahaman Peserta</td>
      <td colspan='24' style='text-align: left;' class='tdborderl'> : ".$data_header[0]['tingkat_pemahaman']."</td>
    </tr>
    <tr>
      <td colspan='6' class='tdborderr' style='text-align:left;'>Catatan</td>
      <td colspan='24' style='text-align: left;' class='tdborderl'> : ".$data_header[0]['catatan']."</td>
    </tr>
    <tr>
      <td colspan='30' class='' style='text-align:left;'>Detail Kepesertaan Training<br>Standar nilai minimal kelulusan : >= 75</td>
    </tr>
    <tr>
      <td class='' colspan='1' rowspan='2' style='font-weight: bold;text-align: center;'>No</td>
      <td class='' colspan='4' rowspan='2' style='font-weight: bold;text-align: center;'>NPK</td>
      <td class='' colspan='6' rowspan='2' style='font-weight: bold;text-align: center;'>Nama</td>
      <td class='' colspan='5' rowspan='2' style='font-weight: bold;text-align: center;'>Bagian</td>
      <td class='' colspan='4' style='font-weight: bold;text-align: center;'>Nilai</td>
      <td class='' colspan='5' rowspan='2' style='font-weight: bold;text-align: center;'>Level Skill</td>
      <td class='' colspan='5' rowspan='2' style='font-weight: bold;text-align: center;'>Keterangan</td>
    </tr>
    <tr>
      <td class='tdborderl' colspan='2' style='font-weight: bold;text-align: center;'>Pretest</td>
      <td class='' colspan='2' style='font-weight: bold;text-align: center;'>Posttest</td>
    </tr>
    ";
    for($i=0;$i<count($data_employee);$i++){
      $parts = str_split($data_employee[$i]['dept'], 30);
      $final = implode("<br>", $parts);
      // echo $final;
      $content.="
      <tr>
        <td class='' colspan='1' style='text-align: center;'>".($i+1)."</td>
        <td class='' colspan='4' style='text-align: center;'>".$data_employee[$i]['npk']."</td>
        <td class='' colspan='6' style='text-align: center;'>".$data_employee[$i]['nama']."</td>
        <td class='' colspan='5' style='text-align: center;'>".$final."</td>
        <td class='tdborderl' colspan='2' style='text-align: center;'>".$data_employee[$i]['nilai_pretest']."</td>
        <td class='' colspan='2' style='text-align: center;'>".$data_employee[$i]['nilai_posttest']."</td>
        <td class='' colspan='5' style='text-align: center;'>".$data_employee[$i]['level_skill']."</td>
        <td class='' colspan='5' style='text-align: center;'>".$data_employee[$i]['keterangan']."</td>
      </tr>
      ";
    }
    $content.="<tr><td colspan='30' class='tdbordelrt' style='text-align:left;'>Dokumentasi Aktivitas Training</td></tr>";

    $content.= "<tr>";
    if(count($data_dok) >0 and count($data_dok) <3){
      $colspan = 30 / count($data_dok);
      foreach ($data_dok as $key => $value) {
        $content.= "<td class='' colspan='".$colspan."' style='text-align:center;'><img src='".base_url()."/uploads/report_attachment/".$value['file']."' style='max-width: 300px;max-height: 300px;'></td>";
      }
    }else{
      $index=1;
      foreach ($data_dok as $key => $value){
        $content.= "<td class='' colspan='10' style='text-align:center;'><img src='".base_url()."/uploads/report_attachment/".$value['file']."' style='max-width: 300px;max-height: 300px;'></td>";
        if($index==3){
            $index = 1;
            $content.= "</tr><tr>";
          }else{
            $index++;
          }
      }
      
    }
    $content.= "</tr>";
    $content.="
    <tr>
      <td colspan='26' class='tdbordelrt' style='text-align:left;'>Standar Level Skill</td>
      <td colspan='4' class='tdborder'></td>
    </tr>";
    $content.="
    <tr>
      <td colspan='2' class='' style='text-align: center;'><b>LEVEL</b></td>
      <td colspan='3' class='' style='text-align: center;'><b>VISUALISASI</b></td>
      <td colspan='21' class='' style='text-align: center;'><b>KETERANGAN</b></td>
      <td colspan='4' rowspan='3' style='text-align: center;border-top:0px solid;border-right:0px solid;' class=''><b></b></td>
    </tr>
    <tr>
      <td colspan='2' class='' style='text-align: center;'><b>0</b></td>
      <td colspan='3' class='' style='text-align: center;'><img src='".base_url()."assets/img/icon_wip/0.PNG' style='max-width: 30px;max-width: 30px;'></td>
      <td colspan='11' class='' style='text-align:left;'><b>Belum mampu menjalankan pekerjaan</b></td>
      <td colspan='10' class='' style='text-align:left;'>1. Karyawan baru <br>2. Belum mendapatkan training</td>
    </tr>
    <tr>
      <td colspan='2' class='' style='text-align: center;'><b>1</b></td>
      <td colspan='3' class='' style='text-align: center;'><img src='".base_url()."assets/img/icon_wip/1.PNG' style='max-width: 30px;max-width: 30px;'></td>
      <td colspan='11' class='' style='text-align:left;'><b>Mampu bekerja sesuai standar, dengan pengawasan</b></td>
      <td colspan='10' class='' style='text-align:left;'>1. Sudah mendapatkan training inclass. (rata-rata nilai ≥70) <br>2. Mampu implementasi materi training. (praktek saat WS/ FS) <br>3. Dapat dibuktikan dengan laporan training. (DOJO/ SLC FS)</td>
    </tr>
    <tr>
      <td colspan='2' class='' style='text-align: center;'><b>2</b></td>
      <td colspan='3' class='' style='text-align: center;'><img src='".base_url()."assets/img/icon_wip/2.PNG' style='max-width: 30px;max-width: 30px;'></td>
      <td colspan='11' class='' style='text-align:left;'><b>Mampu bekerja sesuai standar tanpa pengawasan <br>Mampu mengidentifikasi abnormality</b></td>
      <td colspan='10' class='' style='text-align:left;'>1. Proses/ hasil kerja telah sesuai standar. (urutan kerja & CT) <br>2. Proses/ hasil kerja dapat dibuktikan dengan evaluasi. (JO, F-WI, dll)</td>
      <td colspan='4' class='' style='text-align:left;'><b> Minimum Requirement Level untuk semua jenis pekerjaan.</b></td>
    </tr>
    <tr>
      <td colspan='2' class='' style='text-align: center;'><b>3</b></td>
      <td colspan='3' class='' style='text-align: center;'><img src='".base_url()."assets/img/icon_wip/3.PNG' style='max-width: 30px;max-width: 30px;'></td>
      <td colspan='11' class='' style='text-align:left;'><b>Mampu bekerja sesuai standar tanpa pengawasan <br>Mampu mengidentifikasi dan melakukan tindakan corrective pada abnormality</b></td>
      <td colspan='10' class='' style='text-align:left;'>1. Proses/ hasil perbaikan telah diakui pimpinan. (abnormality) <br>2. Proses/ hasil kerja dapat dibuktikan dengan lembar evaluasi skill.</td>
      <td colspan='4' rowspan='2' class='tdborder'><b></b></td>
    </tr>
    <tr>
      <td colspan='2' class='' style='text-align: center;'><b>4</b></td>
      <td colspan='3' class='' style='text-align: center;'><img src='".base_url()."assets/img/icon_wip/4.PNG' style='max-width: 30px;max-width: 30px;'></td>
      <td colspan='11' class='' style='text-align:left;'><b>Mampu bekerja sesuai standar tanpa pengawasan.  <br>Mampu mengidentifikasi dan melakukan tindakan corrective pada abnormality. <br> Mampu mengajar</b></td>
      <td colspan='10' class='' style='text-align:left;'>1. Mampu mengajar sebagai Instruktur sesuai kaidah TJI. <br>2. Proses/ hasil mengajar dapat dibuktikan dengan laporan training.</td>
    </tr>
    <tr>
      <td colspan='30' class='tdbordelrb' style='text-align:left;'><i>*Laporan dibuat oleh sistem sehingga tidak membutuhkan tanda tangan</i></td>
    </tr>
    ";
    $content.="
    </table>
  </body>
</html>
  ";
  // require 'html2pdf_v5.2-master/vendor/autoload.php';
  // use Spipu\Html2Pdf\Html2Pdf;
  // $html2pdf = new Html2Pdf('P','A2','fr', true, 'UTF-8', array(15, 15, 15, 15), false); 
  // $html2pdf->writeHTML($content);
  // $html2pdf->output("/report_tna.pdf","D");//download
  echo $content;
?>

<script>
  window.print();
</script>