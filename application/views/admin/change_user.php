<?php $this->load->view('admin/base/header');  ?>

<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}

	.td-link:hover {
		color: #000;
	}
</style>

<div class="main-panel">
	<div class="container">
		<div class="page-inner">

			<div class="row">

				<div class="col-md-8">
					<div class="card">
                        <div class="card-header">
                            <h3>Change User Data</h3>
                        </div>
                        <div class="card-body">
                            <form id="change" method="POST">
	                            <div>
	                                <div class="row">
	                                    <div class="col-3">
	                                        <label for="">Nama :</label>
	                                    </div>
	                                    <div class="col">
	                                        <input type="text" class="form-control" name="name" value="<?= $data_user['display_name'] ?>" required>
	                                    </div>
	                                </div>
	                            </div>
	                            <div class="mt-2">
	                                <div class="row">
	                                    <div class="col-3">
	                                        <label for="">NPK :</label>
	                                    </div>
	                                    <div class="col">
	                                        <input type="text" class="form-control" name="npk" value="<?= $data_user['npk'] ?>" required>
	                                        <input type="hidden" class="form-control" name="npk_old" value="<?= $data_user['npk'] ?>" required>
	                                    </div>
	                                </div>
	                            </div>
	                            <div class="mt-2">
	                                <div class="row">
	                                    <div class="col-3">
	                                        <label for="">Dept :</label>
	                                    </div>
	                                    <div class="col">
	                                        <select name="dept" class="form-control selectpicker">
												<option value="0">DEPT SESUAI EUCLID</option>
	                                            <?php foreach($dept as $dept): ?>
	                                            <option value="<?=$dept['id']?>" <?php if($data_user['dept'] == $dept['id']){echo "selected";} ?>><?=$dept['nama_dept']?></option>
	                                            <?php endforeach; ?>
	                                        </select>
	                                    </div>
	                                </div>
	                            </div>
	                            <!-- <div class="mt-2">
	                                <div class="row">
	                                    <div class="col-3">
	                                        <label for="">Div :</label>
	                                    </div>
	                                    <div class="col">
	                                        <select name="div" class="form-control selectpicker">
	                                            <?php foreach($div as $div): ?>
	                                            <option value="<?=$div['id']?>" <?php if($data_user['div'] == $div['id']){echo"selected";} ?> ><?=$div['nama_div']?></option>
	                                            <?php endforeach; ?>
	                                        </select>
	                                    </div>
	                                </div>
	                            </div> -->
	                            <div class="mt-2">
	                                <div class="row">
	                                    <div class="col-3">
	                                        <label for="">Area :</label>
	                                    </div>
	                                    <div class="col">
	                                        <select name="id_area" class="form-control selectpicker" id="area" required>
	                                        	<option selected disabled value="">-</option>
	                                            <option value="PAKO">PAKO</option>
	                                            <option value="INKO">INKO</option>
	                                        </select>
	                                    </div>
	                                </div>
	                            </div>
	                            <!-- <div class="mt-2">
	                                <div class="row">
	                                    <div class="col-3">
	                                        <label for="">Plant :</label>
	                                    </div>
	                                    <div class="col">
	                                        <select name="id_plant" onChange="ajax_value()" id="id_plant" class="form-control selectpicker" required>
	                                        	<option selected disabled value="">-</option>
	                                            <option value="1">DISHOP</option>
	                                            <option value="2">INKO</option>
	                                            <option value="3">OFFICE</option>
	                                            <option value="4">PAKO 2W</option>
	                                            <option value="5">PAKO 4W</option>
	                                            <option value="99">ALL PLANT</option>
	                                        </select>
	                                        <input type="hidden" name="plant" id="plant">
	                                    </div>
	                                </div>
	                            </div> -->
	                            <!-- <div class="mt-2">
	                                <div class="row">
	                                    <div class="col-3">
	                                        <label for="">Grade :</label>
	                                    </div>
	                                    <div class="col">
	                                        <input type="text" class="form-control" name="grade" required min>
	                                    </div>
	                                </div>
	                            </div> -->
	                        </form>
                        </div>
                        <div class="card-footer">
                        	<div class="text-right">
                        		<button class="btn btn-primary btn-md" type="submit" form="change">Submit</button>
                        	</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
	$('.selectpicker').selectpicker();	

	$('.select').select2({
		theme: "bootstrap",
	});
</script>
<script
>
	function ajax_value(){
		// alert();

		var plant = $('#id_plant option:selected').val();

		if(plant == 1){
			$('#plant').val('DIESOP');
		}else if(plant == 2){
			$('#plant').val('INKO');
		}else if(plant == 3){
			$('#plant').val('OFFICE');
		}else if(plant == 4){
			$('#plant').val('PAKO 2W');
		}else if(plant == 5){
			$('#plant').val('PAKO 4W');
		}else if(plant == 99){
			$('#plant').val('ALL PLANT');
		}
	}

</script>
</body>
</html>