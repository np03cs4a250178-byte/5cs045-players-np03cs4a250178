<?php
require 'connect.php';
if(isset($_POST['submit'])){
	try{
$name=$_POST['name'];
$age=$_POST['age'];
$cityid=$_POST['cityid'];
$sql="INSERT INTO exam_players(player_name,age,city_id) VALUES(:name,:age,:cityid)";
$stmt=$pdo->prepare($sql);
$stmt->execute([
':name'=>$name,
':age'=>$age,
':cityid'=>$cityid
]);
header('Location :index.php');
	}
	catch(Exception $e){
		echo "Something went wrong ". $e;
	}
}
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Exam</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>
	Players
</h1>
<form method="POST">
  <label for="name">player_name:</label>
  <input type="text" id="name" name="name"><br><br>
  <label for="age">age:</label>
  <input type="int" id="age" name="age"><br><br>
    <label for="city">city_id:</label>
  <input type="int" id="cityid" name="cityid"><br><br>
  <input type="submit" value="submit" name="submit">
</form>

<?php
try{
$sql="SELECT * FROM  exam_players ep INNER JOIN exam_cities ec ON
	ep.city_id=ec.city_id
";
$stmt=$pdo->query($sql);
$records=$stmt->fetchALL();
header('Location : index.php');
?>
<table>
	<tr>
		<th>player_name</th>
		<th>age</th>
		<th>city_name</th>
	</tr>
<?php 
foreach ($records as $result) {
	?>
	<tr>
	<td><?php echo htmlspecialchars($result['player_name'])?></td>
<td><?php echo htmlspecialchars($result['age'])?></td>
<td><?php echo htmlspecialchars($result['city_name'])?></td>
	<tr>
<?php

}
?>
</table>
<?php
}
catch(Exception $e){
	echo "Something went wrong ". $e;
}
?>
</body>
</html>