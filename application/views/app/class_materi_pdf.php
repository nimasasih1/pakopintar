
<?php $this->load->view('app/base/header');  ?>
<?php  

	// echo "<pre>";
	// print_r($detail_materi);
	// echo "</pre>";
?>

<!-- <link rel="stylesheet" href="//googleads.github.io/videojs-ima/node_modules/video.js/dist/video-js.min.css" /> -->
    <!-- <link rel="stylesheet" href="//googleads.github.io/videojs-ima/node_modules/videojs-contrib-ads/dist/videojs.ads.css" /> -->
    <!-- <link rel="stylesheet" href="//googleads.github.io/videojs-ima/dist/videojs.ima.css" /> -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/') ?>pdf/css/bootstrap-pdf-viewer.css">
    <style type="text/css">
    	
    	#viewer {
	        margin: 0px;
	        /*width: 100px;*/
	      }
	    #viewer .navbar.navbar-static-top {
	    	display: none;
	    }

	    #page-view-1 {
	    	width: 100% !important;
	    }

	     /* #protector {
	        height: 100vh;
	        width: calc(100% - 20px);
	        position: absolute;
	        top: 0px;
	        left: 0px;
	        z-index: 9999999998;
	      }
*/
    </style>
<div class="main-panel">
<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">
			
			<h1 class="text-white">Materi : <?= $detail_materi->nama_materi; ?></h1>

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="col-md-12 mb-3">
									
									<!-- <video id="video" controls autoplay style="width: 100%;height: 70vh"  controlsList="nodownload">
									  <source src="<?= base_url();?>uploads/materi/<?= $detail_materi->source; ?>" type="video/mp4">
									</video> -->

									<div id="protector"></div>
									<!-- <div id="viewer" class="pdf-viewer" data-url="<?= base_url();?>uploads/materi/<?= $detail_materi->source; ?>"></div> -->
 										
 									<object style="width: 100%;height: 70vh" data="<?= base_url();?>uploads/materi/<?= $detail_materi->source; ?>#toolbar=0" id="pdfobj" toolbar="0" type="application/pdf" width="100%" height="800px"> 
									<p>It appears you don't have a PDF plugin for this browser.
									No biggie... you can <a href="<?= base_url();?>uploads/materi/<?= $detail_materi->source; ?>">click here to
									download the PDF file.</a></p>  
</object>

								</div>
							</div>

							
						</div>
					</div>
				</div>
			</div>

			
			
		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

	<!-- <script src="//googleads.github.io/videojs-ima/node_modules/video.js/dist/video.min.js"></script> -->
    <!-- <script src="//imasdk.googleapis.com/js/sdkloader/ima3.js"></script> -->
    <!-- <script src="//googleads.github.io/videojs-ima/node_modules/videojs-contrib-ads/dist/videojs.ads.min.js"></script> -->
    <!-- <script src="//googleads.github.io/videojs-ima/dist/videojs.ima.js"></script> -->

    <script src="<?= base_url('assets/vendor/') ?>pdf/lib/jquery-1.9.1.js"></script>
    <script src="<?= base_url('assets/vendor/') ?>pdf/lib/twitter-bootstrap/js/bootstrap.js"></script>
    <script src="<?= base_url('assets/vendor/') ?>pdf/lib/pdf.js"></script>
    <script src="<?= base_url('assets/vendor/') ?>pdf/js/bootstrap-pdf-viewer.js"></script>

<script type="text/javascript">
	
      $( document ).ready(function() {
		    console.log( "ready!" );
		});

      $('#pdfobj').on('scroll', function () {
	        alert('scrolling');
	    });

      $.ajax({

		    url : '<?= base_url('app/class_materi_finish/') . $detail_materi->enroll_id . '/' . $detail_materi->id_learning_class . '/' . $detail_materi->id ?>',
		    type : 'GET',
		    dataType:'json'
		});

	// video.onended = function() {
	//     window.location.href = '<?= base_url('app/class_materi_finish/') . $detail_materi->enroll_id . '/' . $detail_materi->id_learning_class . '/' . $detail_materi->id ?>';
	// };



</script>

</body>
</html>