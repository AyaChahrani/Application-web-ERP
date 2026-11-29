<?php
error_reporting(0); // Suppress error reporting on production
$conn = mysqli_connect('localhost', 'root', '', 'erp');


if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    // Sanitize and validate inputs
    $id_fournisseur = mysqli_real_escape_string($conn, $_POST['id_fournisseur']);
    $nom_entreprise= mysqli_real_escape_string($conn, $_POST['nom_entreprise']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $tel = mysqli_real_escape_string($conn, $_POST['tel']);
    $adresse = mysqli_real_escape_string($conn, $_POST['adresse']);
    $logo = $_FILES['logo']['name'];
    $product_image_tmp_name = $_FILES['logo']['tmp_name'];
    $product_image_folder1 = '../img/' . $logo;
  
    if (empty($nom_entreprise)  || empty($email) || empty($tel) || empty($adresse)) {
        $message[] = 'Please fill out all fields';
    } else {
        $date_debut = date('Y-m-d H:i:s');
        // Use prepared statement for inserting data
        $insert = "INSERT INTO fournisseur(id_fournisseur, nom_entreprise, email, tel, adresse, logo, date_debut) VALUES ('$id_fournisseur', '$nom_entreprise', '$email', '$tel', '$adresse', '$logo','$date_debut')";
        $upload = mysqli_query($conn, $insert);
        if ($upload) {
            move_uploaded_file($product_image_tmp_name, $product_image_folder1);
            $message[] = 'New supplier added successfully';
        } else {
            $message[] = 'Could not add the supplier';
        }
        header('location:fournisseur_admin.php');
  
        mysqli_stmt_close($upload);
    }
  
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<!------------------  Custom css------------------>

<link rel="stylesheet" href="../css/style.css">

<!------------------  Fonts CDN ------------------>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        
        #footersection{
            margin-top:25%;
        }

 

        @import url('https://fonts.googleapis.com/css?family=Montserrat|Open+Sans|Roboto');
.filter{
 position: absolute;
 left: 0;
 top: 0;
 bottom: 0;
 right: 0;
 z-index: 1;
 background: rgb(233,76,161);
background: -moz-linear-gradient(90deg, rgba(233,76,161,1) 0%, rgba(199,74,233,1) 100%);
background: -webkit-linear-gradient(90deg, rgba(233,76,161,1) 0%, rgba(199,74,233,1) 100%);
background: linear-gradient(90deg, rgba(233,76,161,1) 0%, rgba(199,74,233,1) 100%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr="#e94ca1",endColorstr="#c74ae9",GradientType=1);
opacity: .7;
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
    margin-top: 10px;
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
.container{ margin-top: 60px;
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

     /* CSS animation for the form */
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
        .form-container {
            animation: slideIn 0.5s ease forwards;
        }

        /* Additional styles for hiding and showing the form */
        .form-hidden {
            display: none;
        }

 .btn-demande{
    background-color: #1a75ff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 150px;
    padding: 10px 20px;
    font-size: 20px;
    cursor: pointer;
    font-size: 13px;
    text-decoration: none;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.btn-demande:hover {
    background-color: #0052cc;
    transform: scale(1.05); /* Scale up the button on hover */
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
       <a class="navbar-brand" style="color: white; font-weight: 600; margin-top: 15px;">Bienvenue  <?php  echo $_['nom'] ?></b>  </a>
         <!-- <a class="navbar-brand" type="button" style="color: white; font-weight: 600; margin-top: 15px;">Connection</a>-->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon" style="color: white;"></span>
            </button>
            <ul class="navbar-nav ml-auto animate__animated animate__bounceInDown" style="padding-right: 50px;">

                </li>
                <li class="nav-item" >
                  <a class="nav-link" href="../produit/produit.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">produits</a>
                </li>
                <li class="nav-item" >
                  <a class="nav-link" href="NosDemande.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Nos demandes</a>
                </li>
                <li class="nav-item" >
                  <a class="nav-link" href="fournisseur2.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">deconnexion &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
                </li>

            
              
                <button class="add-button" name="add_fournisseur"> + </button>

                
              </ul>
            </div>
          </nav>
        </header>
      
        <div class="content">         
<div class="form-container" style="display: none;">
    <form method="POST" action="" enctype="multipart/form-data">
        <!-- ... Your form inputs ... -->
        <input type="text" name="nom_entreprise" placeholder="Nom de l'entreprise" required>
        <input type="email" name="email" placeholder="email" required>
        <input type="number" name="tel" placeholder=" tel" required>
        <input type="text" name="adresse" placeholder=" adresse" required>
        <input type="file" accept="image/png, image/jpeg, image/jpg" name="logo">
        <button type="submit" name="submit" class="sub">Submit</button>
    </form>
</div>

</div>


<section style="padding-top:50px; padding-botton:50px">
            <div class="container">
          <h2 >Liste des Fournisseurs</h2>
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
                              <th></th> 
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
                             <td>
           <a href="demande.php?edit=<?php echo $row['id_fournisseur']; ?>" ><button class="btn-demande"><i class="fas fa-edit"></i> demandé </button> </a>
                          </td>
                          </tr>
                       <?php $i++; } ?>
                          </table>
               </div>
              </div>
        </section>
<script>
 
        var addButton = document.querySelector('.add-button');
var formContainer = document.querySelector('.form-container');

addButton.addEventListener('click', function () {
    if (formContainer.style.display === 'none' || formContainer.style.display === '') {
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
</body>
</html>