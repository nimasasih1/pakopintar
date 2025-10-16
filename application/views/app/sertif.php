<?php  
	$content = "
		<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<style type='text/css'>
	 /* Container holding the image and the text */
	.container {
	  position: relative;
	  text-align: center;
	  /*color: white;*/
	}

	/* Centered text */
	.centered-name {
	  font-size: 40px;
	  font-weight: bold;
	  color: #283E53;
	  padding-top: 360px;
	} 
	.centered-class {
	  font-size: 25px;
	  font-weight: bold;
	  color: #283E53;
	  padding:0px;
	  margin: 0px;
	  padding-top: 10px;
	  
	} .centered-date {
	  color: darkgrey;
	  font-size: 20px;
	  padding-top: 25px;
	  margin: 0px;
	} 
</style>
<body>
	<div class='container' style='background-image: url('".base_url()."/assets/img/sertif.png');width: 1159px;height: 747px;background-repeat: no-repeat;'>
	  	<div class='row'>
	  		<div class='col-md-12'>
	  			<p class='centered-name'>".$sertifikat[0]['display_name']."</p>
	  		</div>
	  	</div>
	  	<div class='row'>
	  		<div class='col-md-12'>
	  			<p class='centered-class'>".$sertifikat[0]['class_name']."</p>
	  		</div>
	  	</div>
	  	<div class='row'>
	  		<div class='col-md-12'>
	  			<p class='centered-date'>
	  				".date('j',strtotime($sertifikat[0]['finish_date'])).'&nbsp/&nbsp'.
	  					date('F',strtotime($sertifikat[0]['finish_date'])).'&nbsp/&nbsp'.
	  					date('Y',strtotime($sertifikat[0]['finish_date']))."	
	  			</p>
	  		</div>
	  	</div>
	</div>
</body>
</html>
	";

	require 'html2pdf_v5.2-master/vendor/autoload.php';
  	use Spipu\Html2Pdf\Html2Pdf;
  	$html2pdf = new Html2Pdf('L','A4','fr', true, 'UTF-8', array(15, 15, 15, 15), false); 
  	$html2pdf->writeHTML($content);
  	$html2pdf->output("/sertifikat_pako_pintar.pdf","D");//download

?>