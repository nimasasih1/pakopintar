<?php 
  // print_r($data_pass);
  if(isset($data_pass[0]['competency_name'])){
    // echo $data_pass[0]['competency_name'];
  }

  // echo count($data_fail)."<><>".count($data_pass);
?>
<!DOCTYPE html>
<html>
<head>
  <style type="text/css">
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
  <table id="tableheader" style="width: 100%;border-collapse: collapse;">
    <tr>
      <td colspan="10" style="text-align: left; background-color: #002060; color: white;font-weight: bold;">INDIVIDUAL DEVELOPMENT PLAN (IDP) PAKO GROUP</td>
    </tr>
    <tr><td colspan="10" style="text-align: left; background-color: #002060; color: yellow;font-weight: bold;">Periode : </td></tr>
    <tr><td colspan="10" style="padding: 10px;"></td></tr>
    <tr><td colspan="10" style="text-align: left; background-color: #002060; color: white;font-weight: bold;x">Identitas Karyawan : </td></tr>
    <tr>
      <td colspan="2" style="text-align: left; border-right: 0px;">NPK</td>
      <td colspan="2"  style="text-align: left;border-left: 0px;">: <?=$data_emp->npk?></td>
      <td colspan="6" rowspan="10" style="text-align: left;vertical-align: bottom;">*Pengajuan sudah disetujui oleh sistem sehingga tidak membutuhkan tanda tangan basah.</td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;border:0px;">NAMA</td>
      <td colspan="2"  style="text-align: left;border:0px;">: <?=$data_emp->name?></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;border:0px;">TGL LAHIR / USIA</td>
      <td colspan="2"  style="text-align: left;border:0px;">: <?=$data_emp->tgl_lahir?></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;border:0px;">TGL MASUK / MASA KERJA</td>
      <td colspan="2"  style="text-align: left;border:0px;">: </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;border:0px;">KJ / SUB GOLONGAN</td>
      <td colspan="2"  style="text-align: left;border:0px;">: <?=$data_emp->subgol?></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;border:0px;">POSISI</td>
      <td colspan="2"  style="text-align: left;border:0px;">: <?=$data_emp->posisi?></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;border:0px;">DEPARTEMEN</td>
      <td colspan="2"  style="text-align: left;border:0px;">: <?=$data_emp->dept?></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;border:0px;">DIVISI</td>
      <td colspan="2"  style="text-align: left;border:0px;">: <?=$data_emp->dept?></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;border:0px;">PROYEKSI KARIR</td>
      <td colspan="2"  style="text-align: left;border:0px;">: <?=$data_emp->proyeksi_karir?></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: left;border:0px;">PROMOSI TERAKHIR</td>
      <td colspan="2"  style="text-align: left;border:0px;">: <?=$data_emp->promosi_terakhir?></td>
    </tr>
    <tr><td colspan="10" style="padding: 10px;"></td></tr>
    <tr>
      <td rowspan="2" class="header-result">No</td>
      <td colspan="2" class="header-result">Review Competencies</td>
      <td colspan="4" class="header-result">Development Competencies</td>
      <td rowspan="2" class="header-result">Target Achievement</td>
      <td rowspan="2" class="header-result">Review</td>
      <td rowspan="2" class="header-result">Result</td>
    </tr>
    <tr>
      <td class="header-result">Strengths</td>
      <td class="header-result">Area of Development</td>
      <td class="header-result" colspan="3">Management Support / Self Activity</td>
      <td class="header-result">Time Frame</td>
    </tr>
    <tr>
      <td class="header-result-bottom"></td>
      <td class="header-result-bottom">Kompetensi <b>teknis</b> yang telah memenuhi minimum requirement & menjadi kekuatan</td>
      <td class="header-result-bottom">Kompetensi <b>teknis</b> yang harus dikembangkan dalam periode 2 tahun berjalan</td>
      <td class="header-result-bottom" colspan="2">Metode Development yang dipilih, berdasarkan kompetensi <b>teknis</b> yang akan dikembangkan</td>
      <td class="header-result-bottom">Detail Aktivitas Development berdasarkan Metode yang dipilih</td>
      <td class="header-result-bottom">Periode waktu rencana pengembangan kompetensi <b>teknis</b> dalam jangka waktu 2 tahun</td>
      <td class="header-result-bottom">Detail target pengembangan kompetensi yang dapat diukur</td>
      <td class="header-result-bottom">Hasil pencapaian dari Development Activity</td>
      <td class="header-result-bottom">Hasil pencapaian dari Development Activity selama 2 tahun</td>
    </tr>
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
    ?>
    <tr>
      <?php  
        if($rowspan>=1){
          $no_kecil = 1;
      ?>
      <td rowspan="<?=$rowspan?>"><?=$no?></td>
      <td rowspan="<?=$rowspan?>">
        <?php  
          if(isset($data_pass[($no-1)]['competency_name'])){
            echo $data_pass[($no-1)]['competency_name'];
          }
        ?>
      </td>
      <td rowspan="<?=$rowspan?>"><?=$value['area_of_development_text']?></td>
      <?php
        }else{
          $no_kecil++;
        }
      ?>
      <td style="font-weight: bold;"><?=$no_kecil?></td>
      <td><?=$value['metode_development'].$value['metode_development_others']?></td>
      <td><?=$value['detail_aktivitas_development']?></td>
      <td><?=$value['due_date']?></td>
      <td><?=$value['target_achievement']?></td>
      <td><?=$value['review']?></td>
      <td><?=$value['result']?></td>
    </tr>
    <?php    
        }
        if($no<count($data_pass)){
          for ($i=$no; $i < count($data_pass) ; $i++) { 
            ?>
              <tr>
                <td><?=$i+1?></td>
                <td><?=$data_pass[$i]['competency_name']?></td>
                <td></td><td></td><t\d></td><td></td><td></td><td></td><td></td><td></td>
              </tr>
            <?php
          }
        }

      }else{
        if(count($data_pass)>0){
          $no1 = 1;
          foreach ($data_pass as $key => $value) {
            ?>
            <tr>
              <td><?=$no1?></td>
              <td><?=$value['competency_name']?></td>
              <td></td><td></td><t\d></td><td></td><td></td><td></td><td></td><td></td>
            </tr>
            <?php
            $no1++;
          }
        }else{
          echo "ga ada";
        }
      }
    ?>
  </table>
</body>
</html>