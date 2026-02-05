<?php
	include 'header.php';
	include 'db/db_connect.php';
	$choice_left = 0;

	$query = "SELECT supervisor_id, supervisor_name, total_slot, max_choice
				FROM supervisor";

	$prev_data_size = 0;

	if($stmt = $con->prepare($query)){
		$stmt->execute();
		$stmt->bind_result($id, $name, $slot, $choice);

		$prev_supervisor_id = array();
		$prev_supervisor_name = array();
		$prev_total_slot = array();
		$prev_max_choice = array();
		$prev_rem_choice = array();

		while($stmt->fetch()){
			$prev_supervisor_id[] = $id;
			$prev_supervisor_name[] = $name;
			$prev_total_slot[] = $slot;
			$prev_max_choice[] = $choice;
			$prev_rem_choice[] = $slot;

			$prev_data_size++;
		}

		$stmt->close();
	}

	// Counting remaining choice
	for ($i = 0; $i < $prev_data_size; $i++) { 
		$query = "SELECT COUNT(student_id)
					FROM student
						WHERE supervisor_id = ?";
		if($stmt = $con->prepare($query)){
			$stmt->bind_param("i", $prev_supervisor_id[$i]);
			$stmt->execute();

			$stmt->bind_result($choice_taken);
			$stmt->fetch();
			$prev_rem_choice[$i] = $prev_rem_choice[$i] - $choice_taken;

			$stmt->close();
		}	
	}

	$data_size = 0;

	$supervisor_id = array();
	$supervisor_name = array();
	$total_slot = array();
	$max_choice = array();
	$rem_choice = array();

	$order = array();
	// Removing supervisors with no choice left
	for ($i = 0; $i < $prev_data_size; $i++) {
		if ($prev_rem_choice[$i] > 0) {
			$supervisor_id[] = $prev_supervisor_id[$i];
			$supervisor_name[] = $prev_supervisor_name[$i];
			$total_slot[] = $prev_total_slot[$i];
			$max_choice[] = $prev_max_choice[$i];
			$rem_choice[] = $prev_rem_choice[$i];
			$order[] = $data_size;
			$data_size++;
		}
	}

	// Shuffle for reordering the array
	shuffle($order);
?>

<!DOCTYPE html>
<html>
<head>
	<script>
	var selected_supervisor_id = -1;
	var selected_supervisor_name = "";
    function Select(supervisor_id, class_id, tot_len, supervisor_name) {
    	if (selected_supervisor_id != -1) {
    		alert("Your can not change your luck! :(");
    		return;
    	}
    	for (var i = tot_len - 1; i >= 0; i--) {
	    	var cur_id = "cell".concat(i);
			document.getElementById(cur_id).style.cursor = 'default';
			document.getElementById(cur_id).classList.remove("cell");
			document.getElementById(cur_id).classList.add("cell_selected");
    		if (i == class_id) {	
				document.getElementById(cur_id).style.backgroundColor = "lightgreen";
				document.getElementById(cur_id).style.color = "black";
				document.getElementById(cur_id).style.border = "2px solid green";
			} else {
				document.getElementById(cur_id).style.backgroundColor = "Gainsboro";
				document.getElementById(cur_id).style.color = "darkslategray";
				document.getElementById(cur_id).style.border = "0px solid green";
			}

			cur_id = "ticket".concat(i);
			document.getElementById(cur_id).style.display = "none";

			cur_id = "sname".concat(i);
	    	document.getElementById(cur_id).style.display = "inline";

	    	cur_id = "slot".concat(i);
	    	document.getElementById(cur_id).style.display = "inline";
    	}
    	selected_supervisor_id = supervisor_id;
    	selected_supervisor_name = supervisor_name;
    }
    function AddSupervisor() {
    	if (selected_supervisor_id == -1) {
    		alert("Select a number first!");
    		return;
    	}
    	var student_id = document.getElementById('student_id').value;
    	var msg = "Adding '".concat(selected_supervisor_name);
    	msg = msg.concat("' as supervisor of ", student_id);
    	var ok = confirm(msg);
    	if (ok) {
    		var add_location = "add_student.php?supervisor_id=".concat(selected_supervisor_id, "&student_id=", student_id, "&lottery=1");
    		document.location = add_location;
    	}
    }
	</script>

	<title>Supervisor Selector</title>
	<link href="css/home.css" type="text/css" rel="stylesheet">
	<link rel="stylesheet" href="css/select.css">
	<link rel="stylesheet" href="css/grid.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
	<div class="col-1">&nbsp</div>
	<div class="col-10 home-div" style="background-image: linear-gradient(to bottom right, #eafaff, #ffffff);">
		<div class="welcome-div">
			<center>
			<h1 class="welcome-header">Lottery</h1>
			</center>
		</div>
		<div class="audio-div" style="min-height: 500px">
			<center>
			<form action="javascript:AddSupervisor()">
				<center>
	        	<div class="category"><i class="fa fa-user"></i> &nbspStudent's ID: &nbsp
	        		<input type="number" class="text" placeholder="" required name="student_id" id = "student_id">
	        	</div>

				<h3 style="margin-top: -2px; color: darkslategray">(pick a number)</h3>

				<div class="grid-container">
				<?php
					for ($j = 0; $j < $data_size; $j++) {
						$i = $order[$j];
						?>
						<div class = 'cell' onclick="Select(<?php echo $supervisor_id[$i]; ?>, <?php echo $i; ?>, <?php echo $data_size; ?>, <?php echo "'".$supervisor_name[$i]."'"; ?>)" id = "<?php echo 'cell'.$i; ?>" title = "Select">

						<?php
						echo "<span class = 'supervisor' style = 'display: none' id = sname".$i.">".$supervisor_name[$i]."</span>";
						echo "<span class = 'supervisor' style = 'font-size: 30px' id = ticket".$i.">".($j+1)."</span>";
						echo "<br><span class = 'choice' style = 'display: none;' id = slot".$i.">(Slot left: ".$rem_choice[$i].")</span>";

						echo "</div>";
					}
				?>
				</div>

				<input type="submit" class="button" id="add_btn" value="Add" name="submit">
				</center>
			</form>
			</center>
		</div>
	</div>

</body>
</html>