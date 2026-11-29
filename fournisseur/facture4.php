<?php 
$conn = mysqli_connect('localhost', 'root', '', 'erp');
 $Date = date('Y-m-d ');
$id_demandee = $_GET['id_demande'];
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Invoice</title>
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

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .items-table th, .items-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        .items-table th {
            background-color: #f2f2f2;
        }

        .total {
            text-align: right;
            margin-top: 10px;
            font-weight: bold;
        }

        .tva {
            text-align: right;
            font-weight: bold;
        }

        .ttc {
            text-align: right;
            font-weight: bold;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .summary-table th, .summary-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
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
    </style>
</head>
<body>

    <div class="invoice">
        <div > <center><strong><h2> Globale . Alimentation </h2></strong></center>  </div>
<div><center>NEGOCIANT EN PRODUITS ALIMENTAIRES <BR>
RESTAURATION COLLECTIVE ET & SERVICES <BR>
 123,Rue oussama bnou ziad maarif Casablanca  </center></div>

 <BR><BR><BR><BR>
        <div class="invoice-details">
            <div>
                 </div>
            <div>
               &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp casablanca le:<?php echo $Date ; ?>    
<table class="items-table">
<tr><td>client:globale alimentation </td></tr>
<tr><td>date de livraison:</td></tr>
<tr><td>lieu de livraison:119,rue abou ishak marouni,casablanca</td></tr>
<tr><td>fournisseur:  </tr>
  </table>
   </div>
 </div>
 <?php
      $select = mysqli_query($conn, "SELECT * FROM demande WHERE id_demande = $id_demandee");
      
      ?>

       <?php 
             
            while ($row = mysqli_fetch_assoc($select)) { ?> 
             
<center> <u><h2> bon de commande</h2> </u>Du: <?php echo $row['date']; ?></center>

 <BR><BR>

        <table class="items-table">
            <thead>
                <tr>
                    <th></th>
                    <th>ARTICLE</th>
                    <th>QUANTITE</th>
                   
                </tr>
            </thead>
           
            <tbody>
                <tr>
                    <td>Item 1</td>
                    <td><?php echo $row['nom_produit']; ?></td>
                    <td><?php echo $row['quantite']; ?></td>
                   
                </tr>
                
            </tbody>
             <?php  } ?>
        </table>
<BR><BR>
      <div class="invoice-details">
      <div>visa asistante administrative</div>    
      <div>visa resp; commercial </div> 
      <div>visa resp; de l'exploitation </div> 
      </div> 
<BR><BR><BR>
<div> <center>SARL AU CAPITAL DE:100 000,00 DHS RC:121655-CASA-T.P:35770108-CNSS: 6538047-I.F :1006012<br>Tél : 052-2658-066 / GSM :0661665547 – E-mail :<a href="mailto:globalecommerciale19@gmail.com">globalecommerciale19@gmail.com</a><br>
C.H: 190 780 212 114 536 344 0002 61 -BP(C.A Hassan II -Casablanca ).
</center></div><br>

        <div class="button-container">
            <button class="print-button" onclick="window.print()">Print Invoice</button>
        </div>

    </div>

</body>
</html>