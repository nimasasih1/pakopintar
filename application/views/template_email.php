<!DOCTYPE html>
<html>
<head>
<title></title>
</head>
<style>
	body {
		font-family: Arial;
		-webkit-font-smoothing: antialiased; 
		-moz-osx-font-smoothing: grayscale; 
		text-rendering: optimizeLegibility;
		color:#2f3542;
		font-size:12px;
	}
	.green {
		color:#27ae60;
		font-weight:600;
	}
	.tfield {
		width: 50%;font-weight:bolder;color:#27ae60;font-size:11px;
	}
	.tval {
		width: 50%;font-size:18px;			
	}
	.boxInfo {
		display:block;
		background:#FBE3E4;
		width:100%;
		line-height:15px;
		vertical-align:middle;
		font-size:11px;
		border-top:2px solid #fbb3b4;
		border-bottom:2px solid #fbb3b4;
		border-left:2px solid #FBE3E4; 
		border-right:2px solid #FBE3E4; 
		text-align:center;
	}
	.star{
		font-weight: bold;
		font-size: 14px;
	}
	.table-detail {
	    width: 800px;
	    border-spacing: 2px;
	    border: 1px solid;
	}
	.table-detail th {
	    background-color: #DDD;
	    border: 1px solid;
	}
	.table-detail td {
	    border: 1px solid;
	}

	.td-button{
		width: 20%;
		font-size: 12px;
		border-radius: 5px;
		text-align: center;
	}

	.td-button-success{
		background-color: green;
	}
	.td-button-danger{
		background-color: red;
	}
	.td-button-primary{
		background-color: #77939d;
	}

	.td-button-text{
		text-decoration: none;
		color: white;
	}
</style>
<body>
	<center>
	<table style="height: 5px; margin-top: auto; margin-bottom: auto; border-radius:5px; border: 1px solid #ddd;" width="494">
        <tbody>
            <tr>
                <td style="padding: 20px; text-align: center; font-size: 20px; background: #27ae60; color: #fff; border-radius: 5px 5px 0px 0px;"><strong>PAKO PINTAR</strong></td>
            </tr>
            <tr style="height: 78px;">
                <td style="width: 484px; height: 78px; background: #fff; padding: 10px;">
                    <p>Hai, <strong>'. '<nama_user>' .'</strong></p>
                    <p>Terdapat pengajuan '.$activity.' yang perlu disetujui.</p>
                    <p>Berikut detail dari pengajuan:</p>
                    <table style="width: 100%;border-collapse: collapse;" class="table-detail">
	                    <tr>
                    		<th>No.</th>
                    		<th>Nama Pemohon</th>
                    		<th>Dept</th>
                    		<th>Nama Peserta</th>
                    		<th>Nama Training</th>
                    		<th>Agenda</th>
                    	</tr>
                    	<tr>
                    		<td>1</td>
                    		<td>1</td>
                    		<td>1</td>
                    		<td>1</td>
                    		<td>1</td>
                    		<td>1</td>
                    	</tr>
                    </table>
                    <br>
                    <table style="width: 100%;text-align: center;">
                    	<tr>
                    		<td class="td-button"></td>
                    		<td style="text-align: center;" class="td-button td-button-success"><a href="#" class="td-button-text">Approve</a></td>
                    		<td style="text-align: center;" class="td-button td-button-danger"><a href="" class="td-button-text">Reject</a></td>
                    		<td style="text-align: center;" class="td-button td-button-primary"><a href="" class="td-button-text">Detail</a></td>
                    		<td class="td-button"></td>
                    	</tr>
                    </table>
                    <p>Terima Kasih</p>
                    <table style="width: 100%;display:block;margin:auto;">
                    	<tbody>
                    		<tr><td style="height:20px;"></td></tr>
                    		<tr>
                    			<td class="boxInfo"><span class="star">*</span> Email ini dibuat secara otomatis. Mohon tidak mengirimkan balasan ke email ini.</td>
                    		</tr>
                    	</tbody>
                    </table>
                </td>
            </tr>
            <tr><td style="height:10px;"></td></tr>
            <tr>
            	<td style="font-size: 11px; color: #57606f;width:100%;background:#eee;text-align:center;padding:10px;height:20px;font-face:"><b>Pakopintar</b> 2022</td>
            </tr>
        </tbody>
    </table>
	</center>
</body>
</html>