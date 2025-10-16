<?php $this->load->view('app/base/header');  ?>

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

    iframe{
        width: 100% !important;
        height: 80vh !important;
    }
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
			
			<h1 class="text-white">Materi : <?= $detail_materi->title; ?></h1>

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="col-md-12 text-center">
                                    <object data="your_url_to_pdf" type="application/pdf">
                                        <iframe src="<?= base_url().$detail_materi->src?>#toolbar=0"></iframe>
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
      $('#pdfobj').on('scroll', function () {
	        alert('scrolling');
	    });

</script>

</body>
</html>