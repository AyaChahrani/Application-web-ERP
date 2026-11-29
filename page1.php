<?php
$conn = mysqli_connect('localhost', 'root', '', 'erp');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coté Service</title>

            <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="./img/logo2.png" type="image/svg+xml">


    <link rel="stylesheet" href="css/.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title></title>
    <style>.card{
    
    background-color:#751184;
    padding:20px;
    margin: 10px;
 
    border-radius: 10px;
    box-shadow: 8px 5px 5px #a517ba; ;
}</style>
</head>
<body>
    <div class="container-fluid" id="cont-3"  style="position: fixed;">
        <header id="nav-bar">
          <nav class="navbar navbar-expand-lg navbar-light bg-dark">
            <a class="navbar-brand" href=""  style="color: white; font-weight: 600; margin-top: 15px;"></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon" style="color: white;"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav ml-auto animate__animated animate__bounceInDown" style="padding-right: 50px;">
                <li class="nav-item" >
                  <a class="nav-link" href="index.html" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Accueil</a>
                </li>
                <li class="nav-item" >
                  <a class="nav-link" href="./admin/pageadmine1.php"  style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Admine</a>
                </li>
                <li class="nav-item" >
                  <a class="nav-link" href="./stock/stock.php"  style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">stock</a>
                </li>
                <li class="nav-item" >
                  <a class="nav-link" href="./fournisseur/fournisseur2.php"  style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">fournisseur</a>
                </li>
          
                <li class="nav-item">
                  <a class="nav-link" href="./RH/login_RH.php" style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Ressources humaines</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="./commande/login_gCommande.php" style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">gestion des commandes</a>
                </li>
              
               
              
              </ul>
            </div>
          </nav>
        </header>
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1 style="margin-top: 15px;">DASHBOARD</h1>
                        
                    </div>
                </div>
            </div>

        </section>
         
<div id="main-content" class="container allContent-section py-4">
        <div class="row">
            <div class="col-sm-3">
                <div class="card">
                <i class="fa-solid fa-truck-field-un" style="font-size: 70px;  color:white;"></i>
                                    <h4 style="color:white;">Fournisseurs</h4>
                    <h5 style="color:white;">
                    <?php
                        $sql="SELECT * from fournisseur ";
                        $result2=$conn-> query($sql);
                        $count=0;
                        if ($result2-> num_rows > 0){
                            while ($row=$result2-> fetch_assoc()) {
                    
                                $count=$count+1;
                            }
                        }
                        echo $count;
                    ?></h5>
                </div>
            </div>
        
            <div class="col-sm-3">
            <div class="card">
                    <i class="fa fa-th mb-2" style="font-size: 70px;  color:white;"></i>
                    <h4 style="color:white;">Produits</h4>
                    <h5 style="color:white;">
                    <?php
                       
                       $sql="SELECT * from produit";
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
            </div>
            
            <div class="col-sm-3">
                <div class="card">
                <i class="fa fa-users  mb-2" style="font-size: 70px; color:white;"></i>
                    <h4 style="color:white;">Services</h4>
                    <h5 style="color:white;">
                    <?php
                       
                       $sql="SELECT * from  serviceverif";
                       $result2=$conn-> query($sql);
                       $count=1;
                       if ($result2-> num_rows > 0){
                           while ($row=$result2-> fetch_assoc()) {
                   
                               $count=$count+1;
                           }
                       }
                       echo $count;
                   ?>
                   </h5>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="card">
                <i class="fa-solid fa-boxes-stacked"  style="font-size: 70px; color:white;"></i>
                    <h4 style="color:white;">Stocks</h4>
                    <h5 style="color:white;">
                    <?php
                       
                       $sql="SELECT * from  stock";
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
            </div>
        </div>
        
    </div>
          <!-- JS -->
        <script src="js/jquery-3.2.1.slim.min.js"></script>
        <script src="js/popper.min.js"></script>    
        <script src="js/bootstrap.min.js"></script>  
</body>
</html>