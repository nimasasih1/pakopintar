<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<style type="text/css">
	 /* Container holding the image and the text */
	.container {
	  position: relative;
	  text-align: center;
	  /*color: white;*/
	}

	/* Bottom left text */
	.bottom-left {
	  position: absolute;
	  bottom: 8px;
	  left: 16px;
	}

	/* Top left text */
	.top-left {
	  position: absolute;
	  top: 8px;
	  left: 16px;
	}

	/* Top right text */
	.top-right {
	  position: absolute;
	  top: 8px;
	  right: 16px;
	}

	/* Bottom right text */
	.bottom-right {
	  position: absolute;
	  bottom: 8px;
	  right: 16px;
	}

	/* Centered text */
	.centered-name {
	  font-size: 50px;
	  font-weight: bold;
	  color: #283E53;
	  padding-top: 480px;
	  font-family: 'century gothic';
	} .centered-class {
	  font-size: 35px;
	  font-weight: bold;
	  color: #283E53;
	  padding:0px;
	  margin: 0px;
	  padding-top: 25px;
	  font-family: 'century gothic';
	  
	} .centered-date {
	  color: darkgrey;
	  font-size: 25px;
	  padding-top: 20px;
	  margin: 0px;
	  font-family: 'century gothic';
	} 
</style>
<body>
	<a id="capture-button" download="Capture.png" class="btn btn-outline btn-block btn-info" style="display: none;">
		Download Captured Dashboard
	</a>
	<div class="container" id="sertif" style="background-image: url('<?=base_url()?>/assets/img/sertif.jpg');width: 1404px;height: 993px;background-repeat: no-repeat;">
	  	<div class="row">
	  		<div class="col-md-12">
	  			<p class="centered-name"><?=$sertifikat[0]['display_name']?></p>
	  		</div>
	  	</div>
	  	<div class="row">
	  		<div class="col-md-12">
	  			<p class="centered-class"><?=$sertifikat[0]['class_name']?></p>
	  		</div>
	  	</div>
	  	<div class="row">
	  		<div class="col-md-12">
	  			<p class="centered-date">
	  				<?=
	  					date("j",strtotime($sertifikat[0]['finish_date']))."&nbsp/&nbsp".
	  					date("F",strtotime($sertifikat[0]['finish_date']))."&nbsp/&nbsp".
	  					date("Y",strtotime($sertifikat[0]['finish_date']))
	  				?>		
	  			</p>
	  		</div>
	  	</div>
	</div>
</body>
<script src="<?= base_url() ?>assets/js/html2canvas.min.js"></script>
<script type="text/javascript">
	{
		const capture = document.querySelector('#sertif')
		html2canvas(capture)
			.then(canvas => {
				document.body.appendChild(canvas)
				canvas.style.display = 'none'
				return canvas
			})
			.then(canvas => {
				const image = canvas.toDataURL('image/png').replace('image/png', 'image/octet-stream')
				const a = document.createElement('a')
				a.setAttribute('download', 'sertifikat-pakopintar.png')
				a.setAttribute('href', image)
				a.click()
				canvas.remove()
			})
	}

	// const btn = document.querySelector('#capture-button')
	// btn.addEventListener('click', capture)
</script>
</html>