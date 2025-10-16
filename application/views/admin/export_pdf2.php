<?php
$jenis_pelatihan = "<b> Internal</b>";
if ($data[0]['type_process'] == "EKSTERNAL") {
  $jenis_pelatihan = "<b> Eksternal</b>";
}

$materi = $data[0]['materi'];

$jenis_pelatihan1 = $data[0]['class_tipe'] . " - " . $data[0]['class_name'];

if ($data[0]['class_name'] == "lainnya") {
  $jenis_pelatihan1 = $data[0]['class_tipe'] . " - " . $data[0]['other_class'];
}

$dic_name = $data[0]['dic_name'];
$kdiv_name = $data[0]['kdiv_name'];
$kdept_name = $data[0]['kdept_name'];
$latar_belakang = $data[0]['latar_belakang'];
$tujuan_pelatihan = $data[0]['tujuan'];
$kdept_name = $data[0]['kdept_name'];
$lokasi = $data[0]['lokasi'];
$penyelenggara = $data[0]['penyelenggara'];
$trainer = $data[0]['trainer'];
$biaya = "Rp." . number_format($data[0]['biaya']);

$tanggal1 = date("F Y", strtotime($data[0]['creation_date']));

$tanggal = date("F Y", strtotime($data[0]['start_date'])) . " - " . date("F", strtotime($data[0]['end_date']));

if (
  date("Y", strtotime($data[0]['start_date'])) == date("Y", strtotime($data[0]['end_date'])) &&
  date("m", strtotime($data[0]['start_date'])) == date("m", strtotime($data[0]['end_date']))
) {
  // echo "1aaa";
  $tanggal = date("F Y", strtotime($data[0]['start_date']));
} else if (date("Y", strtotime($data[0]['start_date'])) == date("Y", strtotime($data[0]['end_date']))) {
  // echo "ss2";
  $tanggal = date("F", strtotime($data[0]['start_date'])) . " - " . date("F", strtotime($data[0]['end_date'])) . " " . date("Y", strtotime($data[0]['start_date']));
}
// echo "bos";echo $tanggal;

$content = "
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

  p{
    padding: 0px;margin: 0px;
    font-size: 12px;
  } 
  </style>
</head>
<body>
<table id='tableheader' style='width: 100%; border-collapse: collapse;'>
    <tr>
      <td rowspan='5' colspan='4' style='vertical-align: top;text-align: left;padding: 15px;width: 70%;'>
        <img src='" . base_url() . "assets/img/logopako1.png' style='max-height: 45px;'>
        <br>
        <p>Jl. Gaya Motor Raya Sunter II, Jakarta-Indonesia. Telp 021-6511228, Fax 021-6507502</p>
        <p>JL. Surya Madya III Kav 1/35, Kawasan Industri Surya Cipta, Karawang Timur-Indonesia. Telp 0267- 440689, Fax 0267-440665</p>
      </td>
      <td style='border-right: 0px;width: 10%; text-align: justify;'>No. Dok.</td>
      <td style='border-right: 0px;border-left: 0px;width: 2%;'> : </td>
      <td style='border-left: 0px;width: 18%;text-align: justify;'>QF.02.TRN.09.02</td>
    </tr>
    <tr>
      <td style='border-right: 0px;width: 10%;text-align: justify;'>Rev.</td>
      <td style='border-right: 0px;border-left: 0px;width: 2%;'> : </td>
      <td style='border-left: 0px;width: 18%;text-align: justify;'>1</td>
    </tr>
    <tr>
      <td style='border-right: 0px;width: 10%;text-align: justify;'>Tanggal</td>
      <td style='border-right: 0px;border-left: 0px;width: 2%;'> : </td>
      <td style='border-left: 0px;width: 18%;text-align: justify;'>" . $tanggal1 . "</td>
    </tr>
    <tr>
      <td style='border-right: 0px;width: 10%;text-align: justify;'>Pemilik</td>
      <td style='border-right: 0px;border-left: 0px;width: 2%;'> : </td>
      <td style='border-left: 0px;width: 18%;text-align: justify;'>Departemen Training</td>
    </tr>
    <tr>
      <td style='border-right: 0px;width: 10%;text-align: justify;'>Hal</td>
      <td style='border-right: 0px;border-left: 0px;width: 2%;'> : </td>
      <td style='border-left: 0px;width: 18%;text-align: justify;'>1</td>
    </tr>
    <tr>
      <td colspan='7' style='font-size: 20px;'><b>FORM PERMINTAAN PELATIHAN</b></td>
    </tr>
    <tr>
      <td colspan='7' style='text-align: center;'>Jenis Pelatihan : " . $jenis_pelatihan . "</td>
    </tr>
    <tr>
      <td colspan='7' style='padding: 15px;'>
        <table style='width: 100%;' class='tablebody'>
          <tr>
            <td style='width: 15%;'>Jenis Pelatihan</td>
            <td style='width: 85%; height: 50px;text-align: justify;'>" . $jenis_pelatihan1 . "</td>
          </tr>
          <tr>
            <td style='width: 15%;'>Latar belakang diadakannya pelatihan</td>
            <td style='width: 85%; height: 50px;text-align: justify;'>" . $latar_belakang . "</td>
          </tr>
          <tr>
            <td style='width: 15%;'>Tujuan Pelatihan</td>
            <td style='width: 85%; height: 50px;text-align: justify;'>" . $tujuan_pelatihan . "</td>
          </tr>
          <tr>
            <td style='width: 15%;'>Materi</td>
            <td style='width: 85%; height: 50px;text-align: justify;'>" . $materi . "</td>
          </tr>
          <tr>
            <td style='width: 15%;'>Peserta</td>
            <td style='width: 85%; height: 100px;text-align: justify;'>" . $peserta . "</td>
          </tr>
        </table>
        <br>
        <table style='width: 100%;'>
          <tr>
            <td style='width: 15%;text-align: left; border-right: 0px;'>Waktu</td>
            <td style='width: 5%;text-align: left; border-right: 0px;border-left: 0px;'> : </td>
            <td style='width: 80%;border-left: 0px;text-align: justify;'>" . $tanggal . "</td>
          </tr>
          <tr>
            <td style='width: 15%;text-align: left; border-right: 0px;'>Tempat</td>
            <td style='width: 5%;text-align: left; border-right: 0px;border-left: 0px;'> : </td>
            <td style='width: 80%;border-left: 0px;text-align: justify;'>" . $lokasi . "</td>
          </tr>
        </table>
        <br>
        <table id='tabledetail' style='width: 100%;'>
          <tr>
            <td style='width: 15%;text-align: left; border-right: 0px;'>Penyelenggara</td>
            <td style='width: 5%;text-align: left; border-right: 0px;border-left: 0px;'> : </td>
            <td style='width: 80%;border-left: 0px;text-align: justify;'>" . $penyelenggara . "</td>
          </tr>
          <tr>
            <td style='width: 15%;text-align: left; border-right: 0px;'>Instruktur</td>
            <td style='width: 5%;text-align: left; border-right: 0px;border-left: 0px;'> : </td>
            <td style='width: 80%;border-left: 0px;text-align: justify;'>" . $trainer . "</td>
          </tr>
          <tr>
            <td style='width: 15%;text-align: left; border-right: 0px;'>Biaya Training</td>
            <td style='width: 5%;text-align: left; border-right: 0px;border-left: 0px;'> : </td>
            <td style='width: 80%;border-left: 0px;text-align: justify;'>" . $biaya . "</td>
          </tr>
        </table>
        <br>
        <p style='text-align:right;'>Karawang, " . $tanggal1 . "</p>
        <table id='tablettd' style='width: 100%; border: 0px;'>";

