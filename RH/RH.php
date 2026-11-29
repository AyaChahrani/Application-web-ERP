<?php
$conn = mysqli_connect('localhost', 'root', '', 'erp');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if (isset($_POST['submit'])) {
    $prénom = mysqli_real_escape_string($conn, $_POST['prénom']);
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $post = mysqli_real_escape_string($conn, $_POST['post']);
    $tel = mysqli_real_escape_string($conn, $_POST['tel']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $photo = $_FILES['photo']['name'];
    $product_image_tmp_name = $_FILES['photo']['tmp_name'];
    $product_image_folder1 = 'image_RH/' . $photo;
    $cvFileName = $_FILES['CV']['name'];
    $cvTmpName = $_FILES['CV']['tmp_name'];
    $cvFileFolder = 'image_RH/' . $cvFileName;

    if (empty($prénom) || empty($nom) || empty($post) || empty($email) || empty($tel)) {
        $message = 'Please fill out all fields';
    } else {
        // Use prepared statement for inserting data
        $insert = "INSERT INTO rh (prénom,nom,post,tel,email,photo,CV) VALUES('$prénom','$nom','$post','$tel','$email','$photo','$cvFileName')";
        $upload = mysqli_query($conn, $insert);
        if ($upload) {
            move_uploaded_file($product_image_tmp_name, $product_image_folder1);
            move_uploaded_file($cvTmpName, $cvFileFolder); // Move CV file as well
            $message = 'Nouveau produit ajouté avec succès';
             header('Location:RH.php');
   
        } else {
            $message = "Impossible d'ajouter le produit";
        }
    }}


if (isset($_POST['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_POST['delete_id']);

    // Utilisez une requête SQL DELETE pour supprimer l'entrée correspondante dans la base de données.
    $delete_query = "DELETE FROM rh WHERE id = '$delete_id'";
    $delete_result = mysqli_query($conn, $delete_query);

    if ($delete_result) {
        // Réussi à supprimer
        // Redirigez l'utilisateur vers la même page pour éviter la répétition de la suppression lors de l'actualisation.
        header('Location: RH.php');
        exit();
    } else {
        // Gestion de l'erreur
        $message = "Impossible de supprimer l'entrée.";
    }
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ressources humaines</title>

            <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="../img/logo2.png" type="image/svg+xml">

    <link rel="stylesheet" href="css/.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Add this in your <head> section -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>



    <style type="text/css"> 

.delete-button {
    background-color: #ff0000; /* Couleur de fond du bouton */
    color: #ffffff; /* Couleur du texte du bouton */
    border: none;
    border-radius: 5px;
    padding: 5px 10px;
    cursor: pointer;

}

table img {
  max-width: 50px;
  height: auto;
  border-radius: 100px;
}
table{
 position: absolute;
 z-index: 2;
 left: 50%;
 top: 50%;
 transform: translate(-50%,-50%);
 width: 85%; 
 border-collapse: collapse;
 border-spacing: 0;
 box-shadow: 0 2px 15px rgba(64,64,64,.7);
 border-radius: 12px 12px 0 0;
 overflow: hidden;

}
td , th{
 padding: 15px 20px;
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
/* Style for the "View CV" button */
.btn-cv {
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

.btn-cv:hover {
    background-color: #0052cc;
    transform: scale(1.05); /* Scale up the button on hover */
}

/* Style for the "Supprimer" button */
.delete-button {
    margin-top: 15px;
    background-color: #ff0000;
    color: white;
    border: none;
    border-radius: 100px;
    padding: 5px 10px;
    cursor: pointer;
    font-size: 13px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.delete-button:hover {
    background-color: #cc0000;
    transform: scale(1.05); /* Scale up the button on hover */
}

</style>
</head>
<body>
    <div class="container-fluid" id="cont-3"  style="position: fixed;">
        <header id="nav-bar">
          <nav class="navbar navbar-expand-lg navbar-light bg-dark">
            <a class="navbar-brand" href=""  style="color: white; font-weight: 600; margin-top: 15px;">Ressources humaines</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon" style="color: white;"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
              <ul class="navbar-nav ml-auto animate_animated animate_bounceInDown" style="padding-right: 50px;">
                <li class="nav-item" >

                  <a class="nav-link" href="../page1.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">Déconnexion</a>
                </li>
              
              
               

              &nbsp&nbsp &nbsp&nbsp&nbsp&nbsp &nbsp&nbsp&nbsp&nbsp &nbsp&nbsp&nbsp&nbsp &nbsp&nbsp
          

              
              
                
               
              
              <button class="add-button" name="add_fournisseur"> + </button>
  
              
              </ul>
            </div>
          </nav>
        </header>
      </div>

         
          <!-- JS -->
        <script src="js/jquery-3.2.1.slim.min.js"></script>
        <script src="js/popper.min.js"></script>    
        <script src="js/bootstrap.min.js"></script>  


        <div class="content">
<div class="form-container" style="display: none;">
    <form method="POST" action="" enctype="multipart/form-data">
 <input type="file" accept="image/png, image/jpeg, image/jpg" name="photo">
      <input type="text" name="prénom" placeholder="prénom" required>
      <input type="text" name="nom" placeholder="nom" required>
      <input type="text" name="post" placeholder="post" required> 
      <input type="number" name="tel" placeholder=" tel" required>
      <input type="email" name="email" placeholder="email" required>
      <input type="file" name="CV" accept=".pdf, .doc, .docx">
           <button type="submit" name="submit" class="sub">Submit</button>
        </form>
    </div>

    <section style="padding-top:50px; padding-botton:50px">
            <div class="container">
                <div class="row">
<?php
  $select = mysqli_query($conn, "SELECT * FROM rh");
  ?>
 <section class="table__body">
                          <table>
                              <thead>
                                  <tr>

               <th>photo</th>
               <th>prénom</th>
               <th>nom</th>
               <th>post</th>
               <th>tel</th>
               <th>email</th>
               <th>CV</th>
            </tr>
            </thead>
            <?php while($row = mysqli_fetch_assoc($select)){ ?>  
        <tr>
            <td>   <img src="image_RH/<?php echo $row['photo']; ?>" height="100" alt=""></td>
           <td><?php echo $row['prénom']; ?></td>
           <td><?php echo $row['nom']; ?></td>
           <td><?php echo $row['post']; ?></td>
           <td>0<?php echo $row['tel']; ?></td>
           <td><?php echo $row['email']; ?></td>
           <td>
    <?php if (!empty($row['CV'])): ?>
        <a href="image_RH/<?php echo $row['CV']; ?>" target="_blank"><button class="btn-cv">View CV</button></a>
    <?php else: ?>
        No CV
    <?php endif; ?>
    <form method="POST" action="">
    <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
    <button type="submit" class="delete-button" name="delete"><i class="fas fa-trash"></i>Supprimer</button>
</form>

</td>
    
        </tr>
     <?php } ?>
           
         </table>
      </div>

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