<?php 
session_start();					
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


	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

      <!------------------  Bootstrap css ------------------>

<link rel="stylesheet" href="css/bootstrap.min.css">

<!------------------  FontAwesome CDN ------------------>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!------------------  Custom css------------------>

<link rel="stylesheet" href="css/style.css">

<!------------------  Fonts CDN ------------------>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<link href=' https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css' rel='stylesheet'>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        
        #footersection{
            margin-top:25%;
        }

        table img {
  max-width: 50px;
  height: auto;
  border-radius: 100px;
}
table{
 position: absolute;
 z-index: 2;
 left: 50%;
 top: 50%;
 transform: translate(-50%,-50%);
 width: 80%; 
 border-collapse: collapse;
 border-spacing: 0;
 box-shadow: 0 2px 15px rgba(64,64,64,.7);
 border-radius: 12px 12px 0 0;
 overflow: hidden;

}
td , th{
 padding: 15px 20px;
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
.add-button {
    background-color: #a517ba;
    color: white;
    padding: 10px 30px;
    border: none;
    border-radius: 150px;
    font-size: 1.5rem;
    cursor: pointer;
    position: fixed;
    top: 10px;
    right: 10px;
    z-index: 999;
}
.form-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    background-color: rgba(244, 244, 244, 0.8); /* Adjust the alpha (0.8) for transparency */
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    text-align: center;
    margin-top: 20px;
    position: absolute;
    z-index: 999;
    left: 50%;
    transform: translateX(-50%);
    display: none;
}

.form-container h2 {
    color: #2a2185;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.form-container input {
    display: block;
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 1rem;
}

.form-container button {
    background-color: #a41688;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 1.2rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.form-container button:hover {
    background-color: #1a166c;
}

@keyframes slideIn {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        /* Apply the animation to the form */
        #add-form-container {
            animation: slideIn 0.5s ease forwards;
        }
        /* Additional styles for hiding and showing the form */
        .form-hidden {
            display: none;
        }

/* Styles for the search input and results */
.search-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.searchx {
    position: relative;
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 60px;
    transition: 0.5s;
    box-shadow: 0 0 0 1px var(--middle-blue-green);
    overflow: hidden;
}

.searchx.active {
    z-index: 3;
    width: 560px;
}

.search-input {
    position: relative;
    width: 560px;
    height: 60px;
    left: 60px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.search-input input {
    position: absolute;
    top: 0;
    width: 100%;
    height: 100%;
    border: none;
    outline: none;
    font-size: 18px;
    padding: 10px 0;
}

.search-icon {
    position: absolute;
    top: 0;
    left: 0;
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 60px;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 999;
    cursor: pointer;
}

.clear {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    cursor: pointer;
    display: none; /* Hidden by default */
    width: 15px;
    height: 15px;
    justify-content: center;
    align-items: center;
}

/* Search results container */
#search-results {
    position: absolute;
    top: 140px;
    left: 0;
    width: 50%;
    background-color: white;
    border: 1px solid #ccc;
    border-radius: 5px;
    z-index: 999; /* Ensure the search results appear above other elements */
    margin-top: 0px;
    max-height: 400px;
    width: 500px;
    overflow-y: scroll;
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
}

#search-results::-webkit-scrollbar {
    display: none;
}

/* Styling for search product images */
.searchproduct {
    background-color: rgb(246, 246, 246);
    color: black;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}



.searchproduct:hover {
    transition: 0.5s;
    transform: scale(1.25);
}

/* Styling for the search results links */
.searchbox-link:hover {
    text-decoration: none;
}

/* Additional styles for clearing search input */
.clear::before {
    position: absolute;
    content: '';
    width: 1px;
    height: 15px;
    background: var(--middle-blue-green);
    transform: rotate(45deg);
}

.clear::after {
    position: absolute;
    content: '';
    width: 1px;
    height: 15px;
    background: var(--middle-blue-green);
    transform: rotate(315deg);
}

.search-icon::before {
    content: '';
    position: absolute;
    width: 15px;
    height: 15px;
    border: 3px solid var(--middle-blue-green);
    border-radius: 50%;
    transform: translate(-4px, -4px);
}

/* Animation for the search input */
@keyframes slideIn {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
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
<div class="container-fluid" id="cont-3"  style="position: fixed;">
        <header id="nav-bar" class="nav-bar">
          <nav class="navbar navbar-expand-lg navbar-light bg-dark">
       <a class="navbar-brand" style="color: white; font-weight: 600; margin-top: 15px;">Produit</a>
         <!-- <a class="navbar-brand" type="button" style="color: white; font-weight: 600; margin-top: 15px;">Connection</a>-->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon" style="color: white;"></span>
            </button>
           
            <ul class="navbar-nav ml-auto animate__animated animate__bounceInDown" style="padding-right: 50px;">
                </li>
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
                <li class="nav-item" >
                  <a class="nav-link" href="fournisseur_admin.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">retourner! &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
                </li>
                <button class="add-button" name="add_fournisseur"> + </button>
              </ul>
            </div>
          </nav>
        </header>
<section style="padding-top:50px; padding-botton:50px">
<div class="containers">
	
  <?php
  $conn = mysqli_connect('localhost', 'root', '', 'erp');
  
  if (!$conn) {
      die('La connexion à la base de données a échoué : ' . mysqli_connect_error());
  }
  
if (isset($_GET['id_produit'])) {
$select_product = mysqli_query($conn, "SELECT nom_produit, image, prix ,nom_entreprise FROM produit WHERE id_produit = '{$_GET['id_produit']}'") or die('query failed');
if (mysqli_num_rows($select_product) > 0) {
  while ($fetch_product = mysqli_fetch_assoc($select_product)) {
    $nom_produit = $fetch_product['nom_produit'];
    $prix = $fetch_product['prix'];
    $image = $fetch_product['image'];
    $nom_entreprise = $fetch_product['nom_entreprise'];

  }
}
?>
<div class="container">

<div class="row">
  
<section class="table__body">
                          <table>
       <thead>
   <tr>          <th>action</th>
               <th>image du produit</th>
               <th>nom du produit</th>
               <th>prix du produit</th>
               <th>fournisseur</th>
               
            </tr>
            </thead>
            <tr>
                <td>
   <a href="update.php?edit=<?php echo $row['id_produit'];?>" class="btn" style="background-color:rgb(12, 159, 12); color:white;"> <i class="fas fa-edit"></i>modifier </a>
</td>
   <td><img src="../img/<?php echo $image; ?>" height="100" alt=""></td>
   <td><?php echo $nom_produit; ?></td>
   <td><?php echo $prix; ?> DH</td>
   <td><?php echo $nom_entreprise; ?></td>

   </tr>
	
    </div>
    </table>

</div>
</div>
</section>
<br><br><br><br><br>
    <?php

  mysqli_close($conn);
} else {
  echo 'Product ID not set.';
}
?>


<script>
        var addButton = document.querySelector('.add-button');
        var formContainer = document.getElementById('add-form-container');

        addButton.addEventListener('click', function () {
            if (formContainer.style.display === 'none') {
                formContainer.style.display = 'block';
            } else {
                formContainer.style.display = 'none';
            }
        });
    </script>
    <script>
      (function($) {
  $('.alert .close ').click(function() {
    $(this).parent().fadeOut();
  });
})(jQuery);
  </script>
  
