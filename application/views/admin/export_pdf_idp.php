<?php   
  $content = "
    <!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
  <style type='text/css'>
    .header-result{
      background-color: #002060;
      color: white;
      font-weight: bold;
      text-align: center;
    }
    .header-result-bottom{
      background-color: #2F5497;
      color: white;
      text-align: center;
    }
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

  p{
    padding: 0px;margin: 0px;
    font-size: 12px;
  } 
  </style>
</head>
<body>
<table id='tableheader' style='width: 210px; border-collapse: collapse;'>
<tr>
      <td colspan='10' style='text-align: left; background-color: #002060; color: white;font-weight: bold;'>INDIVIDUAL DEVELOPMENT PLAN (IDP) PAKO GROUP</td>
    </tr>
    <tr><td colspan='10' style='text-align: left; background-color: #002060; color: yellow;font-weight: bold;'>Periode : </td></tr>
    <tr><td colspan='10' style='padding: 10px;'></td></tr>
    <tr><td colspan='10' style='text-align: left; background-color: #002060; color: white;font-weight: bold;x'>Identitas Karyawan : </td></tr>
    <tr>
      <td colspan='2' style='text-align: left; border-right: 0px;'>NPK</td>
      <td colspan='3'  style='text-align: left;border-left: 0px;'>: ".$data_emp->npk."</td>
      <td colspan='5' rowspan='10' style='text-align: left;vertical-align: bottom;'>*Pengajuan sudah disetujui oleh sistem sehingga tidak membutuhkan tanda tangan basah.</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;border:0px;'>NAMA</td>
      <td colspan='3'  style='text-align: left;border:0px;'>: ".$data_emp->name."</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;border:0px;'>TGL LAHIR / USIA</td>
      <td colspan='3'  style='text-align: left;border:0px;'>: ".$data_emp->tgl_lahir."</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;border:0px;'>TGL MASUK / MASA KERJA</td>
      <td colspan='3'  style='text-align: left;border:0px;'>: </td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;border:0px;'>KJ / SUB GOLONGAN</td>
      <td colspan='3'  style='text-align: left;border:0px;'>: ".$data_emp->subgol."</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;border:0px;'>POSISI</td>
      <td colspan='3'  style='text-align: left;border:0px;'>: ".$data_emp->posisi."</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;border:0px;'>DEPARTEMEN</td>
      <td colspan='3'  style='text-align: left;border:0px;'>: ".$data_emp->dept."</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;border:0px;'>DIVISI</td>
      <td colspan='3'  style='text-align: left;border:0px;'>: ".$data_emp->dept."</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;border:0px;'>PROYEKSI KARIR</td>
      <td colspan='3'  style='text-align: left;border:0px;'>: ".$data_emp->proyeksi_karir."</td>
    </tr>
    <tr>
      <td colspan='2' style='text-align: left;border:0px;'>PROMOSI TERAKHIR</td>
      <td colspan='3'  style='text-align: left;border:0px;'>: ".$data_emp->promosi_terakhir."</td>
    </tr>
    <tr><td colspan='10' style='padding: 10px;'></td></tr>
    <tr>
      <td rowspan='2' class='header-result' style='width: 5px;'>No</td>
      <td colspan='2' class='header-result' style='width: 50px;'>Review Competencies</td>
      <td colspan='4' class='header-result' style='width: 55px;'>Development Competencies</td>
      <td rowspan='2' class='header-result' style='width: 25px;'>Target Achievement</td>
      <td rowspan='2' class='header-result' style='width: 25px;'>Review</td>
      <td rowspan='2' class='header-result' style='width: 25px;'>Result</td>
    </tr>
    <tr>
      <td class='header-result' style='width: 25px;'>Strengths</td>
      <td class='header-result' style='width: 25px;'>Area of Development</td>
      <td class='header-result' colspan='3' style='width: 50px;'>Management Support / Self Activity</td>
      <td class='header-result' style='width: 25px;'>Time Frame</td>
    </tr>
    <tr>
      <td class='header-result-bottom' style='width: 5px;'></td>
      <td class='header-result-bottom' style='width: 25px;'>Kompetensi <b>teknis</b> yang telah memenuhi minimum requirement & menjadi kekuatan</td>
      <td class='header-result-bottom' style='width: 25px;'>Kompetensi <b>teknis</b> yang harus dikembangkan dalam periode 2 tahun berjalan</td>
      <td class='header-result-bottom' colspan='2' style='width: 30px;'>Metode Development yang dipilih, berdasarkan kompetensi <b>teknis</b> yang akan dikembangkan</td>
      <td class='header-result-bottom' style='width: 35px;'>Detail Aktivitas Development berdasarkan Metode yang dipilih</td>
      <td class='header-result-bottom' style='width: 35px;'>Periode waktu rencana pengembangan kompetensi <b>teknis</b> dalam jangka waktu 2 tahun</td>
      <td class='header-result-bottom' style='width: 25px;'>Detail target pengembangan kompetensi yang dapat diukur</td>
      <td class='header-result-bottom' style='width: 25px;'>Hasil pencapaian dari Development Activity</td>
      <td class='header-result-bottom' style='width: 25px;'>Hasil pencapaian dari Development Activity selama 2 tahun</td>
    </tr>
