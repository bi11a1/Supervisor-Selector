<?php
	include 'db/db_connect.php';
	
	if (isset($_GET['supervisor_id']) && isset($_GET['student_id'])) {
		$supervisor_id = $_GET['supervisor_id'];
		$student_id = $_GET['student_id'];
		$lottery = $_GET['lottery'];

		$query = "INSERT INTO student (student_id, supervisor_id, is_lottery) 
					VALUES(?, ?, ?)";
		if ($stmt = $con->prepare($query)) {
			$stmt->bind_param("iii", $student_id, $supervisor_id, $lottery);
			$stmt->execute();
			$stmt->close();
			header("Location: selected_list.php?cur_id=".$student_id);
		}
	}
?>