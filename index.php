<?php
require 'connect.php';
$bus_name = $pdo->query("SELECT * FROM bus_name");
?>
 <link rel="stylesheet" href="styles.css">
<a href="add.php">Add</a>
<table border="1">
	<tr><th>bus_name</th><th>seats</th><th>city id</th></tr>
	<?php foreach ($student as $key => $r): ?>
		<tr>
			<td><?=htmlspecialchars($r['bus_name'])?></td>
			<td><?=htmlspecialchars($r['seats'])?></td>
			<td><?=htmlspecialchars($r['city_id'])?></td>
			<td>
			</td>
		</tr>
	<?php endforeach 
	?>
	
</table>