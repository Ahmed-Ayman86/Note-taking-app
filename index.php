<?php

session_start();

include("connection.php");
include("functions.php");

$user_data = check_login($con);



if (isset($_POST['submit'])) {
    
    
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $content = mysqli_real_escape_string($con, $_POST['content']);
    

    $usr_id = $user_data['user_id'];


    $query = "INSERT INTO note (user_id, title, content) VALUES ('$usr_id', '$title', '$content')";
    

    if (mysqli_query($con, $query)) {
     
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
     
        echo "Error: " . mysqli_error($con);
    }
}

?>

<html>  

<head>

</head>
<body>
<a href="logout.php">log out</a> <br><br>
hello,<?php echo $user_data['user_name'] ; ?>

<div class="container">
    

    <form method="post" action="index.php" >
      <div class="form-group md-col-5 text center">
        <label for="exampleEmail">Title</label>
        <input type="text" class="form-control" name="title" id="exampleEmail" aria-describedby="emailHelp" required>
      
        <label for="controltext">Content</label>
        <textarea class="form-control" name="content" id="examplecontent" rows="3"></textarea>
        </div>

       
       <button type="submit" class="btn-input" name="submit"  >Submit</button>

     </form>
</div>

<div class="container">
<table class="table">
<thead>
  <tr>
    <th scope="col">id</th>
    <th scope="col">title</th>
    <th scope="col">content</th>
    <th scope="col">action</th>
  </tr>
</thead>
<tbody>
<tbody>
<?php
  
    $usr_id = $user_data['user_id']; 

   
    $sql = "SELECT * FROM note WHERE user_id = '$usr_id' "; 
    $result = mysqli_query($con, $sql);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['not_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['content']); ?></td>
                    <td>
                        <a href="index.php?delete_id=<?php echo $row['not_id']; ?>" 
                           onclick="return confirm('Are you sure?')" 
                           style="color: red;">Delete</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='4'>No notes found in database </td></tr>";
        }
    } else {
        echo "<tr><td colspan='4'>Error: " . mysqli_error($con) . "</td></tr>";
    }

if (isset($_GET['delete_id'])) {
    $id_to_delete = mysqli_real_escape_string($con, $_GET['delete_id']);
    $current_user = $user_data['user_id'];

   
    $delete_sql = "DELETE FROM note WHERE not_id = '$id_to_delete' AND user_id = '$current_user'";

    if (mysqli_query($con, $delete_sql)) {
        
        header("Location: index.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
}
?>
</tbody>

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
    max-width: 800px; 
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
    
    width: 250px;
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


.table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.table th, .table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

h3{
  align-self: flex-start; 
  margin: 0;  
}      
.login{
  margin: 20px;
 align-self: flex-start;
 text-align: left;
 color: #000;
}
</style>
</html>