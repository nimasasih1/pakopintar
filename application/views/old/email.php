<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<table>
	<tr>
		<td>NPK MENTOR</td>
	</tr>
	<?php foreach ($mentor as $data) { ?>
	<tr>
		<td><?php echo $data['npk_mentor']; ?></td>
	</tr>
	<?php } ?>
</table>
</body>
</html>