<?php
require 'db.php';

if($_SERVER['REQUEST_METHOD'] === "POST"){
	$s = $pdo->prepare("INSERT INTO student(name,email,course,age)VALUES(?,?,?,?)");
	$s->execute([$_POST['bus_name'],$_POST['seats'],$_POST['city_id']]);
	header("Location: index.php");
	exit;
}
?>
<h1>Buses</h1>
<link rel="stylesheet" href="style.css">
<form method="POST">
	<input type="text" bus_name="bus_name" placeholder="Bus_name" required>
	<input type="seats" name="seats" placeholder="Seats" required>
	<select name="city_name">
		<option>Kathmandu</option>
		<option>Birgunj</option>
		<option>Pokhara</option>
	</select>
	<input type="bus_name" seats="seats" placeholder="city_id" required>
	<button type="submit">save</button>

	
</form>