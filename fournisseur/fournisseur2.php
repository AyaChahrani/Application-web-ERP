<?php

$conn = mysqli_connect('localhost', 'root', '', 'erp');
session_start();


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fournisseur</title>

            <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="../img/logo2.png" type="image/svg+xml">

      <!------------------  Bootstrap css ------------------>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<!------------------  FontAwesome CDN ------------------>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<!------------------  Custom css------------------>

<link rel="stylesheet" href="../css/style.css">

<!------------------  Fonts CDN ------------------>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        
        
       
        #footersection {
            margin-top: 25%;
        }


table img {
  max-width: 50px;
  height: auto;
  border-radius: 100px;
}
table {
    max-height: 400px; 
    overflow-y: scroll; 
    border-collapse: collapse;
    border-spacing: 0;
    box-shadow: 0 2px 15px rgba(64, 64, 64, .7);
    border-radius: 12px 12px 0 0;
    overflow: hidden;
    margin-top: 90px;
    width:80%;
}

td, th {
    padding: 10px 20px;
    text-align: center;
}
th{
 background-color: #ba68c8;
 color: #fafafa;
 font-family: 'Open Sans',Sans-serif;
 font-weight: 200;
 text-transform: uppercase;

}
tr{
 width: 100%;
 background-color: #fafafa;
 font-family: 'Montserrat', sans-serif;
}
tr:nth-child(even){
 background-color: #eeeeee;
}
/* Apply the animation to the form */
#add-form-container {
    animation: slideIn 0.5s ease forwards;
}

/* Additional styles for hiding and showing the form */
.form-hidden {
    display: none;
}
/* Styling for the Google Translate dropdown */
#google_element {
    display: inline-block;
    position: relative;
    margin-top: 20px;
}

/* Style the dropdown button */
.goog-te-gadget {
    background-color:#62166c;
    color: white !important;
    border: none;
    border-radius: 5px;
    padding: 5px 10px;
    font-size: 14px;
    cursor: pointer;
    outline: none;
}

/* Style the language dropdown list */
.goog-te-menu-value {
    color: #333;
    background-color: white;
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 5px;
}

/* Style the language dropdown options */
.goog-te-menu2-item {
    padding: 5px;
    cursor: pointer;
    font-size: 14px;
}

/* Style the selected language text */
.goog-te-menu2-value {
    font-size: 14px;
}

/* Style the hover effect for language options */
.goog-te-menu2-item:hover {
    background-color: #1a166c;
    color: white !important;
}

    </style>
</head>

<body>
 

    <div class="container-fluid" id="cont-3" style="position: fixed;">
        <header id="nav-bar" class="nav-bar">
            <nav class="navbar navbar-expand-lg navbar-light bg-dark">
           <!-- <a class="navbar-brand" type="button" style="color: white; font-weight: 600; margin-top: 15px;">Connection</a>-->
                          
   <a class="nav-link" href="login_fournisseur.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">  <i class="fa-solid fa-right-to-bracket" style="color: #ffffff;"></i> Connexion</a>
              
              <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="color: white;"></span>
              </button>
              <ul>
                <div id="google_element"></div>
                    <script src=
            "http://translate.google.com/translate_a/element.js?cb=loadGoogleTranslate"></script> 
<script>
    function loadGoogleTranslate(){
        new google.translate.TranslateElement("google_element");
    }
</script>
</ul>
              <ul class="navbar-nav ml-auto animate__animated animate__bounceInDown" style="padding-right: 50px;">
                  <li class="nav-item" >
                    <a class="nav-link" href="../page1.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Retourner!</a>
                  </li>
                 
                  <li class="nav-item" >
                    <a class="nav-link" href="../stock/stock.php"  style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">stock</a>
                  </li>
                
                  <li class="nav-item">
                    <a class="nav-link" href="../RH/login_RH.php" style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Ressources humaines</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="../commande/login_gCommande.php" style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Gestion des commandes</a>
                  </li>
                
                </ul>
              </div>
            </nav>
          </header>
    
        <section style="padding-top:50px; padding-botton:50px">
            <div class="container">
                <div class="row">
                    <?php
                    $select = mysqli_query($conn, "SELECT * FROM fournisseur");
                    ?>
                      <section class="table__body">
                          <table>
                              <thead>
                                  <tr>
                          <th>N°</th>
                             <th>Nom de l'entreprise </th>
                             <th>Email </th>
                             <th> Tel </th>
                             <th>Adresse </th> 
                             <th>Date debut</th>
                              <th>Logo</th>  
                          </tr>
                          </thead>

                          <?php  $i = 1; while($row = mysqli_fetch_assoc($select)){ ?>  
                          <tr>              
                               <td><?php echo $i ?></td>
                             <td><?php echo $row['nom_entreprise']; ?></td>
                             <td><?php echo $row['email']; ?> </td>
                             <td>0<?php echo $row['tel']; ?></td>
                             <td><?php echo $row['adresse']; ?></td>
                             <td><?php echo $row['date_debut']; ?></td>
                             <td><img src="../img/<?php echo $row['logo']; ?>" height="100" alt=""></td>
                          </tr>
                       <?php $i++; } ?>
                          </table>
               </div>
              </div>
        </section>

 
    </div>
 
</body>

</html>
