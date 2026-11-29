<?php
$conn = mysqli_connect('localhost', 'root', '', 'erp');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if (isset($_POST['bonliv'])) {
  header('Location:bonliv.php');
       exit;} 

if (isset($_POST['facture'])) {
  header('Location:facture2.php');
       exit;}  

if (isset($_POST['livrai'])) {
           $id_commande = $_POST['id_commande'];
           $deliveryDate = date('Y-m-d');
       
           // Update the database with the new status and delivery date
           $updateQuery = "UPDATE commande SET livrai_status = 'Delivered', date_livrai = '$deliveryDate' WHERE id_commande = $id_commande";
           if (mysqli_query($conn, $updateQuery)) {
               // The update was successful
       
               // Retrieve order details
               $orderDetailsQuery = "SELECT id_produit, nom_produit, quantite FROM order_details WHERE id_commande = $id_commande";
               $orderDetailsResult = mysqli_query($conn, $orderDetailsQuery);
       
               if ($orderDetailsResult) {
                   while ($row = mysqli_fetch_assoc($orderDetailsResult)) {
                       $id_produit = $row['id_produit'];
                       $quantite = $row['quantite'];
       
                       // Update stock quantity
                       $updateStockQuery = "UPDATE stock SET quantite = quantite - $quantite WHERE id_produit = $id_produit";
                       mysqli_query($conn, $updateStockQuery);
                   }
               } else {
                   echo "Error retrieving order details: " . mysqli_error($conn);
               }
       
               header('Location: commande.php');
               exit;
           } else {
               // The update failed
               echo "Error updating record: " . mysqli_error($conn);
               exit;
           }
       }
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les commande</title>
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
    <style>.card{
    
    background-color:#751184;
    padding:20px;
    margin: 10px;
 
    border-radius: 10px;
    box-shadow: 8px 5px 5px #a517ba; ;
}

table thead {
        background-color: #751184;
        color: white;
    }

    table th {
        padding: 10px;
    }

table {max-height: 400px; 
    overflow-y: scroll; 
    border-collapse: collapse;
    border-spacing: 0;
    box-shadow: 0 2px 15px rgba(64, 64, 64, .7);
    border-radius: 12px 12px 0 0;
    overflow: hidden;
    width:80%;
}

    /* Style the table rows */
    table tbody tr:nth-child(odd) {
        background-color: #f2f2f2;
    }

    table tbody tr:nth-child(even) {
        background-color: #ffffff;
    }

    /* Style the table cells */
    table tbody td {
        padding: 10px;
        border: 1px solid #ddd;
    }

    /* Add some hover effect */
    table tbody tr:hover {
        background-color: #ddd;
    }
/* Custom CSS for the list of products */
.product-list {
    list-style-type: none;
    padding: 0;
}

.product-list li {
    margin-bottom: 10px;
    padding: 5px;
    background-color: #f2f2f2;
    border: 1px solid #ddd;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.product-name {
    font-weight: bold;
}

.product-price {
    color: #ff5733; /* Example: Change text color to red */
}

.product-item {
    margin-left: 10px;
}

