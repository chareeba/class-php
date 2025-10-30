<?php
$connection=new mysqli('localhost','root','','revision',3306);
if($connection->connect_error)
{
    echo "there is an error in connecting to database";
    die();
}
     echo "database is connected";

     if($_SERVER['REQUEST_METHOD']=="POST")
     {
        $name=$_POST['name'];
        $country=$_POST['country'];
        $cnic=$_POST['cnic'];

        // print $name . '</br>' .$cnic . '</br>' .$password . '</br>' .$city . '</br>';
     $sql="insert into register(name,country,cnic)values('$name','$country','$cnic')";
         $result=mysqli_query($connection,$sql);
     if($result==true)
     {
        echo"<script>alert('data is inserted')</script>";
     }
     else{
        echo"<script>alert('data is not inserted')</script>";
     }


    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP create</title>
</head>
<body>
    <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post">
        <label for="name">NAME</label>
       <input type="text" name="name" id="name" placeholder="enter your name">
        </br>
        </br>
       <label for="country">country</label>
       <input type="text" name="country" id="country" placeholder="enter your country">
        </br>
        </br>
       <label for="cnic">cnic</label>
       <input type="text" name="cnic" id="cnic" placeholder="enter your cnic">
        </br>
        </br>
     <input type="submit" value="submit">
    </form>
</body>
</html>