<?php
$conn = mysqli_connect('localhost', 'root', '', 'erp');

if (!$conn) {
    die('La connexion à la base de données a échoué : ' . mysqli_connect_error());
}

if (isset($_POST['livrai'])) {
  $id_demande = $_POST['id_demande'];
  $deliveryDate = date('Y-m-d H:i:s');

  // Update the database with the new status and delivery date
  $updateQuery = "UPDATE demande SET approve_status = 'Delivered', date_recu = '$deliveryDate' WHERE id_demande = $id_demande";

  if (mysqli_query($conn, $updateQuery)) {
      // The update was successful

      // Retrieve the delivered item information from demande
      $selectQuery = "SELECT * FROM demande WHERE id_demande = $id_demande";
      $result = mysqli_query($conn, $selectQuery);
      $row = mysqli_fetch_assoc($result);

      // Check if the id_produit already exists in stock
      $id_produit = $row['id_produit'];
      $selectStockQuery = "SELECT * FROM stock WHERE id_produit = $id_produit";
      $resultStock = mysqli_query($conn, $selectStockQuery);

      if (mysqli_num_rows($resultStock) > 0) {
          // id_produit already exists, update quantite
          $updateStockQuery = "UPDATE stock SET quantite = quantite + {$row['quantite']} WHERE id_produit = $id_produit";
          mysqli_query($conn, $updateStockQuery);
      } else {
          // Insert the delivered item information into stock
          $nom_entreprise = $row['nom_entreprise'];
          $quantite = $row['quantite'];
          $prix = $row['prix'];

          $insertStockQuery = "INSERT INTO stock (id_produit, nom_entreprise, quantite, prix, date)
                              VALUES ('$id_produit', '$nom_entreprise', '$quantite', '$prix', '$deliveryDate')";

          if (mysqli_query($conn, $insertStockQuery)) {
              echo "Data inserted into stock successfully.";
          } else {
              echo "Error inserting data into stock: " . mysqli_error($conn);
          }
      }

      header('Location:NosDemande.php');
      exit;
  } else {
      // The update failed
      echo json_encode(['success' => false]);
      exit;
  }
}
if (isset($_POST['bonc'])) {
  header('Location:facture4.php');
       exit;}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Demandes</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

      <!------------------  Bootstrap css ------------------>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<!------------------  FontAwesome CDN ------------------>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!------------------  Custom css------------------>

<link rel="stylesheet" href="../css/style.css">

<!------------------  Fonts CDN ------------------>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        
        #footersection{
            margin-top:25%;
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
    margin-top: 80px;
    width:80%;
}

td, th {
    padding: 8px 15px;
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
.bon-commande-btn {
    background-color: #007bff; /* Set your desired background color */
    color: #fff; /* Set the text color */
    padding: 0.5px 16px; /* Set padding to give some space around the text */
    border: none; /* Remove border */
    border-radius: 10px; /* Add rounded corners */
    font-size: 13px; /* Set font size */
    cursor: pointer; /* Change cursor on hover */
}

.bon-commande-btn:hover {
    background-color: #0056b3; /* Change background color on hover */
}


    </style>
</head>
<body>
<div class="container-fluid" id="cont-3"  style="position: fixed;">
        <header id="nav-bar" class="nav-bar">
          <nav class="navbar navbar-expand-lg navbar-light bg-dark">
       <a class="navbar-brand" style="color: white; font-weight: 600; margin-top: 15px;">Nos Demandes</a>
         <!-- <a class="navbar-brand" type="button" style="color: white; font-weight: 600; margin-top: 15px;">Connection</a>-->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon" style="color: white;"></span>
            </button>
            <ul class="navbar-nav ml-auto animate__animated animate__bounceInDown" style="padding-right: 50px;">
                </li>
                <li class="nav-item" >
                  <a class="nav-link" href="fournisseur_admin.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">retourner! &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
                </li>
              </ul>
            </div>
          </nav>
        </header>
</div>
<section style="padding-top:50px; padding-botton:50px">
        <div class="container">
            <div class="row">
           
            <?php
      $select = mysqli_query($conn, "SELECT * FROM demande ");
      ?>
<section class="table__body">
                          <table>
       <thead>
   <tr>    
                <th>N°</th>
               <th>nom du produit</th>
               <th>fournisseur</th>
               <th>Quantité</th>
                <th>prix du produit</th>
               <th>Prix total</th>
               <th>Date de demande</th>
               <th>status</th>
               <th>Date recu</th>
               <th>Action</th>
               
            </tr>
            </thead>
            <?php
               
            $select = mysqli_query($conn, "SELECT * FROM demande ");
  
            $i = 1;
            while ($row = mysqli_fetch_assoc($select)) {
             
                // Determine the button class and text based on the status
                $buttonClass = ($row['approve_status'] === 'Delivered') ? 'btn-success' : 'btn-danger';
                $buttonText = ($row['approve_status'] === 'Delivered') ? ' Livré' : 'livrai';
                ?>
                <tr>
        <td><?php echo $i 
        
        ?></td>
   <td><?php echo $row['nom_produit']; ?></td>
   <td><?php echo $row['nom_entreprise']; ?></td>
   <td><?php echo $row['quantite']; ?></td>
   <td><?php echo $row['prix']; ?> DH</td>
   <td><?php echo $row['prix_total']; ?> DH</td>
   <td><?php echo $row['date']; ?></td>
   <td><?php echo $row['approve_status'];?></td>
   <td><?php echo $row['date_recu'];?></td>
   <td>
   <form method="post" action="">
                            <input type="hidden" name="id_demande" value="<?php echo $row['id_demande']; ?>">
                            <button type="submit" class="btn <?php echo $buttonClass; ?>" name="livrai" style="color: white;  padding: 3px 30px;">
                                <?php echo $buttonText; ?>
                            </button>
                        </form>
                        <form method="GET" action="facture4.php">
                            <input type="hidden" name="id_demande" value="<?php echo $row['id_demande']; ?>">
                            <button type="submit" class="bon-commande-btn" name="bonc" style="color: white;">bon commande
                            </button></form>
                      
                      </td></tr>
         <?php $i++; } ?>
              
         </table>

            </div>
</div>
</section>
</body>
</html>
