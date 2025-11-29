<!DOCTYPE html>
<html>
<head>
	<title>Get TC of Student | Vision</title>
</head>
<body>

<?php 


$target = "uploads/";

//Get All the other information from Form 
//$studentGRNo = $_POST['txt_studentGRNo'];
//$studentPassword = $_POST['txt_studentPassword']; 

//echo $studentGRNo . $studentPassword;

//Database Variables 
$host = "localhost";
$dbuser = "viseanko_kayyumz"; 
$dbpass = "Satellitel300"; 
$mydb = "viseanko_vise_tc"; 

//This line will make all mysqli errors into PHP error style; 	
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
//Connection string 
$conn = mysqli_connect($host, $dbuser, $dbpass, $mydb); 

	if(!$conn) {
        die("Database connection error".mysql_error()); 
    }
    else{
        //echo "database connected";  
        //Writes the information to the database
        //mysqli_select_db($conn, "vise_tc)");
        
        $sql = "SELECT * from studenttc ORDER BY studentName ASC"; 

        //store results in variable 
        $result = $conn->query($sql); 

        if ($result->num_rows > 0) {
		?>

			<table align=center border=1 style='background-color:#fdfdfd; width:400px; text-align:center; font-size:20px;'>
			<tr>
			
			<th>Student Name</th>
			<th>Download TC</th>";

			<?php
			while ($row = $result->fetch_assoc()) { 
				echo "<tr>";
				$filename = $target . $row["tcname"];
				
				//echo "<td>" . $row["GRNO"] . "</td>"; 
				echo "<td>" . $row["studentName"] . "</td>"; 
				echo "<td><a href='$filename'>Download</a></td>"; ; 
			} 
			echo "</tr></table>"; 
        }
        else {
        	echo "Sorry, No data found. <br> Please contact Vision School"; 
        }
    } 
?>

</body>
</html>