/* Add some spacing between products */
.product-list li:not(:last-child) {
    margin-bottom: 10px;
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

.bon-commande-bttn{
    background-color: #9700ff; /* Set your desired background color */
    color: #fff; /* Set the text color */
    padding: 0.5px 16px; /* Set padding to give some space around the text */
    border: none; /* Remove border */
    border-radius: 10px; /* Add rounded corners */
    font-size: 13px; /* Set font size */
    cursor: pointer; /* Change cursor on hover */
}

.bon-commande-bttn:hover {
    background-color: #0056b3; /* Change background color on hover */
}
.btn{ 
   
    padding: 0.5px 16px; /* Set padding to give some space around the text */
    border: none; /* Remove border */
    border-radius: 10px; /* Add rounded corners */
    font-size: 13px; /* Set font size */
    cursor: pointer; /* Change cursor on hover */}

</style>
</head>
<body>
<div class="container-fluid" id="cont-3"  style="position: fixed;">
        <header id="nav-bar">
          <nav class="navbar navbar-expand-lg navbar-light bg-dark">
          <a class="navbar-brand" href=""  style="color: white; font-weight: 600; margin-top: 15px;">Clients</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon" style="color: white;"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav ml-auto animate__animated animate__bounceInDown" style="padding-right: 50px;">
               
               
                <li class="nav-item" >
                  <a class="nav-link" href="gestion_commande.php"  style="color: white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">retourner!</a>
                </li>
  
                </li>
            
              </ul>
            </div>
           </div>
          </nav>
        </header>
   

        <div class="container">

<div class="row">
        
        <div class="container mt-5">
            <h2  style=" margin-top: 70px;">Liste des Commande</h2>
            <table class="table table-striped">
            <section class="table__body">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom de client</th>
                        <th>Produits Commandé</th>
                        <th>Total</th>
                        <th>bon/facture</th>
                        <th>date livraison</th>
                        <th>status</th>
                    </tr>
                </thead>
                <tbody> 
 <?php
   

$sql = "SELECT c.id_commande, cl.nom,c.livrai_status,c.date_livrai, GROUP_CONCAT(CONCAT('<li class=\"product-item\">',od.nom_produit, '(Prix: ', od.prix, 'DH_Quantité: ',od.quantite,')</li>') SEPARATOR '  <br>') AS produits, c.grand_total, c.date_commande
             FROM commande c
             JOIN order_details od ON c.id_commande = od.id_commande
             JOIN client cl ON c.id_client = cl.id_client
             GROUP BY c.id_commande";



$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
        if ($result->num_rows > 0) {
            $i = 1;
            while ($row = $result->fetch_assoc()) {
                $buttonClass = ($row['livrai_status'] === 'Delivered') ? 'btn-success' : 'btn-danger';
                $buttonText = ($row['livrai_status'] === 'Delivered') ? ' Livré' : 'livrai';
               
                
               echo "<tr>";
                echo "<td>" . $i . "</td>";
                echo "<td>" . $row["nom"] . "</td>";
                echo "<td><strong>" . $row["produits"] . "</strong></td>";
                echo "<td>" . $row["grand_total"] . "DH</td>";
                echo "   <td>".  $row['date_livrai']."</td>";
                echo "   <td>".  $row['livrai_status']."</td>";
               echo "<td>";
        echo '<form method="GET" action="bonliv.php">';
        echo '<input type="hidden" name="id_commande" value="' . $row['id_commande'] . '">';
        echo '<button type="submit" class="bon-commande-btn" name="bonliv" style="color: white;">bon livraison</button>';
        echo '</form>';
      
      echo '<form method="GET" action="facture2.php">';
      echo '<input type="hidden" name="id_commande" value="' . $row['id_commande'] . '">';
      echo '<button type="submit" class="bon-commande-bttn" name="facture" style="color: white;">facture</button>';
      echo '</form>';
?>
   <form method="post" action="">
    <input type="hidden" name="id_commande" value="<?= $row["id_commande"] ?>">
    <button type="submit" class="btn <?= $buttonClass ?>" name="livrai" style="color: white; padding: 3px 30px;">
        <?= $buttonText ?>
    </button>
</form><?php
      echo "</td>";

                echo "</tr>";
                $i++;
            }
        } else {
            echo "<tr><td colspan='4'>Aucune commande trouvée</td></tr>";
        }

        // Close the database connection
        $conn->close();
    ?>
                        </tbody>
            </table>           </div>
</div>
</section>
        </div>
                  <!-- JS -->
                  <script src="js/jquery-3.2.1.slim.min.js"></script>
                  <script src="js/popper.min.js"></script>    
                  <script src="js/bootstrap.min.js"></script>  

                  
          </body>
          </html>