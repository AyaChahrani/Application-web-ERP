<?php 
$conn = mysqli_connect('localhost', 'root', '', 'erp');
 $Date = date('d-m-Y ');
$id_commandee = $_GET['id_commande'];

$total_HT = 0;
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture de livraison</title>

            <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="../img/logo2.png" type="image/svg+xml">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .invoice {
            border: 1px solid #ccc;
            padding: 20px;
            max-width: 700px;
            margin: 0 auto;
            background: #f9f9f9;
        }

        .invoice h2 {
            text-align: center;
        }

        .invoice-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        

       

       
          .button-container {
            text-align: center;
            margin-top: 20px;
        }

        .print-button {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

       .bordered-text {
    border: 2px solid #000; /* Couleur et épaisseur de la bordure */
    padding: 10px; /* Espace intérieur autour du texte */
    display: inline-block; /* Pour que la bordure entoure le texte uniquement */
    border-radius: 50%; /* Arrondir les coins pour créer une forme circulaire */
}

.rectangle {
    border: 2px solid #000; /* Couleur et épaisseur de la bordure */
    padding: 10px; /* Espace intérieur autour du contenu */
    width: fit-content; /* Ajuste la largeur au contenu */
    border-radius: 30px; /* Valeur de rayon pour les coins arrondis */
    box-shadow: 0px 5px 5px rgba(0, 0, 0, 0.5);
}

.tableA {
    border-collapse: separate;
    width: 100%;
    border-spacing: 0.5px;
}

.tableA th {
    border: 2px solid #000;
    padding: 10px;
    border-radius: 5px;
    width: 16.66%; /* Répartissez également la largeur sur 6 cellules */
}

.tableA td {
    border: 2px solid #000;
    padding: 10px;
    border-radius: 5px;
    width: 16.66%; /* Répartissez également la largeur sur 6 cellules */
}

.tableI {
    border-collapse: separate;
    width: 240px;
    border-spacing: 0.5px;
}

.tableI td, .tableI th {
    width: 35px;
    border: 2px solid #000;
    padding: 5px;
    border-radius: 5px;
}




 hr {
            border: none; /* Supprimer la bordure par défaut */
            border-top: 2px solid #000; /* Définir l'épaisseur et la couleur de la ligne */
            margin: 0; /* Éliminer la marge par défaut */
        }






.tableB {
    border-collapse: separate;
    width: 100%;
    border-spacing: 0.5px;
}



.tableB td {
    border: 2px solid #000;
    padding: 25%;
    border-radius: 5px;
    width: 16.66%; /* Répartissez également la largeur sur 6 cellules */
}

    </style>
</head>
<body>

    <div class="invoice">
        <div > <center><strong><h2> Globale . Alimentation<br>S.A.R.L </h2></strong></center>  </div>

 <BR>
        <div class="invoice-details">
            <div>
                <?php 
                $select= "SELECT date_commande FROM commande WHERE id_commande = $id_commandee"
                 ?>

                
              <h3>
        <span class="rectangle">Facture N°: </span>
    </h3>

                 </div>
           <div class="rectangle">
           <h4> GLOBALE ALIMENTATION SARL <br><br>
           123 RUE OUSSAMA BNOU ZIAD MAARIF<br>
           CASABLANCA - MAROC <br>
           ICE :001748535000134<br>
           Tél :0651657967
           </h4>  
         
   </div> 
 </div>

 <div class="invoice-details"><div>Code Client  :  </div><div>  Casablanca le:  <?php  echo $Date ?></div></div>
 <?php
      $sql = "SELECT od.nom_produit, od.prix, od.quantite
        FROM order_details od
        WHERE od.id_commande = $id_commandee";


$result = $conn->query($sql);
      ?>

       
             

 <BR><BR>

        <table  class="tableA" >
            <thead>
                <tr>

                    <th>Code Article</th>
                    <th>Désignation</th>
                    <th>Qté</th>
                    <th>P.U</th>
                    <th>Montant</th>
                    <th>Tva</th>
                   
                </tr>
            </thead>
            <?php 
             
           while ($row = $result->fetch_assoc()) { 
           $montant=$row['quantite']*$row['prix'];
          $montant = number_format($montant, 2);
          $total_HT += $montant; 
           


            ?>
            <tbody>
                <tr>
                    <td></td>
                    <td ><?php echo $row['nom_produit']; ?></td>
                    <td><?php echo $row['quantite']; ?></td>
                    <td><?php echo $row['prix']; ?></td>
                    <td><?php echo $montant ?></td>
                    <td>20.00%</td>
                   
                </tr>
                
            </tbody>
             <?php  } ?>
        </table>
       <table class="tableB">
         <tr><td>&nbsp</td><td>&nbsp</td><td>&nbsp</td><td>&nbsp</td><td>&nbsp</td><td>&nbsp</td></tr>   
        </table><br>

 <?php  




if (is_numeric($total_HT)) {
    $tva = $total_HT * 0.2;
    $TTC = $total_HT + $tva;
} else {
    // Handle the case where $total_HT is not numeric
    // You can set default values or display an error message
    $total_HT = 0;
    $tva = 0;
    $TTC = 0;
}

 ?>
      <div class="invoice-details">

      <div>
          <table class="tableI">
              <tr><td><?php echo number_format($total_HT, 2);?></td><td>20%</td><td><?php echo number_format($tva, 2); ?></td></tr>
              <tr><td>&nbsp</td><td>&nbsp</td><td>&nbsp</td></tr>
              <tr><td>&nbsp</td><td>&nbsp</td><td>&nbsp</td></tr>
          </table>
      </div>    
      
      <div>
          <table class="tableI">
              <tr><td>total H.T.</td><td><?php echo number_format($total_HT, 2); ?></td></tr>
              <tr><td>total  T.V.A.</td><td><?php echo number_format($tva, 2); ?></td></tr>
              <tr><td>total  T.T.C.</td><td><?php echo number_format($TTC, 2); ?></td></tr>
          </table> </div> 
      </div> 
  <p> Arretée la présente facture à la somme de:</p><br>

<BR><BR><BR>
<hr><br>
<div> <center>SARL AU CAPITAL DE:100 000,00 DHS RC:121655-CASA-T.P:35770108-CNSS: 6538047-I.F :1006012<br>Tél : 052-2658-066 / GSM :0661665547 – E-mail :<a href="mailto:globalecommerciale19@gmail.com">globalecommerciale19@gmail.com</a><br>
C.H: 190 780 212 114 536 344 0002 61 -BP(C.A Hassan II -Casablanca ).
</center></div><br>

        <div class="button-container">
            <button class="print-button" onclick="window.print()">Print Invoice</button>
        </div>

    </div>
</body>
</html>