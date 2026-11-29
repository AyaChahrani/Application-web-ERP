<?php

$conn = mysqli_connect('localhost', 'root', '', 'erp');
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login2.php');
};

if(isset($_GET['logout'])){
   unset($user_id);
   session_destroy();
   header('location:login2.php');
};

if(isset($_POST['add_to_cart'])){
   $id_produit=$_POST['id_produit'];
   $nom_produit = $_POST['nom_produit'];
   $prix= $_POST['prix'];
   $image = $_POST['image'];
   $quantite = $_POST['quantite'];

   $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE nom_produit = '$nom_produit' AND user_id = '$user_id'") or die('query failed');
   $selectt = mysqli_query($conn,"SELECT quantite FROM `stock` WHERE id_produit = '$id_produit'")or die('query failed');
   $row = mysqli_fetch_array($selectt); 
   $available_quantity = $row['quantite'];

    if ($quantite > $available_quantity) {
        echo '<script>alert("Selected quantity is greater than the available quantity!")</script>';
        echo '<script>window.location="index1.php"</script>';
    } else {
        // Ajouter le produit au panier uniquement si la quantité est valide
        if(mysqli_num_rows($select_cart) > 0){
            $message[] = '<span class="refuse-message">product already added to cart!</span>';
        } else {
            mysqli_query($conn, "INSERT INTO `cart`(id_produit,user_id, nom_produit, prix, image, quantite) VALUES('$id_produit','$user_id', '$nom_produit', '$prix', '$image', '$quantite')") or die('query failed');
         


            $message[] = '<span class="success-message">Product added to cart!</span>';
        }
    }
}





if(isset($_GET['remove'])){
   $remove_id = $_GET['remove'];
   mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$remove_id'") or die('query failed');
   header('location:index1.php');
}
  
