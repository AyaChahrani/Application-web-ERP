<?php
$conn = mysqli_connect('localhost', 'root', '', 'erp');

$id_produit = $_GET['edit'];
if(isset($_POST['update_product'])){
   
   $nom_produit = $_POST['nom_produit'];
   $prix = $_POST['prix'];
   $image = $_FILES['image']['name'];
   $product_image_tmp_name = $_FILES['image']['tmp_name'];
   $product_image_folder = '../img/'.$image;
   
   if(empty($nom_produit) || empty($prix)  || empty($image)){
      $message[] = 'Veuillez remplir tous les champs!';
   } else {

      $update_data = "UPDATE produit SET nom_produit='$nom_produit', prix='$prix', image='$image'  WHERE id_produit = '$id_produit'";

      $upload = mysqli_query($conn, $update_data);
    
      if($upload){
         move_uploaded_file($product_image_tmp_name, $product_image_folder);
         header('location:produit.php');
      } else {
         $message[] = 'Une erreur s\'est produite lors de la mise à jour du produit.';
      }
   }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
      <!------------------  Bootstrap css ------------------>

<link rel="stylesheet" href="css/bootstrap.min.css">

<!------------------  FontAwesome CDN ------------------>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<!------------------  Custom css------------------>

<link rel="stylesheet" href="css/style.css">

<!------------------  Fonts CDN ------------------>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

   <style>
.admin-product-form-container.centered{
   display: flex;
   align-items: center;
   justify-content: center;
   min-height: 100vh;
   width: 50%;

}
.btn{

}
/* Reset some default styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Global Styles */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f0f0f0;
}

.container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    border-radius: 5px;
    text-align: center;
    margin-top: 20px;
    animation: fadeIn 1s ease; /* Fade in animation */
}

/* Form Styles */
.admin-product-form-container {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    animation: slideIn 1s ease; /* Slide in from top animation */
}

.box {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 1rem;
}

.btn {
    background-color: #a41688;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #1a166c;
}

.title {
    color: #2a2185;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.message {
    color: red;
}

/* Animation Keyframes */
@keyframes fadeIn {
    0% {
        opacity: 0;
    }
    100% {
        opacity: 1;
    }
}

@keyframes slideIn {
    0% {
        transform: translateY(-100%);
    }
    100% {
        transform: translateY(0);
    }
}

/* Optional: Style the file input to match your design */
input[type="file"] {
    background-color: #f0f0f0;
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 10px;
    cursor: pointer;
}

/* Optional: Style the form fields for better visibility */
input[type="text"],
input[type="number"] {
    background-color: #f0f0f0;
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 12px;
    font-size: 1rem;
}

   </style>
</head>
<body>
<?php
   if(isset($message)){
      foreach($message as $msg){
         echo '<span class="message">'.$msg.'</span>';
      }
   }
?>
<div class="container">
<div class="admin-product-form-container centered">
   <?php
      $select = mysqli_query($conn, "SELECT * FROM produit WHERE id_produit = '$id_produit'");
      while($row = mysqli_fetch_assoc($select)){
 ?>
 <center>
   <form action="" method="post" enctype="multipart/form-data">
      <h3 class="title">mettre à jour le produit</h3>
      <input type="text" class="box" name="nom_produit" value="<?php echo $row['nom_produit']; ?>" placeholder="entrez le nom de produit">
      <input type="text" min="0" placeholder="entrez le prix du produit" id="prix" name="prix"  value="<?php echo $row['prix']; ?>" class="box">
      <input type="file" class="box" name="image"  accept="image/png, image/jpeg, image.jpg">
      <input type="submit" value="mettre à jour le produit" name="update_product" class="btn">
      <a href="produit.php" class="btn">retourner!</a>
   </form>
   
   <?php }; ?>
</div>
</div>
      </center>

      <script>
document.addEventListener('DOMContentLoaded', function() {
    const prixInput = document.getElementById('prix');

    prixInput.addEventListener('input', function() {
        const value = this.value;

        // Remove non-numeric characters and replace comma with dot
        const formattedValue = value.replace(/[^\d.]/g, '').replace(',', '.');

        // Update input value with formatted value
        this.value = formattedValue;
    });
});
</script>
</body>
</html>
