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
    <title>Produit</title>
            <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="../img/logo2.png" type="image/svg+xml">


	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

      <!------------------  Bootstrap css ------------------>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<!------------------  FontAwesome CDN ------------------>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!------------------  Custom css------------------>

<link rel="stylesheet" href="../css/style.css">

<!------------------  Fonts CDN ------------------>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<link href=' https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css' rel='stylesheet'>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title></title>
    <style>.card{
    
    background-color:#751184;
    padding:20px;
    margin: 10px;
 
    border-radius: 10px;
    box-shadow: 8px 5px 5px #a517ba; ;
}
/* Add this code to your existing CSS or create a new CSS file and link it in your HTML */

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

        <div class="container mt-5" >
            <h2 style=" margin-top: 70px;">Liste des Clients</h2>
            
            <table class="table table-striped">    
<section class="table__body">
        
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>Dernière connexion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        // Connect to the database
                        $conn = mysqli_connect('localhost', 'root', '', 'erp');
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        // Fetch client data
                        $sql = "SELECT * FROM client";
                        $result = $conn->query($sql);
                       
                        if ($result->num_rows > 0) {
                             $i = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $i ."</td>";
                                echo "<td>" . $row["nom"] . "</td>";
                                echo "<td>" . $row["email"] . "</td>";
                                echo "<td>0" . $row["tel"] . "</td>";
                                echo "<td>" . $row["adresse"] . "</td>";
                                echo "<td>" . $row["last_login"] . "</td>";
                                echo "</tr>";
                                $i++;  }
                        } else {
                            echo "<tr><td colspan='5'>Aucun client trouvé</td></tr>";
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