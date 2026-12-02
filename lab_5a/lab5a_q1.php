<!DOCTYPE html> 

<html lang="en"> 

<head> 

    <title>Lab 5a Q1</title> 

</head> 

<body> 
      <?php  
        $name = "Alyea Vaneesa Anak Jerman";
        $matric = "AI250106";
        $course = "Bachelor of Information Technology";
        $year = "Year 2";
        $address = "BLD Lumber B2, Jalan Miri-Marudi, 98000, Miri, Sarawak";
    ?> 

    <table border="1"> 
        <tr>
            <td>Name</td>
            <td><?php echo "$name"; ?></td>
        </tr> 

        <tr>
            <td>Matric Number</td>
            <td><?php echo "$matric"; ?></td
        </tr>

        <tr>
            <td>Course</td>
            <td><?php echo "$course"; ?></td
        </tr>

        <tr>
            <td>Year of study</td>
            <td><?php echo "$year"; ?></td
        </tr>

        <tr>
            <td>Address</td>
            <td><?php echo "$address"; ?></td
        </tr>
    </table> 
</body> 
</html> 