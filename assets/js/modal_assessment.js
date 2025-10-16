



$(document).ready(function(){

	console.log('user_kerusakan.js loaded');


	
	$(".data-table").on("click", ".btn-details", function(){

	    $('#modal_kerusakan').modal('show');
	    $('.modal-cover').show();

	    $.ajax(
	        {
	            type:"POST",
	            url: window.location.origin + "/helpdesk/input/getKerusakanByID",
	            data:{ 
	            	id_kerusakan	: $(this).attr('id-kerusakan'),
				},
				dataType: 'json',	
	            success:function(response)
	            {

	            	var dt = response;

	            	// console.log(dt);

	            	$('#divisi').val('divisi_name');
	            	$('#departemen').val(dt.nama_dept);
	            	$('#user').val(dt.display_name);
	            	$('#attachment').val(dt.upload);
	            	$('#organisation').val(dt.organisation);
	            	$('#jenis').val(dt.type);

	            	$('#tgl').val(dt.request_date);
	            	$('#masalah').val(dt.keterangan);
	            	
	            	$('#ul_timeline').html('');
	            	$('#content_feedback').html('');

	            	if (dt.status != 5) {
	            		for (var i = 1; i <= dt.status; i++) {
	            			if (i == 1) {
	            				$('#ul_timeline').append(' <li class="timeline-item rounded ml-2 sp-3 "><h5 class="h6 mb-0">Pengajuan kerusakan </h5><span class="small text-blue">' + dt.request_date + '</span></li>')
	            			}
	            			if (i == 2) {
	            				$('#ul_timeline').append(' <li class="timeline-item rounded ml-2 sp-3 "><h5 class="h6 mb-0">Dalam penanganan IT ('+ dt.tech_name +') </h5><span class="small text-blue">' + dt.handeld_start_date + '</span></li>')
	            			}
	            			if (i == 3) {
	            				$('#ul_timeline').append(' <li class="timeline-item rounded ml-2 sp-3 "><h5 class="h6 mb-0">Selesai</h5><span class="small text-blue">' + dt.handeld_end_date + '</span></li>')
	            				$('#content_feedback').html('<h6><b>Feedback </b></h6>'+dt.feed_back+'</p>');
	            			}
	            		}
	            	}


	                $('.modal-cover').hide();
	                
	            }
	        }
    	);


	});
})