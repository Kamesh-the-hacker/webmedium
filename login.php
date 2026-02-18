<?php

// Connect to local MySQL (inside container)
$conn = new mysqli("localhost", "root", "root", "nexus");

if ($conn->connect_error) {
    die("Database connection failed");
}

if(isset($_POST['user'])){

    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Intentionally vulnerable (SQL Injection for CTF)
    $query = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
    $result = $conn->query($query);

    if($result && $result->num_rows > 0){
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<p style='color:red;text-align:center'>Invalid Credentials</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Nexus Employee Portal</title>
<style>
body{
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    font-family:Segoe UI;
    text-align:center;
}
form{
    margin-top:150px;
}
input{
    padding:10px;
    margin:5px;
    border-radius:5px;
    border:none;
}
button{
    padding:10px;
    background:#00c6ff;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
button:hover{
    background:#0099cc;
}
</style>
</head>
<body>

<h2>Nexus Internal Employee Access</h2>

<form method="POST">
<input name="user" placeholder="Employee ID"><br>
<input name="pass" placeholder="Password"><br>
<button type="submit">Login</button>
</form>

</body>
</html>
