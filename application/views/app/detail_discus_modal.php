<style>
.timeline-with-icons {
  border-left: 1px solid hsl(0, 0%, 90%);
  position: relative;
  list-style: none;
}

.timeline-with-icons .timeline-item {
  position: relative;
}

.timeline-with-icons .timeline-item:after {
  position: absolute;
  display: block;
  top: 0;
}

.timeline-with-icons .timeline-icon {
  position: absolute;
  left: -48px;
  background-color: hsl(217, 88.2%, 90%);
  color: hsl(217, 88.8%, 35.1%);
  border-radius: 50%;
  height: 31px;
  width: 31px;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>

<!-- Section: Timeline -->
<section class="py-2">
  <div class="bg-primary text-white" style="border-radius: 10px;">
    <table>
      <tr>
        <td>
          <img class="avatar-img rounded-circle" style="width: 30px !important; height: 30px;" src="http://<?=$_SERVER['HTTP_HOST']?>/foto_karyawan/<?=$header['npk']?>.png" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';">
          <!-- <img class="avatar-img rounded-circle" style="width: 30px !important; height: 40px;" src="http://<?=$_SERVER['HTTP_HOST']?>/foto_karyawan/220163.png" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';"> -->
        </td>
        <td>
          <table>
            <tr>
              <td>
                <small><b><?=$header['name']?></b></small>
              </td>
            </tr>
            <tr classs="mt-2">
              <td>
                <small class="text-white"><?= $header['create_date'] ?></small>
              </td>
            </tr>
            <tr>
              <td>
                <span class="badge badge-success"><?= $header['topic'] ?></span>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
    <div class="ml-4 mt-3">
      <p>"<?=$header['discus']?>"</p>
    </div>
  </div>
  <hr>

  <ul class="timeline-with-icons">

    <?php foreach($list_reply as $list){ ?>
    <li class="timeline-item mb-5">
      <span class="timeline-icon">
        <i class="fas fa-arrow-circle-right text-primary fa-sm fa-fw"></i>
      </span>
      <small class="fw-bold"><?=$list['name'].' '.$list['status']?></small>
      <p class="text-muted mb-2 fw-bold"><?=$list['create_date']?></p>
      <p class="text-muted">
        "<?= $list['comment'] ?>"
      </p>
    </li>
    <?php } ?>

  </ul>
</section>
<!-- Section: Timeline -->
<!-- <label for="" class="tetx-muted">Add Comment ..</label> -->
<div class="row">
  <div class="col-8">
    <input type="text" id="value_comment" class="form-control" placeholder="Add comment ..." autocomplete="off">
  </div>
  <div class="col-4">
    <button class="btn btn-sm btn-primary" id="btn-submit-comment"><i class="far fa-paper-plane"></i></button>
    <button class="btn btn-sm btn-outline" data-dismiss="modal">X</button>
  </div>
</div>

<script>
  $('#btn-submit-comment').click(function(){
		var value = $('#value_comment').val();

    if(value != ''){
      $.ajax({
        type: "POST",
        url: "<?=base_url('app/ajax_submit_comment/')?>",
        data: {
          comment: value,
          id_discus: <?=$id_discus?>,
        },
        dataType: "JSON",
        success: function(result){
          console.log(result);
          if(result == "success"){
            location.reload();
          }else if(result == "gagal"){
            swal('warning','Pastikan koneksi stabil','warning');
          }
        }
      });
    }else{
      swal('Ups..','Komentar tidak boleh kosong ya :)','info');
    }

	});
</script>