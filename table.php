<!DOCTYPE html>
<html>
<head>
<style>
table {
  border-collapse: collapse;
  width: 100%;
}

th, td {
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #D6EEEE;
}
</style>
</head>
<body>
<?php

$students = array(
    array(
        "stdNo" => "20003",
        "stdName" => "Ahmed Ali",
        "stdEmail" => "ahmed@gmail.com",
        "stdGAP" => 88.7
    ),
    array(
        "stdNo" => "30304",
        "stdName" => "Mona Khalid",
        "stdEmail" => "mona@gmail.com",
        "stdGAP" => 78.5
    ),
    array(
        "stdNo" => "10002",
        "stdName" => "Bilal Hmaza",
        "stdEmail" => "bilal@gmail.com",
        "stdGAP" => 98.7
    ),
    array(
        "stdNo" => "10005",
        "stdName" => "Said Ali",
        "stdEmail" => "said@gmail.com",
        "stdGAP" => 98.7
    ),
    array(
        "stdNo" => "10007",
        "stdName" => "Mohammed Ahmed",
        "stdEmail" => "mohamed@gmail.com",
        "stdGAP" => 98.7
    )
);
?>

<h2>Students Table</h2>

<table border="1" >
      <tr>
        <td>#</td>
        <td>Student No</td>
        <td>Name</td>
        <td>Email</td>
        <td>GPA</td>
    </tr>

    <?php
    $i = 1;

    foreach($students as $student){?>
        <tr>
            <td>
                <?php echo $i++; ?>
            </td>

            <td> 
                <?php echo $student['stdNo'] ?>
            </td>

            <td> 
                <?php echo $student['stdName'] ?>
            </td>

            <td> 
                <?php echo $student['stdEmail'] ?>
            </td>

            <td> 
                <?php echo $student['stdGAP'] ?>
            </td>
        </tr>
        
        <?php
    }
    ?>

<tr>

  <td colspan="5">
    <?php echo "Total number of students: " . count($students); ?>
  </td>
</tr>

</table>





</body>
</html>