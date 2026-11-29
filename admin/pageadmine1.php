<?php
$conn = mysqli_connect('localhost', 'root', '', 'erp');
session_start();
if (isset($_POST['connection'])) {
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass= mysqli_real_escape_string($conn, $_POST['password']);
    
    if (empty($nom) || empty($pass)|| empty($email) ) {
        $message = 'Veuillez remplir tous les champs';
    } else {
        
    $sql = " SELECT * FROM serviceverif WHERE '$pass' = 'A00B' && name = '$nom' && email = '$email' ";
    $result=mysqli_query($conn,$sql);

    if ($result->num_rows == 1) {
        date_default_timezone_set('Africa/Casablanca');
         $now = date('Y-m-d H:i:s');
         $sql = "UPDATE serviceverif SET last_login='$now' WHERE email='$email'";
         $conn->query($sql);}
    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_array($result);

    
         mysqli_free_result($result);
         $_SESSION['nom'] = $row['name'];
        header('Location: pageadmine2.php?name=' . urlencode($nom));

      
    }else{

        $error[] = 'Email ou mot de passe incorrect!';
     }

    }
}

// Handle success message
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo '<script>alert("Les informations ont été envoyées avec succès!");</script>';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion admin</title>

            <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="../img/logo2.png" type="image/svg+xml">

      <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(45deg, #8e24aa, #512da8);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 300px;
            padding: 20px;
            background-color: #fff;
            border-radius: 15px; /* Augmentez la valeur pour des coins plus arrondis */
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3); /* Ajoutez une ombre douce */
            opacity: 0;
            transform: translateY(-50px);
            transition: transform 0.5s ease-in-out, opacity 0.5s ease-in-out;
        }

        body.show-form .container {
            opacity: 1;
            transform: translateY(0);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: none; /* Supprimez les bordures */
            border-radius: 5px;
            background-color: #f2f2f2; /* Couleur de fond légèrement grise */
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1); /* Ajoutez une ombre légère */
        }

        button {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        button:hover {
            background-color: #0056b3;
        }
        .error_message {
  color: #FF0000; /* Red color for the error message */
  font-size: 14px;
  text-align: center;
  margin-bottom: 20px;
}
    </style>
</head>
<body>
    <div class="container">
        <h2>Connexion admine</h2>
        <div class="error_message">
            <?php
            if(isset($error)) {
                foreach($error as $err) {
                    echo $err . "<br>";
                }
            }
            ?>
        </div>
        <form action="" method="POST">
            <div class="form-group">
                <label for="name">Nom :</label>
                <input type="text" id="name" name="nom" placeholder="nom et prenom de l'utilisateur"  required>
            </div>
            <div class="form-group">
                <label for="name">Email :</label>
                <input type="email" id="name" name="email" placeholder="email"  required>
            </div>
            <div class="form-group">
                <label for="name">mot de passe :</label>
                <input type="password" id="name" name="password" placeholder="votre mot de passe"  required>
            </div>
               
           
            <button type="submit" name="connection">connexion</button>
        </form>
    </div>
    <script>
        // Ajoutez la classe "show-form" pour afficher le formulaire après un certain délai (1 seconde dans cet exemple)
        setTimeout(function () {
            document.body.classList.add('show-form');
        }, 1000);
    </script>
</body>
</html>
