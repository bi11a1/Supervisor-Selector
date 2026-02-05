<?php
	include 'header.php';
	include 'db/db_connect.php';
	$choice_left = 0;
	$cur_student = -1;

	if (isset($_GET['cur_id'])) {
		$cur_student = $_GET['cur_id'];
	}
	// TODO: supervisor_name, total_slot, rem_choice, rem_slot, selected students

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
	<title>Supervisor Selector</title>
	<link href="css/home.css" type="text/css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
	<div class="col-1">&nbsp</div>
	<div class="col-10 home-div" style="background-image: linear-gradient(to bottom right, #eafaff, #ffffff);">
		<div class="audio-div" style="min-height: 600px;">
			<h1 class="welcome-header">Selected List</h1>
			<table class="table-style-three">
				<thead>
				<tr>
					<th>Supervisor's Name</th>
					<th>Total Slots</th>
					<th>Remaining Slots</th>
					<th>Selected Students</th>
				</tr>
				</thead>
				<tbody>
				<?php 
					for($i=0; $i<$data_size; $i++){
						$rem_slot = $total_slot[$i];
						$selected_students = "";
						$query = "SELECT student_id
									FROM student
										WHERE supervisor_id = ?";
						if($stmt = $con->prepare($query)){
							$stmt->bind_param("i", $supervisor_id[$i]);
							$stmt->execute();

							$stmt->bind_result($student_id);
							$init = 1;
							while ($stmt->fetch()) {
								if ($init == 0) {
									$selected_students = $selected_students.", ";
								}
								if ($student_id == $cur_student) {
									$selected_students = $selected_students."<span style='color:red'>".$student_id."</span>";
								} else {
									$selected_students = $selected_students.$student_id;
								}
								$init = 0;
								$rem_slot--;
							}

							$stmt->close();
						}
					?>
					<tr>
						<td><?php echo $supervisor_name[$i]; ?></td>
						<td><?php echo $total_slot[$i]; ?></td>
						<td><?php echo $rem_slot; ?></td>
						<td><?php echo $selected_students; ?></td>
					</tr>
					<?php 
						}
					?>
				</tbody>
			</table>
		</div>
	</div>

</body>
</html>