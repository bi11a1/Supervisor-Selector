<?php
	include 'header.php';
	include 'db/db_connect.php';

	if (isset($_GET['delete_supervisor_id'])) {
		$delete_id = $_GET['delete_supervisor_id'];
		$query = "DELETE FROM supervisor 
					WHERE supervisor_id = ?";
		if($stmt = $con->prepare($query)){
			$stmt->bind_param("i", $delete_id);
			$stmt->execute();
			$stmt->close();
			header("Location: supervisor_info.php");
		}		
	}

	$query = "SELECT supervisor_id, supervisor_name, total_slot, max_choice
				FROM supervisor";

	$data_size = 0;
	$delete_id = -1;

	if($stmt = $con->prepare($query)){
		$stmt->execute();
		$stmt->bind_result($id, $name, $slot, $choice);

		$supervisor_id = array();
		$supervisor_name = array();
		$total_slot = array();
		$max_choice = array();

		while($stmt->fetch()){ 
			$supervisor_id[] = $id;
			$supervisor_name[] = $name;
			$total_slot[] = $slot;
			$max_choice[] = $choice;

			$data_size++;
		}

		$stmt->close();
	}
?>

<!DOCTYPE html>
<html>
<head>
	<script>
    function Delete(delete_id, supervisor_name) {
    	var msg = "Do you want to remove ".concat(supervisor_name, " from supervisor list?");
    	var ok = confirm(msg);
    	if (ok) {
    		var delete_location = "supervisor_info.php?delete_supervisor_id=".concat(delete_id);
    		document.location = delete_location;
    	}
    }
	</script>

	<title>Supervisor Selector</title>
	<link href="css/home.css" type="text/css" rel="stylesheet">
	<link rel="stylesheet" href="css/search.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
	<div class="col-1">&nbsp</div>
	<div class="col-10 home-div" style="background-image: linear-gradient(to bottom right, #eafaff, #ffffff);">
		<div class="audio-div" style="min-height: 600px">
			<h1 style="margin-bottom: -10px">Supervisor's info</h1>
			<h3 class="welcome-header" style="color: darkslategray"> * Complete the supervisor's info before starting selection process</h3>
			<table class="table-style-three">
				<thead>
				<tr>
					<th>Supervisor's Name</th>
					<th>Total Slot</th>
					<th>Student Choice Limit</th>
				</tr>
				</thead>
				<tbody>
				<?php 
					for($i=0; $i<$data_size; $i++){
					?>
					<tr onclick="Delete('<?php echo $supervisor_id[$i]; ?>', '<?php echo $supervisor_name[$i]; ?>')" title = "Delete Supervisor">
						<td><?php echo $supervisor_name[$i]; ?></td>
						<td><?php echo $total_slot[$i]; ?></td>
						<td><?php echo $max_choice[$i]; ?></td>
					</tr>
					<?php 
						}
					?>
				</tbody>
			</table>
			<form action="add_supervisor.php" method="post">
				<center><input type="submit" class="button" id="reg_btn" value="Add Supervisor" name="submit"></center>
			</form>
		</div>
	</div>

</body>
</html>