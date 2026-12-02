<!DOCTYPE html>
<html>
<head>
    <title>Lab 5a Q2</title>
</head>
<body>

<?php

$students = [
    [
        "name" => "Alice",
        "program" => "BIT",
        "age" => 21
    ],
    [
        "name" => "Bob",
        "program" => "BIS",
        "age" => 22
    ],
    [
        "name" => "Charlie",
        "program" => "BCS",
        "age" => 20
    ]
];

?>

<table border="1">
<tr>
    <th>Name</th>
    <th>Program</th>
    <th>Age</th>
</tr>

<?php
foreach($students as $student)
{
    echo "<tr>";
    echo "<td>".$student['name']."</td>";
    echo "<td>".$student['program']."</td>";
    echo "<td>".$student['age']."</td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>