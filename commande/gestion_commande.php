<?php
$conn = mysqli_connect('localhost', 'root', '', 'erp');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de commande</title>
            <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="../img/logo2.png" type="image/svg+xml">

    <link rel="stylesheet" href="css/.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title></title>
    <style>
    .card{
    
    background-color:#751184;
    padding:20px;
    margin: 10px;
    border-radius: 10px;
    box-shadow: 8px 5px 5px #a517ba; ;
}

</style>
</head>
<body>
    <div class="container-fluid" id="cont-3"  style="position: fixed;">
        <header id="nav-bar">
          <nav class="navbar navbar-expand-lg navbar-light bg-dark">
          <a class="navbar-brand" href=""  style="color: white; font-weight: 600; margin-top: 15px;">Gestion des commandes</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon" style="color: white;"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav ml-auto animate__animated animate__bounceInDown" style="padding-right: 50px;">
                <li class="nav-item" >
                  <a class="nav-link" href="../page1.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Deconnexion!</a>
                </li>
                <li class="nav-item" >
                  <a class="nav-link" href="../admin/pageadmin1.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Admine</a>
                </li>
                <li class="nav-item" >
                  <a class="nav-link" href="../stock/stock.php"  style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">stock</a>
                </li>
              
                <li class="nav-item" >
                  <a class="nav-link" href="../fournisseur/fournisseur2.php"  style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">fournisseur</a>
                </li>
              
               
                <li class="nav-item">
                  <a class="nav-link" href="../RH/login_RH.php" style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Ressources humaines</a>
                </li>
            
              </ul>
            </div>
          </nav>
        </header>

        <div id="main-content" class="container allContent-section py-4">
        <div class="row">
        <div class="col-sm-3">
                <div class="card"> 
                     <a class="nav-link" href="commande.php" style="color: white;">
                <i class="fa fa-users  mb-2" style="font-size: 70px; color:white;"></i>
              <h4>Commande</h4>
                    <h5 style="color:white;">
                    <?php
                       
                       $sql="SELECT * from commande";
                       $result2=$conn-> query($sql);
                       $count=0;
                       if ($result2-> num_rows > 0){
                           while ($row=$result2-> fetch_assoc()) {
                   
                               $count=$count+1;
                           }
                       }
                       echo $count;
                   ?>
                   </h5>
                </div>
            </div></a>
            <div class="col-sm-3">
                <div class="card">
 <a class="nav-link" href="client.php" style="color: white;">
                <i class="fa fa-users  mb-2" style="font-size: 70px; color:white;"></i>
                   <h4>Client</h4>
                    <h5 style="color:white;">
                    <?php
                       
                       $sql="SELECT * from  client";
                       $result2=$conn-> query($sql);
                       $count=0;
                       if ($result2-> num_rows > 0){
                           while ($row=$result2-> fetch_assoc()) {
                   
                               $count=$count+1;
                           }
                       }
                       echo $count;
                   ?>
                   </h5>
                </div>
            </div></a>
                    </div></div>
                  <!-- JS -->
                  <script src="js/jquery-3.2.1.slim.min.js"></script>
                  <script src="js/popper.min.js"></script>    
                  <script src="js/bootstrap.min.js"></script>  
          </body>
          </html>