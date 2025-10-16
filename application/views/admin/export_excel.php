<?php
	$content = "
	<html>
  <style>
  .top-right {
    position: absolute;
    top: 16px;
    right: 16px;
  }    
  .bottom{
    margin-bottom: 10px; 
  }  
  .wrap-legend {
    position: fixed;
    margin-top: -20px;
    font-size: 14px;
    margin-left: -2.5em;

  }    
  .wrap-legend ul li:before {
      content: '■';
      font-size: 1.5rem; 
      padding-right: 10px;
  }
  .wrap-legend ul li.l1:before {
    color: #2ecc71;
  }
  .wrap-legend ul li.l2:before {
    color: #006df0;
  }
  .wrap-legend ul li.l3:before {
    color: #F79F1F;
  }
  .wrap-legend ul li.l4:before {
    color: #8395a7;
  }
  .wrap-legend ul li.l5:before {
    color: #833471;
  }  
  .wrap-legend ul li {
    float: left;
    list-style-type: none;
  }
  #detail_data table{
    border: 1px solid;
    border-collapse: collapse;
  }
  #detail_data tr{
    border: 1px solid;
    border-collapse: collapse;
  }
  #detail_data td{
    border: 1px solid;
    border-collapse: collapse;
    text-align: center;
  }
  #detail_process table{
    border: 1px solid;
    border-collapse: collapse;
  }
  #detail_process td{
    border: 1px solid;
    border-collapse: collapse;
    text-align: center;
  } 
  </style>
  <body style='width:100%;'>
  ";

 // $content.="<table style='width: 100%;border-collapse:collapse;'id='detail_data'>
 //      <thead>
 //        <tr>
 //          <td colspan='6' style='text-align: left;'><b>PT Inkoasku<br>Automotive Steel Wheel Rim Manufacturer</b></td>
 //          <td>Diperiksa & Disetujui</td>
 //          <td>Dibuat</td>
 //        </tr>
 //        <tr>
 //          <td colspan='6' style='padding: 10px;'><b>Ratio Consumption Listrik Inkoasku</b></td>
 //          <td rowspan='2' text-align='center'>Approved by System</td>
 //          <td rowspan='2' text-align='center'>Approved by System</td>
 //        </tr>
 //        <tr>
 //          <td colspan='6' style='height: 20px;'></td>
 //        </tr>
 //        <tr>
 //          <td colspan='6' style='text-align: left;'>Issue Date: ".$month." ".$year."</td>
 //          <td>Suparto</td>
 //          <td>Yulianto</td>
 //        </tr>
 //        <tr>
 //          <td colspan='6'></td>
 //          <td>Ka.Dept/Div</td>
 //          <td>Spv Mtc dan Utility</td>
 //        </tr>
 //        <tr>
 //          <td colspan='8' style='height: 20px;'></td>
 //        </tr>
 //      </thead>
 //      <tbody>
 //        <tr>
 //          <td colspan='7'>Gardu Listrik (Inkoasku)</td>
 //          <td style='background-color: lightgray;padding: 10px;'><b>Inkoasku</b></td>
 //        </tr>
 //        <tr>
 //          <td>Utility</td>
 //          <td>Reference</td>
 //          <td>Process</td>
 //          <td>Daya Listrik<br>KWH</td>
 //          <td>Rasio Beban Per Lini <br>(%)</td>
 //          <td>Persentase Pemakaian Utility</td>
 //          <td>Energi Utility</td>
 //          <td>Faktor Kali Pemakaian Daya Listrik<br>(% / Line)</td>
 //        </tr>
 //        <tr>
 //                        <td rowspan='27'>Listrik</td>
 //                        <td rowspan='27'>Cycle Time</td>
 //                        <td rowspan='3'>Rim + DC Welder #3 </td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_rim_dc_welder3)."</td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_rim_dc_welder3_percent,2)."%</td>
 //                        <td>Compressor  10%</td>
 //                        <td rowspan='3'>".number_format(((($matrix1[0]->uty_kompresor*0.1)+($matrix1[0]->uty_cooling_tower*0.3)+($matrix1[0]->uty_penerangan*0.2))/$matrix1[0]->lwbp_wbp)*100,2)."%</td>
 //                        <td rowspan='3'>".number_format((((($matrix1[0]->uty_kompresor*0.1)+($matrix1[0]->uty_cooling_tower*0.3)+($matrix1[0]->uty_penerangan*0.2))/$matrix1[0]->lwbp_wbp)*100)+$matrix1[0]->kwh_rim_dc_welder3_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Water Cool  30%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Penerangan  20%</td>
 //                      </tr>
 //                      <tr>
 //                        <td rowspan='3'>Rim - assy + FBW #2</td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_rim_assy_fbw2)."</td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_rim_assy_fbw2_percent,2)."%</td>
 //                        <td>Compressor  7.5%</td>
 //                        <td rowspan='3'>".number_format(((($matrix1[0]->uty_kompresor*0.075)+($matrix1[0]->uty_cooling_tower*0.1)+($matrix1[0]->uty_penerangan*0.125))/$matrix1[0]->lwbp_wbp)*100,2)."%</td>
 //                        <td rowspan='3'>".number_format((((($matrix1[0]->uty_kompresor*0.075)+($matrix1[0]->uty_cooling_tower*0.1)+($matrix1[0]->uty_penerangan*0.125))/$matrix1[0]->lwbp_wbp)*100)+$matrix1[0]->kwh_rim_assy_fbw2_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Water Cool  10%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Penerangan  12.5%</td>
 //                      </tr>
 //                      <tr>
 //                        <td rowspan='3'>Disc #2</td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_disc2)."</td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_disc2_percent,2)."%</td>
 //                        <td>Compressor  15%</td>
 //                        <td rowspan='3'>".number_format(((($matrix1[0]->uty_kompresor*0.15)+($matrix1[0]->uty_cooling_tower*0.5)+($matrix1[0]->uty_penerangan*0.15))/$matrix1[0]->lwbp_wbp)*100,2)."%</td>
 //                        <td rowspan='3'>".number_format((((($matrix1[0]->uty_kompresor*0.15)+($matrix1[0]->uty_cooling_tower*0.5)+($matrix1[0]->uty_penerangan*0.15))/$matrix1[0]->lwbp_wbp)*100)+$matrix1[0]->kwh_disc2_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Water Cool  50%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Penerangan  15%</td>
 //                      </tr>
 //                      <tr>
 //                        <td rowspan='3'>Disc #1</td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_disc1)."</td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_disc1_percent,2)."%</td>
 //                        <td>Compressor  5%</td>
 //                        <td rowspan='3'>".number_format(((($matrix1[0]->uty_kompresor*0.05)+($matrix1[0]->uty_cooling_tower*0)+($matrix1[0]->uty_penerangan*0.15))/$matrix1[0]->lwbp_wbp)*100,2)."%</td>
 //                        <td rowspan='3'>".number_format((((($matrix1[0]->uty_kompresor*0.05)+($matrix1[0]->uty_cooling_tower*0)+($matrix1[0]->uty_penerangan*0.15))/$matrix1[0]->lwbp_wbp)*100)+$matrix1[0]->kwh_disc1_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Water Cool  0%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Penerangan  15%</td>
 //                      </tr>
 //                      <tr>
 //                        <td rowspan='3'>Assembly #3</td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_rim_assy3)."</td>
 //                        <td rowspan='3'>".number_format($matrix1[0]->kwh_rim_assy3_percent,2)."%</td>
 //                        <td>Compressor  7.5%</td>
 //                        <td rowspan='3'>".number_format(((($matrix1[0]->uty_kompresor*0.075)+($matrix1[0]->uty_cooling_tower*0.1)+($matrix1[0]->uty_penerangan*0.075))/$matrix1[0]->lwbp_wbp)*100,2)."%</td>
 //                        <td rowspan='3'>".number_format((((($matrix1[0]->uty_kompresor*0.075)+($matrix1[0]->uty_cooling_tower*0.1)+($matrix1[0]->uty_penerangan*0.075))/$matrix1[0]->lwbp_wbp)*100)+$matrix1[0]->kwh_rim_assy3_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Water Cool  10%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Penerangan  7.5%</td>
 //                      </tr>
 //                      <tr>
 //                        <td rowspan='2'>Painting CED</td>
 //                        <td rowspan='2'>".number_format($matrix1[0]->kwh_painting_ced)."</td>
 //                        <td rowspan='2'>".number_format($matrix1[0]->kwh_painting_ced_percent,2)."%</td>
 //                        <td>Compressor  35%</td>
 //                        <td rowspan='2'>".number_format(((($matrix1[0]->uty_kompresor*0.35)+($matrix1[0]->uty_penerangan*0.15))/$matrix1[0]->lwbp_wbp)*100,2)."%</td>
 //                        <td rowspan='2'>".number_format((((($matrix1[0]->uty_kompresor*0.35)+($matrix1[0]->uty_penerangan*0.15))/$matrix1[0]->lwbp_wbp)*100)+$matrix1[0]->kwh_painting_ced_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Water Cool  15%</td>
 //                      </tr>
 //                      <tr>
 //                        <td rowspan='2'>Painting Top Coat</td>
 //                        <td rowspan='2'>".number_format($matrix1[0]->kwh_painting_tc)."</td>
 //                        <td rowspan='2'>".number_format($matrix1[0]->kwh_painting_tc_percent,2)."%</td>
 //                        <td>Compressor  20%</td>
 //                        <td rowspan='2'>".number_format(((($matrix1[0]->uty_kompresor*0.2)+($matrix1[0]->uty_penerangan*0.15))/$matrix1[0]->lwbp_wbp)*100,2)."%</td>
 //                        <td rowspan='2'>".number_format((((($matrix1[0]->uty_kompresor*0.2)+($matrix1[0]->uty_penerangan*0.15))/$matrix1[0]->lwbp_wbp)*100)+$matrix1[0]->kwh_painting_tc_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Water Cool  15%</td>
 //                      </tr>
 //                      <tr><td colspan='6'>Utility</td></tr>
 //                      <tr>
 //                        <td>1. Compressor</td>
 //                        <td>".number_format($matrix1[0]->uty_kompresor)."</td>
 //                        <td>".number_format($matrix1[0]->uty_kompresor_percent,2)."%</td>
 //                        <td rowspan='7' colspan='2'></td>
 //                        <td></td>
 //                      </tr>
 //                      <tr>
 //                        <td>2. Water Cool</td>
 //                        <td>".number_format($matrix1[0]->uty_cooling_tower)."</td>
 //                        <td>".number_format($matrix1[0]->uty_cooling_tower_percent,2)."%</td>
 //                        <td></td>
 //                      </tr>
 //                      <tr>
 //                        <td>3. Penerangan</td>
 //                        <td>".number_format($matrix1[0]->uty_penerangan)."</td>
 //                        <td>".number_format($matrix1[0]->uty_penerangan_percent,2)."%</td>
 //                        <td></td>
 //                      </tr>
 //                      <tr>
 //                        <td>4. Penerangan Jalan Umum</td>
 //                        <td>".number_format($matrix1[0]->uty_pju)."</td>
 //                        <td>".number_format($matrix1[0]->uty_pju_percent,2)."%</td>
 //                        <td>".number_format($matrix1[0]->uty_pju_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>5. HVAC Office</td>
 //                        <td>".number_format($matrix1[0]->uty_hvac)."</td>
 //                        <td>".number_format($matrix1[0]->uty_hvac_percent,2)."%</td>
 //                        <td>".number_format($matrix1[0]->uty_hvac_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Dieshop</td>
 //                        <td>".number_format($matrix1[0]->dieshop_percent)."</td>
 //                        <td>".number_format($matrix1[0]->dieshop_percent,2)."%</td>
 //                        <td>".number_format($matrix1[0]->dieshop_percent,2)."%</td>
 //                      </tr>
 //                      <tr>
 //                        <td>Total</td>
 //                        <td>".number_format($matrix1[0]->lwbp_wbp)."</td>
 //                        <td>100%</td>
 //                        <td>100%</td>
 //                      </tr>
 //      </tbody>
 //    </table>
 //    </body>
 //  </html>";

  $content.="Halo Yutuber";

	require 'html2pdf_v5.2-master/vendor/autoload.php';
	use Spipu\Html2Pdf\Html2Pdf;
	$html2pdf = new Html2Pdf('P','A3','fr', true, 'UTF-8', array(10, 10, 10, 10), false); 
	$html2pdf->writeHTML($content);
	$html2pdf->output("/matrix_utility.pdf","D");//download
	// ob_clean();
	// $html2pdf->output(base_url()."assets/matrix_utility.pdf","F");//preview
?>