if(isset($_GET['delete_all'])){
   mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
   header('location:index1.php');
}
if(isset($_POST['ok'])){
   $adresse = mysqli_real_escape_string($conn, $_POST['adresse']);
   mysqli_query($conn, "UPDATE `client` SET adresse = '$adresse' WHERE id_client = '$user_id'") or die('query failed');
   }


   if(isset($_POST['checkout'])){
   // Loop through the cart items and insert them into the orders table
   $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
   while($fetch_cart = mysqli_fetch_assoc($cart_query)){
      $id_produit= $fetch_cart['id_produit'];
       $product_name = $fetch_cart['nom_produit'];
       $product_price = $fetch_cart['prix'];
       $quantity = $fetch_cart['quantite'];
       $total_price = $product_price * $quantity;
       $date_commande = date('Y-m-d H:i:s');
       // Insert order details into the orders table
       mysqli_query($conn, "INSERT INTO order_details (id_produit,user_id, product_name, product_price, quantity, total_price) 
                            VALUES ('$id_produit','$user_id', '$product_name', '$product_price', '$quantity', '$total_price')") or die('query failed');
   }
   // Clear the cart after checkout
   mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');

   // Redirect to the confirmation page
   header('location: confirmation.php');
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Panier</title>  

           <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="../img/logo2.png" type="image/svg+xml">

    <!-- custom css file link-->
    <link rel="stylesheet" href="./css/style.css">
<!-- Add this script tag to your HTML file -->
<script src="path/to/sweetalert2.all.min.js"></script>

<link rel="stylesheet" href="../css/bootstrap.min.css">

<!------------------  FontAwesome CDN ------------------>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<!------------------  Custom css------------------>

<link rel="stylesheet" href="../css/style.css">

<!------------------  Fonts CDN ------------------>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />


  

<style>
  .navbar
{  
   background-image: linear-gradient(to right, #878787,#424242 );
   padding: 0;

}
.btn {
  display: inline-block;
  padding: 10px 20px;
  font-size: 16px;
  font-weight: bold;
  text-align: center;
  text-decoration: none;
  cursor: pointer;
  border: none;
  border-radius: 30px;
  background-color: #007bff;
  color: #fff;
  transition: background-color 0.3s;
}

.btn:hover {
  background-color: #0056b3;
}

.btn:active {
  background-color: #004080;
}


.delete-btn {
   display: inline-block;
   padding: 10px 20px;
   font-size: 16px;
   font-weight: bold;
   text-align: center;
   text-decoration: none;
   cursor: pointer;
   border: none;
   border-radius: 30px;
   background-color: #ff0000;
   color: #fff;
   transition: background-color 0.3s;
 }
 
 .delete-btn:hover {
   background-color: #b30000;
 }
 
 .delete-btn:active {
   background-color: #800000;
 }
 
 @keyframes fadeIn {
   from {
     opacity: 0;
   }
   to {
     opacity: 1;
   }
 }
 
 .delete-btn {
   /* ... (previous styles) */
   animation: fadeIn 0.5s;
 }
 
</style>

</head>
<body>
   

<?php
      $select_user = mysqli_query($conn, "SELECT * FROM `client` WHERE id_client = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select_user) > 0){
         $fetch_user = mysqli_fetch_assoc($select_user);
      };


    
   ?>




 <div class="container-fluid" id="cont-3" style="position: fixed;">
        <header id="nav-bar" class="nav-bar">
            <nav class="navbar navbar-expand-lg navbar-light bg-dark">
           <!-- <a class="navbar-brand" type="button" style="color: white; font-weight: 600; margin-top: 15px;">Connection</a>-->
                          
   <a class="nav-link" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;"><span>Bienvenue, <?php echo $fetch_user['nom']; ?>!</span>
</a>
              
              <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="color: white;"></span>
              </button>
        <ul class="navbar-nav ml-auto animate__animated animate__bounceInDown" style="padding-right: 50px;">
        <li > 

                <div id="google_element" style="margin-top: 30px;"></div>
                    <script src=
            "http://translate.google.com/translate_a/element.js?cb=loadGoogleTranslate"></script> 
<script>
    function loadGoogleTranslate(){
        new google.translate.TranslateElement("google_element");
    }
</script>
</li>
            <li class="nav-item" ><a class="nav-link"  style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;" href="login2.php">Se connecter</a></li>
            <li class="nav-item"><a  class="nav-link" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;" href="login2.php">S'inscrire</a></li>
            <li class="nav-item"><a class="nav-link" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;" href="index1.php?logout=<?php echo $user_id; ?>" onclick="return confirm('are your sure you want to logout?');">Déconnecter</a></li>
         <li class="nav-item"> <div class="goDown">
         <?php
                       $sql="SELECT * from  cart where user_id=$user_id;";
                       $result2=$conn-> query($sql);
                       $count=0;
                       if ($result2-> num_rows > 0){
                           while ($row=$result2-> fetch_assoc()) {
                   
                               $count=$count+1;
                           }
                       }
                      
                   ?>
        <a class="nav-link" style="margin-top: 14px;" href="#cart">
            <span class="btn"> <i class="fa fa-shopping-cart" aria-hidden="true" style="color:white;"></i> 
            <span id="cartItemCount"><?php echo $count; ?></span></span></a>
    </div></li>  
        </ul>
        </div>
          </nav>
        </header>
      

<div class="container"> 
                    <?php
if(isset($message)){
   foreach($message as $message){
      echo '<div class="message" onclick="this.remove();">'.$message.'</div>';
   }
}
?> 
      <div class="products"> 


         <h1 class="heading"> produits</h1>
   <div class="box-container">

  

  <?php
$select_product = mysqli_query($conn, "SELECT * FROM `stock`") or die('query failed');

if (mysqli_num_rows($select_product) > 0) {
    while ($fetch_product = mysqli_fetch_assoc($select_product)) {
        $id_produit = $fetch_product['id_produit'];
        $select = mysqli_query($conn, "SELECT image,nom_produit,prix FROM `produit` where id_produit=$id_produit");
        $product_info = mysqli_fetch_assoc($select);
?>
        <form method="post" class="box" action="">  <div class="price"><strong><?php echo $product_info['prix']; ?>DH</strong></div>
            <img src="../img/<?php echo $product_info['image']; ?>" alt="">
            <div class="name"><?php echo $product_info['nom_produit']; ?></div>
          
            <input type="number" min="1" name="quantite" value="1">
            <input type="hidden" name="image" value="<?php echo $product_info['image']; ?>">
            <input type="hidden" name="nom_produit" value="<?php echo $product_info['nom_produit']; ?>">
            <input type="hidden" name="prix" value="<?php echo $product_info['prix']; ?>">
            <input type="hidden" name="id_produit" value="<?php echo $id_produit; ?>"> <!-- Add this line for id_produit -->
            <button type="submit" name="add_to_cart" class="btn" style="  font-size: 14px;   border-radius: 50px;">
  <i class="fa fa-cart-plus" aria-hidden="true"></i> Ajouter au panier
</button>        </form>
<?php
    };
};
?>

   </div>
</div>


<div class="shopping-cart" id="cart">

   <h1 class="heading">panier</h1>
   <?php
      $select_client = mysqli_query($conn, "SELECT adresse FROM `client` WHERE id_client = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select_client) > 0){
         $fetch_client = mysqli_fetch_assoc($select_client);
      };
   ?>
   <form method="post" class="adresse" action="">
   <input type="text" class="adresse" name="adresse" placeholder="Voulez-vous changer voutre adresse?" required> &nbsp  <input type="submit" style="padding:7px 9px" value="ok" name="ok" class="btn">

      </form>
   <table>
      <thead>
         <th>image</th>
         <th>nom</th>
         <th>prix</th>
         <th>quantité</th>
         <th>prix total</th>
         <th>action</th>
      </thead>
      <tbody>
      <?php
         $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
         $grand_total = 0;
         if(mysqli_num_rows($cart_query) > 0){
            while($fetch_cart = mysqli_fetch_assoc($cart_query)){
             

      ?>
         <tr>
            <td><img src="../img/<?php echo $fetch_cart['image']; ?>" height="100" alt=""></td>
            <td><?php echo $fetch_cart['nom_produit']; ?></td>
            <td><?php echo $fetch_cart['prix']; ?> DH</td>
            <td>
                
                  <?php echo $fetch_cart['quantite']; ?>
               
            </td>
            <td><?php echo $sub_total = ($fetch_cart['prix'] * $fetch_cart['quantite']); ?> DH</td>
            <td><a href="index1.php?remove=<?php echo $fetch_cart['id']; ?>" class="delete-btn" onclick="return confirm('remove item from cart?');">supprimer</a></td>
         </tr>
      <?php
         $grand_total += $sub_total;
         }
         }else{
            echo '<tr><td style="padding:20px; text-transform:capitalize;" colspan="6">aucun élément ajouté</td></tr>';
         }
      ?>
      <tr class="table-bottom">
         <td colspan="4">total :</td>
         <td><?php echo $grand_total; ?> DH</td>
         <td><a href="index1.php?delete_all" onclick="return confirm('tout supprimer du panier?');" class="delete-btn <?php echo ($grand_total > 1)?'':'disabled'; ?>">supprimer tout</a></td>
      </tr>
   
   </tbody>
   </table>
   <div class="cart-btn">  
 

   <form method="post" action="checkout.php" id="checkout-form">
    <input type="hidden" name="grand_total" value="<?php echo $grand_total; ?>">
<button type="submit" class="btn <?php echo ($grand_total > 1) ? '' : 'disabled'; ?>" id="checkout-btn" onclick="return confirm('Etes-vous sûr de vouloir procéder au paiement ??');" name="checkout">
  <i class="fa fa-money" aria-hidden="true" style="color:white;"></i> Passer à la caisse
</button></form>
 
</div>
</div>
</div>
</body>
<script>
function toggleDarkMode() {
    const body = document.body;
    body.classList.toggle('dark-mode');
}
</script>
<script>
// Add this script at the end of your HTML body

document.addEventListener('DOMContentLoaded', function() {
    const messages = document.querySelectorAll('.message');

    messages.forEach(function(message) {
        setTimeout(function() {
            message.remove();
        }, 3000); // Remove message after 4 seconds (4000 milliseconds)
    });
});
</script>
</html>