<?php
session_start();

$user = $_POST['user'];
$pass = $_POST['pass'];


if($user == "hui" && $pass == "1234"){
    $_SESSION['login'] = true; 
    header("Location: form.php"); 
}else{
    echo "登入失敗！<br>";
    echo "<a href='login.php'>回登入頁</a>";
}
?>