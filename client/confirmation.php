<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'erp');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id_commande'])) {
    $commande_id = $_GET['id_commande'];

    // Retrieve information about the commande from the database
    $commande_query = mysqli_query($conn, "SELECT * FROM commande WHERE id_commande = '$commande_id'");
    $commande_info = mysqli_fetch_assoc($commande_query);

    // Retrieve information about the products in the commande
    $commande_produits_query = mysqli_query($conn, "SELECT * FROM order_details WHERE id_commande = '$commande_id'");
} else {
    header('Location: index1.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture de commande</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .invoice {
            border: 1px solid #ccc;
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
            background-color: #f9f9f9;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .item span {
            flex: 1;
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

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .invoice-table th, .invoice-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
  
    <div class="invoice">  <div class="info">
        <p>Globale Alimenation SARL</p>
        <i><h5><p>123,Rue Oussama BnouZaid-Maarif-CASABLANCA</p></h5></i>
        <p>Téléphone: 052-265-8066</p>
    </div>

  <div class="header">
            <h1>Facture de commande</h1></u>Du: <?php echo $commande_info['date_commande']; ?>
            <p>Numéro de facture: <?php echo $commande_info['id_commande']; ?></p>
        </div>
        <table class="invoice-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
            </tr>
        </thead>
        <?php while ($produit = mysqli_fetch_assoc($commande_produits_query)): ?>
        
        <tbody>
            <tr>
                <td> <?php echo $produit['nom_produit']; ?></td>
                  <td><?php echo $produit['quantite']; ?></td>
                  <td><?php echo $produit['prix']; ?> DH</td>
              
                
            </tr>
            
            </tbody> 
            <?php endwhile; ?>
    </table>
   
            <div class="total">
            <h2><?php echo $commande_info['grand_total']; ?> DH</h2>
        </div>

        <div class="button-container">
            <button class="print-button" onclick="window.print()">Print Invoice</button>
        </div>
    </div>
</body>
</html>
