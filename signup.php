<?php

session_start();
include("connection.php");
include("functions.php");


if($_SERVER['REQUEST_METHOD']== "POST"){

   $user_name=$_POST['user_name'];
   $password=$_POST['password'];
   
    if( !empty($user_name)&& !empty($password)){
      $user_id = random_num(20);
     $query ="INSERT INTO users(user_id,user_name,password) VALUES ('$user_id','$user_name','$password') ";
     mysqli_query($con,$query);
     header("Location:login.php");
     die;

    }else{

      echo"enter info";
    }

}




?>
<html>
<head>
<title>signup</title>
</head>
<body>

<div id="box">
<form method="POST">
<input id="text" type="text" name="user_name"> <br><br>
<input id="text" type="password" name="password"><br><br>

<input id="button" type="submit" value="signup"><br><br>
<a href="login.php">login</a><br><br>


</form>

</div>





</body>

<style>
body {
    margin: 0;
    display: flex;
    flex-direction: column;
    justify-content: flex-start; 
    align-items: center;   
    padding-top: 50px;
    gap: 20px; 
    min-height: 100vh;       
    background-color: #f4f4f9;
    font-family: sans-serif;
  } 

  .container {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    width: 100%;
    max-width: 700px; 
    border-top: 1px #000000 solid ; 
    border-bottom: 1px #000000 solid ; 
    border-right: 1px #000000 solid ; 
    border-left: 1px #000000 solid ;
  }


  .form-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 1.5rem;
  }

  input {
    
    width: 500px;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }
  textarea{

   width: 800px;
   height: 200px ;



  }

  .btn-input {
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }


textarea {
    width: 100%; 
    box-sizing: border-box;
    height: 150px;
}

</style>


</html>