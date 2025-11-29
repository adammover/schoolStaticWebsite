<?php 
$target = "uploads/";

//Get All the other information from Form 
$studentGRNo = $_POST['txt_studentGRNo'];
$studentPassword = $_POST['txt_studentPassword']; 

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
        
        $sql = "SELECT * from studenttc WHERE GRNO=" . $studentGRNo . " AND studentPassword=".$studentPassword; 

        //store results in variable 
        $result = $conn->query($sql); 

        if ($result->num_rows > 0) {
		
			echo "<center>Student TC is available for download. <br> Click on Download to download the TC.</center>";

			echo "<table align=center border=1 style='background-color:#fdfdfd; width:400px; text-align:center; font-size:20px;'>
			<tr>
			<th>GRNO.</th>
			<th>Student Name</th>
			<th>Download TC</th>";

			while ($row = $result->fetch_assoc()) { 
				echo "<tr>";
				$filename = $target . $row["tcname"];
				echo "<td><a href='$filename' target='_blank'>". $row["GRNO"] ."</a></td>"; 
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