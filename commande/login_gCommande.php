<?php
$conn = mysqli_connect('localhost', 'root', '', 'erp');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['submit']))
{
  $email = mysqli_real_escape_string($conn, $_POST['email']); 
  $name = mysqli_real_escape_string($conn, $_POST['name']); 
  $code= mysqli_real_escape_string($conn, $_POST['code']);

    $sql = " SELECT * FROM serviceverif WHERE '$code' = 'A016' && name = '$name' && email = '$email' ";
    $result=mysqli_query($conn,$sql);
    if ($result->num_rows == 1) {
      date_default_timezone_set('Africa/Casablanca');
       $now = date('Y-m-d H:i:s');
       $sql = "UPDATE serviceverif SET last_login='$now' WHERE email='$email'";
       $conn->query($sql);}
    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_array($result);

       /* if ($result->num_rows == 1) {
         date_default_timezone_set('Africa/Casablanca');
         $now = date('Y-m-d H:i:s');
         $sql = "UPDATE serviceverif SET last_login='$now' WHERE id_service = '$code'";
         $conn->query($sql);
     }*/
?>
<?php
      
        header("location:gestion_commande.php");
      
    }else{

        $error[] = 'Email ou mot de passe incorrect!';
     }
     }
?>
<!DOCTYPE html>
<!-- Coding By CodingNepal - youtube.com/codingnepal -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Connexion gestion de commande</title>
            <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="../img/logo2.png" type="image/svg+xml">

<style>@import url('https://fonts.googleapis.com/css2?family=Noto+Sans:wght@700&family=Poppins:wght@400;500;600&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}
body{
  margin: 0;
  padding: 0;
  background: linear-gradient(120deg,#2980b9, #8e44ad);
  height: 100vh;
  overflow: hidden;
}
.center{
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 400px;
  background: white;
  border-radius: 10px;
  box-shadow: 10px 10px 15px rgba(0,0,0,0.05);
}
.center h1{
  text-align: center;
  padding: 20px 0;
  border-bottom: 1px solid silver;
}
.center form{
  padding: 0 40px;
  box-sizing: border-box;
}
form .txt_field{
  position: relative;
  border-bottom: 2px solid #adadad;
  margin: 30px 0;
}
.txt_field input{
  width: 100%;
  padding: 0 5px;
  height: 40px;
  font-size: 16px;
  border: none;
  background: none;
  outline: none;
}
.txt_field label{
  position: absolute;
  top: 50%;
  left: 5px;
  color: #adadad;
  transform: translateY(-50%);
  font-size: 16px;
  pointer-events: none;
  transition: .5s;
}
.txt_field span::before{
  content: '';
  position: absolute;
  top: 40px;
  left: 0;
  width: 0%;
  height: 2px;
  background: #2691d9;
  transition: .5s;
}
.txt_field input:focus ~ label,
.txt_field input:valid ~ label{
  top: -5px;
  color: #2691d9;
}
.txt_field input:focus ~ span::before,
.txt_field input:valid ~ span::before{
  width: 100%;
}
.pass{
  margin: -5px 0 20px 5px;
  color: #a6a6a6;
  cursor: pointer;
}
.pass:hover{
  text-decoration: underline;
}
input[type="submit"]{
  width: 100%;
  height: 50px;
  border: 1px solid;
  background: #2691d9;
  border-radius: 25px;
  font-size: 18px;
  color: #e9f4fb;
  font-weight: 700;
  cursor: pointer;
  outline: none;
}
input[type="submit"]:hover{
  border-color: #2691d9;
  transition: .5s;
}
.signup_link{
  margin: 30px 0;
  text-align: center;
  font-size: 16px;
  color: #666666;
}
.signup_link a{
  color: #2691d9;
  text-decoration: none;
}
.signup_link a:hover{
  text-decoration: underline;
}
.error_message {
  color: #FF0000; /* Red color for the error message */
  font-size: 14px;
  text-align: center;
  margin-bottom: 20px;
}
</style>
</head>
  <body>
    <div class="center">
      <h1>Connexion gestion de commande</h1>
      <div class="error_message">
            <?php
            if(isset($error)) {
                foreach($error as $err) {
                    echo $err . "<br>";
                }
            }
            ?>
        </div>
      <form method="POST" >
        <div class="txt_field">
          <input type="text" name="email"  required>
          <span></span>
          <label>Email</label>
        </div>
        <div class="txt_field">
          <input type="text" name="name"  required>
          <span></span>
          <label>Nom</label>
        </div>
        <div class="txt_field" >
          <input type="password" name="code" required>
          <span></span>
          <label>Code service</label>
        </div>
        <input type="submit" name="submit" value="Connexion">
        <div class="signup_link">      
        </div>
      </form>
    </div>
    </form>
    </div>
  </body>
</html>