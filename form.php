<?php
$connection=new mysqli('localhost','root','','lab',3306);
     if($connection->connect_error)
     {
        echo 'server connection failed.plz check your mysqli server';
        die();
     }
     else{
        echo "mysqli serve is working fine and connected";
     }
if($_SERVER['REQUEST_METHOD']=="POST")
{
     $name=$_POST['name'];
     $email=$_POST['email'];
     $phone=$_POST['phone'];
     $password=$_POST['password'];

     $sql="insert into users(name,email,phone,password)values('$name','$email','$phone','$password')";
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
    <title>HTML FORM</title>
</head>
<body>
    <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post">

        <label for="name">Name</label>
        <input type="text" name="name" id="name" placeholder="enter your name">
        <label for="email">email</label>
        <input type="text" name="email" id="email" placeholder="enter your email">
        <label for="phone">phone</label>
        <input type="text" name="phone" id="phone" placeholder="enter your phone">
        <label for="password">password</label>
        <input type="text" name="password" id="password" placeholder="enter your password">
    <input type="submit" value="submit">
    </form>
</body>
</html>