<?php

$target = "uploads/";
$target = $target . basename( $_FILES['tc_file']['name']);

//Get All the other information from Form 
$studentName = $_POST['txt_studentName']; 
$studentGRNo = $_POST['txt_studentGRNo'];
$studentPassword = $_POST['txt_studentPassword']; 
$filename = $_FILES['tc_file']['name'];
$filetype = $_FILES['tc_file']['type'];
$filesize = $_FILES['tc_file']['size'];

//Check values are coming correctly 
/*echo "Student Name: ".$studentName; 
echo "<br>";
echo "Student GR: ".$studentGRNo; 
echo "<br>";
echo "Student Password: ".$studentPassword; 
echo "<br>";
echo "Filename: ".$filename;
echo "<br>";
echo "Filetype: ".$filetype;
echo "<br>";
echo "Filesize: ".$filesize; 
echo "<br>"; 
*/

//Writes the Filename to the server
if(move_uploaded_file($_FILES['tc_file']['tmp_name'], $target)) {
    //Tells you if its all ok
    echo "<center>The TC with filename <b>". basename( $_FILES['tc_file']['name']). "</b> and for the student <b>" . $studentName . "</b> has been uploaded successfully.</center>";
    
    //Database connection test 
    
    $host = "localhost";
    $dbuser = "viseanko_kayyumz"; 
    $dbpass = "Satellitel300"; 
    $mydb = "viseanko_vise_tc";
    
    $conn = mysqli_connect($host, $dbuser, $dbpass, $mydb); 
    
    if(!$conn) {
        die("Database connection error".mysql_error()); 
    }
    else{
        //echo "database connected"; 
        
        //Writes the information to the database
        mysqli_select_db($conn, "vise_tc)");
        
        mysqli_query($conn, "INSERT INTO studenttc (GRNO, studentName, studentPassword, tcname) VALUES ('$studentGRNo', '$studentName', '$studentPassword', '$filename')"); 
    } 

} else {
    //Gives and error if its not
    echo "Sorry, there was a problem uploading your file."; 
}

?>