if ($data[0]['type_process'] == "INTERNAL") {
  $content .= "
          <tr>
            <td> 1. </td><td style='width:10%;text-align:right;'>Pemohon : </td><td style='text-align:left;'>" . $kdept_name . " - Ka Dept</td>
          </tr>
          <tr>
            <td> 2. </td><td style='width:10%;text-align:right;padding-top:10px;'>Menyetujui : </td><td style='text-align:left;'>" . $kdiv_name . " - Ka. Div</td>
          </tr>
          <tr>
            <td> 3. </td><td style='width:10%;text-align:right;padding-top:10px;'>Menyetujui : </td><td style='text-align:left;'>SEPTHRI SIRINGORINGO - Ka. Dept. HRD</td>
          </tr>
          
          ";
} else {
  $content .= "
          <tr>
            <td> 1. </td><td style='width:10%;text-align:right;'>Pemohon : </td><td style='text-align:left;'>" . $kdept_name . " - DEPARTMENT HEAD</td>
          </tr>
          <tr>
            <td> 2. </td><td style='width:10%;text-align:right;padding-top:10px;'>Mengetahui : </td><td style='text-align:left;'>" . $kdiv_name . " - DIVISION HEAD</td>
          </tr>
          <tr>
            <td> 3. </td><td style='width:10%;text-align:right;padding-top:10px;'>Menyetujui : </td><td style='text-align:left;'>" . $dic_name . " - Direksi</td>
          </tr>
          <tr>
            <td> 4. </td><td style='width:10%;text-align:right;padding-top:10px;'>Menyetujui : </td><td style='text-align:left;'>SEPTHRI SIRINGORINGO - Ka. Dept. HRD</td>
          </tr>
          <tr>
            <td> 5. </td><td style='width:10%;text-align:right;padding-top:10px;'>Menyetujui : </td><td style='text-align:left;'>Davy Kurnia - Ka. Div. HRD</td>
          </tr>";
}
$content .= "
        </table>
      </td>
    </tr>
  </table>
  <br>
  <p>*Dokumen ini diterbitkan oleh sistem dan tidak membutuhkan tanda tangan</p>
</body>
</html>
  ";

// require 'html2pdf_v5.2-master/vendor/autoload.php';
// use Spipu\Html2Pdf\Html2Pdf;
// $html2pdf = new Html2Pdf('P','A3','fr', true, 'UTF-8', array(15, 15, 15, 15), false); 
// $html2pdf->writeHTML($content);
// $html2pdf->output("/form_tna.pdf","D");//download

echo $content;
?>

<script>
  window.print();
</script>