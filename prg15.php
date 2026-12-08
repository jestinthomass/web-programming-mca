<?php
$players = array(
    "Virat Kohli" => 70000000,
    "Rohit Sharma" => 70000000,
    "KL Rahul" => 30000000,
    "Hardik Pandya" => 50000000,
    "Rishabh Pant" => 40000000
);
// Sort by salary in descending order
arsort($players);
?>
<html>
<body style="background:#F5F0E6;font-family:Arial;">
<h2 align="center">Indian Cricket Players Salary</h2>
<table border="1" cellpadding="10" align="center"
style="background:white;">
<tr>
<th>Sl no</th>
<th>Player Name</th>
<th>Salary (Rs.)</th>
</tr>
<?php
$i = 1;
foreach($players as $name => $salary)
{
?>
<tr>
<td><?php echo $i; ?></td>
<td><?php echo $name; ?></td>
<td><?php echo number_format($salary); ?></td>
</tr>
<?php
    $i++;
}
?>
</table>
</body>
</html>
