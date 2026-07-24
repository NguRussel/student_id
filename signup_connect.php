                                                                                                                                 <?php
require_once __DIR__ . '/config.php';



$username = $_POST["username"];
$uEMAIL = $_POST["email"];
$uMATRICULE = $_POST["matricule"];
$uPASSWORD = $_POST["password"];

$connection = get_db_connection();

$hash = password_hash($uPASSWORD, PASSWORD_DEFAULT);

if(!$connection){
    die("connection failed".mysqli_connect_error());

}
else{
    echo "connection successful";
}
/*
$check_sql = "SELECT * FROM `signup` WHERE username='$username' ";
$check_query = mysqli_query($connection,$check_sql);


if(mysqli_num_rows($check_query) > 0){
    echo "User already exists";
    exit();
}
else{
    */
    
$sql = "INSERT INTO `signup`(username,email,matricule,password) VALUES('$username','$uEMAIL','$uMATRICULE','$hash')";
$query = mysqli_query($connection,$sql);




  ?>

