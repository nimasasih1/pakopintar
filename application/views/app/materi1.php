
<?php $this->load->view('app/base/header');  ?>

<link rel="stylesheet" href="//googleads.github.io/videojs-ima/node_modules/video.js/dist/video-js.min.css" />
    <link rel="stylesheet" href="//googleads.github.io/videojs-ima/node_modules/videojs-contrib-ads/dist/videojs.ads.css" />
    <link rel="stylesheet" href="//googleads.github.io/videojs-ima/dist/videojs.ima.css" />

<div class="main-panel">
<div style="height:10%;"></div>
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
			
			<h1 class="text-white">Materi : <?php echo $materi_view->nama_materi; ?></h1>

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="col-md-12 mb-3">
									
									<video id="video" controls autoplay style="width: 100%;" muted controlsList="nodownload">
									  <source src="<?= base_url();?>uploads/materi/<?= $materi_view->source; ?>" type="video/mp4">
									</video>
 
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

<script src="//googleads.github.io/videojs-ima/node_modules/video.js/dist/video.min.js"></script>
    <script src="//imasdk.googleapis.com/js/sdkloader/ima3.js"></script>
    <!-- <script src="//googleads.github.io/videojs-ima/node_modules/videojs-contrib-ads/dist/videojs.ads.min.js"></script> -->
    <script src="//googleads.github.io/videojs-ima/dist/videojs.ima.js"></script>

<script type="text/javascript">
	var video = document.getElementById('video');
	var supposedCurrentTime = 0;
	video.addEventListener('timeupdate', function() {
	  if (!video.seeking) {
			supposedCurrentTime = video.currentTime;
	  }
	});
	// prevent user from seeking
	


	video.addEventListener('seeking', function() {
	  // guard agains infinite recursion:
	  // user seeks, seeking is fired, currentTime is modified, seeking is fired, current time is modified, ....
	  var delta = video.currentTime - supposedCurrentTime;
	  if (Math.abs(delta) > 0.01) {
	  	console.log("Seeking is disabled");
	    video.currentTime = supposedCurrentTime;
	  }
	});
	// delete the following event handler if rewind is not required
	video.addEventListener('ended', function() {
	  // reset state in order to allow for rewind
		supposedCurrentTime = 0;
	});

	$('video').bind('contextmenu',function() { return false; });

	video.onended = function() {
	    window.location.href = '<?= base_url('app/materi1_finish') ?>';
	};
/*

if (document.getElementById("vid1")) {
  videojs("vid1").ready(function() {
    
    var myPlayer = this;

    //Set initial time to 0
    var currentTime = 0;
    
    //This example allows users to seek backwards but not forwards.
    //To disable all seeking replace the if statements from the next
    //two functions with myPlayer.currentTime(currentTime);

    myPlayer.on("seeking", function(event) {
      if (currentTime < myPlayer.currentTime()) {
        myPlayer.currentTime(currentTime);
      }
    });

    myPlayer.on("seeked", function(event) {
      if (currentTime < myPlayer.currentTime()) {
        myPlayer.currentTime(currentTime);
      }
    });

    setInterval(function() {
      if (!myPlayer.paused()) {
        currentTime = myPlayer.currentTime();
      }
    }, 1000);

  });
}


*/


</script>

</body>
</html>