"; 
?>
<?php  
      if(count($data_fail)>0){
        $kode_competency_temp = "";
        $no = 1;
        $no_kecil = 1;
        foreach ($data_fail as $key => $value) {
          $rowspan = 0;
          if($kode_competency_temp==""){
            $kode_competency_temp = $value['area_of_development'];
            $rowspan = $value['rowspan'];
          }else{
            if($kode_competency_temp!=$value['area_of_development']){
              $rowspan = $value['rowspan'];
              $no++;
            }
          }
          // print_r($value);
          // echo "<br>";echo "<br>";

          $content.="<tr>";
          if($rowspan>=1){
            $no_kecil = 1;
            $content.="
              <td rowspan='".$rowspan."' style='width: 5px;'>".$no."</td>
              <td rowspan='".$rowspan."' style='width: 25px;word-wrap: break-word;''>
            ";
              if(isset($data_pass[($no-1)]['competency_name'])){
                $content.= $data_pass[($no-1)]['competency_name'];
              }
            $content.="</td><td rowspan='".$rowspan."' style='width: 25px;word-wrap: break-word;'>".$value['area_of_development_text']."</td>";
          }else{
            $no_kecil++;
          }
          $content.="
            <td style='font-weight: bold;width:5px;'>".$no_kecil."</td>
            <td style='width: 25px;word-wrap: break-word;'>".$value['metode_development'].$value['metode_development_others']."</td>
            <td style='width: 25px;word-wrap: break-word;'>".$value['detail_aktivitas_development']."</td>
            <td style='width: 25px;word-wrap: break-word;'>".$value['due_date']."</td>
            <td style='width: 25px;word-wrap: break-word;'>".$value['target_achievement']."</td>
            <td style='width: 25px;word-wrap: break-word;'>".$value['review']."</td>
            <td style='width: 25px;word-wrap: break-word;'>".$value['result']."</td></tr>
          ";
        }        
        if($no<count($data_pass)){
          for ($i=$no; $i < count($data_pass) ; $i++) { 
            $content.="
            <tr>
                <td style='width: 5px;'>".($i+1)."</td>
                <td style='width: 25px;word-wrap: break-word;'>".$data_pass[$i]['competency_name']."</td>
                <td style='width: 25px;'></td>
                <td style='width: 5px;'></td>
                <td style='width: 25px;'></td>
                <td style='width: 25px;'></td>
                <td style='width: 25px;'></td>
                <td style='width: 25px;'></td>
                <td style='width: 25px;'></td>
                <td style='width: 25px;'></td>
              </tr>
            ";            
          }
        }
      }
      else{
        if(count($data_pass)>0){
          $no1 = 1;
          foreach ($data_pass as $key => $value) {
            $content.="
            <tr>
              <td style='width: 5px;'>".$no1."</td>
              <td style='width: 25px;word-wrap: break-word;'>".$value['competency_name']."</td>
              <td style='width: 25px;'></td>
              <td style='width: 5px;'></td>
              <td style='width: 25px;'></td>
              <td style='width: 25px;'></td>
              <td style='width: 25px;'></td>
              <td style='width: 25px;'></td>
              <td style='width: 25px;'></td>
              <td style='width: 25px;'></td>
            </tr>
            ";
            $no1++;
          }
        }else{
          // echo "ga ada";
        }
      }
      $content.=" </table>
</body>
</html>";
    

  require 'html2pdf_v5.2-master/vendor/autoload.php';
  use Spipu\Html2Pdf\Html2Pdf;
  $html2pdf = new Html2Pdf('L','A4','fr', true, 'UTF-8', array(15, 15, 15, 15), false); 
  $html2pdf->writeHTML($content);
  $html2pdf->output("/form_idp.pdf","D");//download
?>