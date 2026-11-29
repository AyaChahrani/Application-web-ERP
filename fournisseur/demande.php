<?php 

$conn = mysqli_connect('localhost', 'root', '', 'erp');
$id_fournisseur = $_GET['edit'];

if (isset($_POST['submit'])) {
  // Sanitize and validate inputs
  $nom_produit = mysqli_real_escape_string($conn, $_POST['nom_produit']);
  $quantite = mysqli_real_escape_string($conn, $_POST['quantite']);

  if (empty($nom_produit) || empty($quantite)) {
      $message[] = 'Please fill out all fields';
  } else {
    $date = date('Y-m-d H:i:s');
      $select = mysqli_query($conn, "SELECT nom_entreprise FROM fournisseur WHERE id_fournisseur = '$id_fournisseur'");
      $row = mysqli_fetch_assoc($select);
      $nom_entreprise = mysqli_real_escape_string($conn, $row['nom_entreprise']);
      $query = "SELECT prix ,image,id_produit FROM produit WHERE nom_produit = '$nom_produit'";
    $result = mysqli_query($conn, $query);
    $produitRow = mysqli_fetch_assoc($result);
    $prix = $produitRow['prix'];
    $image=$produitRow['image'];
    $id_produit=$produitRow['id_produit'];
    
    // Calculate prix_total
    $prix_total = $quantite * $prix;

    // Use prepared statement for inserting data into demande
    $insert = mysqli_query($conn, "INSERT INTO demande(nom_entreprise,id_produit, image, nom_produit, quantite, prix,prix_total, date) VALUES (' $nom_entreprise','$id_produit',' $image', '$nom_produit',' $quantite', '$prix','$prix_total', '$date')");
   
  }
 header('location:fournisseur_admin.php');
}

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>demandé</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

<style type="text/css">
    @import url("https://freesvg.org/img/abstract-user-flat-3.png");

/* header,
    footer {text-align: center;
      background-color: royalblue;
      padding: 20px;
     }
     
    body{ background: white;}  */



input {
  caret-color: blue;
}

body {
  margin: 0;
  width: 100vw;
  height: 90vh;
  background: #ecf0f3;
  display: flex;
  align-items: center;
  text-align: center;
  justify-content: center;
  place-items: center;
  overflow: hidden;
  font-family: poppins;
}

.container {
  position: relative;
  width: 400px;
  height: 630px;
  border-radius: 20px;
  padding: 40px;
  box-sizing: border-box;
  background: #ecf0f3;
  box-shadow: 14px 14px 20px #cbced1, -14px -14px 20px white;
}

.brand-logo img {
  height: 200px;
  width: 200px;
  margin: auto;
  border-radius: 50%;
  box-sizing: border-box;
  box-shadow: 7px 7px 10px #cbced1, -7px -7px 10px white;
}

.brand-title {
  margin-top: 10px;
  font-weight: 900;
  font-size: 1.8rem;
  color: #4f15d6;
  letter-spacing: 1px;
}
select,
.inputs {
  text-align: left;
  margin-top: 30px;
}
select,
label,
input,
button {
  display: block;
  width: 100%;
  padding: 0;
  border: none;
  outline: none;
  box-sizing: border-box;
}

label {
  margin-bottom: 4px;
}

label:nth-of-type(2) {
  margin-top: 12px;
}
input::placeholder {
  color: gray;
}
select,
input {
  background: #ecf0f3;
  padding: 10px;
  padding-left: 20px;
  height: 50px;
  font-size: 14px;
  border-radius: 50px;
  box-shadow: inset 6px 6px 6px #cbced1, inset -6px -6px 6px white;
}

button {
  color: white;
  margin-top: 20px;
  background: #4f15d6;
  height: 40px;
  border-radius: 20px;
  cursor: pointer;
  font-weight: 900;
  box-shadow: 6px 6px 6px #cbced1, -6px -6px 6px white;
  transition: 0.5s;
}

button:hover {
  box-shadow: none;
}

a {
  position: absolute;
  font-size: 8px;
  bottom: 4px;
  right: 4px;
  text-decoration: none;
  color: black;
  background: yellow;
  border-radius: 10px;
  padding: 2px;
}

h1 {
  position: absolute;
  top: 0;
  left: 0;
}

.material-symbols-outlined {
  font-variation-settings:
  'FILL' 987,
  'wght' 400,
  'GRAD' 986,
  'opsz' 482
  'size' 129px
}
</style>
</head>
<body>
  
<form  action="" method="POST">
    <div class="container">
  <div class="brand-logo">
  <?php
          $select = mysqli_query($conn, "SELECT * FROM fournisseur WHERE id_fournisseur = '$id_fournisseur'");
      while($row = mysqli_fetch_assoc($select)){?>
      <span class="material-symbols-outlined">
      <img src="../img/<?php echo $row['logo']; ?>" height="100" alt=""> 
</span>
  </div>
  <div class="brand-title"> <?php echo $row['nom_entreprise'] ; }?></div>
  <div class="inputs">
     <label>Produit</label>
     <select name="nom_produit" id="produit" method="POST">
    <?php 
    $query = "SELECT nom_produit FROM produit where id_fournisseur=$id_fournisseur";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {?>
      <option value="<?php echo $row['nom_produit']; ?>"><?php echo $row['nom_produit']; ?></option>
   <?php } ?>
     
</select>
    <label>Quantité</label>
    <input type="number" placeholder="quantité" name="quantite" required />
    <button type="submit" name="submit">demandé</button>
  </div>
</div>
</form>
</body>
</html>