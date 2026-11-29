<?php

$conn = mysqli_connect('localhost', 'root', '', 'erp') or die('connection failed');
session_start();

if(isset($_POST['login'])){

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $password = mysqli_real_escape_string($conn, md5($_POST['password']));

   $select = mysqli_query($conn, "SELECT * FROM `client` WHERE email = '$email' AND password = '$password'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $row = mysqli_fetch_assoc($select);
      if ($select->num_rows == 1) {
         date_default_timezone_set('Africa/Casablanca');
          $now = date('Y-m-d H:i:s');
          $sql = "UPDATE client SET last_login='$now' WHERE email='$email'";
          $conn->query($sql);}
         
      $_SESSION['user_id'] = $row['id_client'];
      header('location:index1.php');
   }else{
      $message[] = 'Email ou mot de passe incorrect!';
   }
}

if(isset($_POST['register'])){

   $nom = mysqli_real_escape_string($conn, $_POST['nom']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $password = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpassword = mysqli_real_escape_string($conn, md5($_POST['cpassword']));
   $tel = mysqli_real_escape_string($conn, md5($_POST['tel']));
   $adresse = mysqli_real_escape_string($conn, md5($_POST['adresse']));

   $select = mysqli_query($conn, "SELECT * FROM `client` WHERE email = '$email' AND password = '$password'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $message[] = "l'utilisateur existe déjà!";
   }else{
      mysqli_query($conn, "INSERT INTO `client`(adresse,nom,tel, email, password) VALUES('$adresse','$nom','$tel', '$email', '$password')") or die('query failed');
      $message[] = 'registered successfully!';
      header('location:login2.php');
   }

}
?>
<!DOCTYPE html>
<!-- Created by CodingLab |www.youtube.com/c/CodingLabYT-->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
   <title> Connexion</title>
         <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="../img/logo2.png" type="image/svg+xml">

    <!-- Fontawesome CDN Link -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <style>.error_message {
  color: #FF0000; /* Red color for the error message */
  font-size: 14px;
  text-align: center;
  margin-bottom: 20px;
}

body{
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #7d2ae8;
  padding: 18px;
}
.container{
  position: relative;
  max-width: 900px;
  width: 100%;
  background: #fff;
  padding: 4px 20px;
  box-shadow: 0 5px 10px rgba(0,0,0,0.2);
  perspective: 2700px;
}

.btn-home {
  display: inline-block;
  padding: 10px 20px;
  font-weight: bold;
  text-align: center;
  text-decoration: none;
  cursor: pointer;
  border: none;
  border-radius: 30px;
  background-color: #7d2ae8;
  color: #fff;
  transition: background-color 0.3s;
}

.btn-home:hover {
  background-color: #0056b3;
}

.btn-home:active {
  background-color: #004080;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.btn-home {
  /* ... (previous styles) */
  animation: fadeIn 0.5s;
}
</style>
   </head>
<body>
  <div class="container">
  
    <input type="checkbox" id="flip">
    <div class="cover">
      <div class="front">
        <img src="images/frontImg.jpg" alt="">
        <div class="text">
          <br>
          <span class="text-1">La passerelle vers  <br>la qualité et l'efficacité </span>
          <span class="text-2">Connecter, livrer, exceller</span>
          <br>
          <a href="../index.html" class="btn-home"><i class="fa fa-home" aria-hidden="true">Acueil</i></a>

        </div>
      </div>
      <div class="back">
        <img class="backImg" src="images/backImg.jpg" alt="">
        <div class="text">
          <span class="text-1">Complete miles of journey <br> with one step</span>
          <span class="text-2">Let's get started</span>
        </div>
      </div>
    </div>
    <div class="forms">

        <div class="form-content">
          <div class="login-form"> 
            <div class="title">
                Se connecter
            </div>
            <div class="error_message">
            <?php
            if(isset($error)) {
                foreach($error as $err) {
                    echo $err . "<br>";
                }
            }
            ?>
        </div>
          <form action="#"  method="post">
            <div class="input-boxes">
              <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="text" name="email" placeholder="Entrer email" required>
              </div>
              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Entrer mot de pass" required>
              </div>
              <div class="button input-box">
          
              <input type="submit" name="login" class="btn" value="connexion">
              </div>
              <div class="text sign-up-text">Vous n'avez pas de compte ? <label for="flip">S'inscrire</label></div>
            </div>
        </form>
      </div>
        <div class="signup-form">
          <div class="title">S'inscrire</div>
          <div class="error_message">
            <?php
            if(isset($message)) {
                foreach($message as $mes) {
                    echo $mes . "<br>";
                }
            }
            ?>
        </div>
        <form action="#"  method="post">
            <div class="input-boxes">
              <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="text" name="nom" required placeholder="Entrer votre nom">
              </div> 
              <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="number" name="tel" required placeholder="Télephone:">
              </div>
              <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="text" name="adresse" required placeholder="Entrer votre adresse">
              </div> 
              <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" required placeholder="entrer email">          
                </div>
              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" required placeholder="entrer mot de pass" >
              </div>
              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="cpassword" required placeholder="confirm mot de pass" class="box">
              </div>
              <div class="button input-box">
              <input type="submit" name="register" class="btn" value="register now">
              </div>
              <div class="text sign-up-text">Vous avez déjà un compte? <label for="flip">Connecté</label></div>
            </div>
      </form>
    </div>
    </div>
    </div>
  </div>
</body>
</html>
