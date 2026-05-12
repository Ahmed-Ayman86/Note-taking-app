<?php  

session_start();
include("connection.php");
include("functions.php");


if($_SERVER['REQUEST_METHOD']== "POST"){

   $user_name=$_POST['user_name'];
   $password=$_POST['password'];
   
    if( !empty($user_name)&& !empty($password)){
      
     $query ="select* from users where user_name= '$user_name' limit 1 ; ";
      $result = mysqli_query($con,$query);
      if($result){
         if($result && mysqli_num_rows($result) >0){
 
            $user_data =mysqli_fetch_array($result);

             if($user_data['password']=== $password){
               $_SESSION['user_id'] =$user_data['user_id'];
               header("Location:index.php");
               die;

               }

        }

      }
    
    }else{

      echo"enter info";
    }

}




?>
<html>  

<head>
<title>login</title>
</head>
<body>

<div id="box">
<form method="POST">
<input id="text" type="text" name="user_name"> <br><br>
<input id="text" type="password" name="password"><br><br>

<input id="button" type="submit" value="login"><br><br>
<a href="signup.php">signup</a><br><br>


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
    max-width: 600px; 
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
 
    width: 590px;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }
  textarea{

   width: 800px;
   height: 200px ;



  }

  button {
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
h1{
  text-align: center;

}

</style>
</html>