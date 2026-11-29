
<?php
$conn = mysqli_connect('localhost', 'root', '', 'erp');

if (!$conn) {
    die('La connexion à la base de données a échoué : ' . mysqli_connect_error());
}

$message = array(); // Initialize an empty array for messages

if (isset($_POST['add_product'])) {
    $nom_produit = $_POST['nom_produit'];
    $prix = $_POST['prix'];
    $image = $_FILES['image']['name'];
    $product_image_tmp_name = $_FILES['image']['tmp_name'];
    $product_image_folder1 = '../img/' . $image;
    $id_fournisseur = $_POST['id_fournisseur']; 

    if (empty($nom_produit) || empty($prix) || empty($image) || empty($id_fournisseur)) {
        $message[] = 'Please fill out all fields.';
    } else {
        $insert = "INSERT INTO produit(nom_produit, prix, image, id_fournisseur) VALUES('$nom_produit', '$prix', '$image', '$id_fournisseur')";
        $upload = mysqli_query($conn, $insert);

        if ($upload) {
            move_uploaded_file($product_image_tmp_name, $product_image_folder1);
            $message[] = 'Nouveau produit ajouté avec succès';
            header('location: produit.php');
        } else {
            $message[] = "Impossible d'ajouter le produit.";
        }
    }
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


    <style>
        
        #footersection{
            margin-top:25%;
        }

  
        table img {
  max-width: 50px;
  height: auto;
  border-radius: 100px;
}
table {
    max-height: 600px; 
    overflow-y: scroll; 
    border-collapse: collapse;
    border-spacing: 0;
    box-shadow: 0 2px 15px rgba(64, 64, 64, .7);
    border-radius: 12px 12px 0 0;
    overflow: hidden;
    margin-top: 30px;
    width:90%;
}

td, th {
    padding: 6px ;
    text-align: center;
}
th{padding: 8px 50px;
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
        #add-form-container {
            animation: slideIn 0.5s ease forwards;
        }
        /* Additional styles for hiding and showing the form */
        .form-hidden {
            display: none;
        }

/* Styles for the search input and results */
.search-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.searchx {
    position: relative;
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 60px;
    transition: 0.5s;
    box-shadow: 0 0 0 1px var(--middle-blue-green);
    overflow: hidden;
}

.searchx.active {
    z-index: 3;
    width: 560px;
}

.search-input {
    position: relative;
    width: 560px;
    height: 60px;
    left: 60px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.search-input input {
    position: absolute;
    top: 0;
    width: 100%;
    height: 100%;
    border: none;
    outline: none;
    font-size: 18px;
    padding: 10px 0;
}

.search-icon {
    position: absolute;
    top: 0;
    left: 0;
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 60px;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 999;
    cursor: pointer;
}

.clear {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    cursor: pointer;
    display: none; /* Hidden by default */
    width: 15px;
    height: 15px;
    justify-content: center;
    align-items: center;
}

/* Search results container */
#search-results {
    position: absolute;
    top: 140px;
    left: 0;
    width: 50%;
    background-color: white;
    border: 1px solid #ccc;
    border-radius: 5px;
    z-index: 999; /* Ensure the search results appear above other elements */
    margin-top: 0px;
    max-height: 400px;
    width: 500px;
    overflow-y: scroll;
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
}

#search-results::-webkit-scrollbar {
    display: none;
}

/* Styling for search product images */
.searchproduct {
    background-color: rgb(246, 246, 246);
    color: black;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}



.searchproduct:hover {
    transition: 0.5s;
    transform: scale(1.25);
}

/* Styling for the search results links */
.searchbox-link:hover {
    text-decoration: none;
}

/* Additional styles for clearing search input */
.clear::before {
    position: absolute;
    content: '';
    width: 1px;
    height: 15px;
    background: var(--middle-blue-green);
    transform: rotate(45deg);
}

.clear::after {
    position: absolute;
    content: '';
    width: 1px;
    height: 15px;
    background: var(--middle-blue-green);
    transform: rotate(315deg);
}

.search-icon::before {
    content: '';
    position: absolute;
    width: 15px;
    height: 15px;
    border: 3px solid var(--middle-blue-green);
    border-radius: 50%;
    transform: translate(-4px, -4px);
}

/* Animation for the search input */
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
#add-form-container {
    animation: slideIn 0.5s ease forwards;
}

/* Additional styles for hiding and showing the form */
.form-hidden {
    display: none;
}
/* Styling for the Google Translate dropdown */
#google_element {
    display: inline-block;
    position: relative;
    margin-top: 20px;
}

/* Style the dropdown button */
.goog-te-gadget {
    background-color:#62166c;
    color: white !important;
    border: none;
    border-radius: 5px;
    padding: 5px 10px;
    font-size: 14px;
    cursor: pointer;
    outline: none;
}

/* Style the language dropdown list */
.goog-te-menu-value {
    color: #333;
    background-color: white;
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 5px;
}

/* Style the language dropdown options */
.goog-te-menu2-item {
    padding: 5px;
    cursor: pointer;
    font-size: 14px;
}

/* Style the selected language text */
.goog-te-menu2-value {
    font-size: 14px;
}

/* Style the hover effect for language options */
.goog-te-menu2-item:hover {
    background-color: #1a166c;
    color: white !important;
}

    </style>
</head>
<body>
<div class="container-fluid" id="cont-3"  style="position: fixed;">
        <header id="nav-bar" class="nav-bar">
          <nav class="navbar navbar-expand-lg navbar-light bg-dark">
       <a class="navbar-brand" style="color: white; font-weight: 600; margin-top: 15px;">Produits</a>
         <!-- <a class="navbar-brand" type="button" style="color: white; font-weight: 600; margin-top: 15px;">Connection</a>-->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon" style="color: white;"></span>
            </button>
           
            <ul class="navbar-nav ml-auto animate__animated animate__bounceInDown" style="padding-right: 50px;">
                </li>
                <ul>
                <div id="google_element"></div>
                    <script src=
            "http://translate.google.com/translate_a/element.js?cb=loadGoogleTranslate"></script> 
<script>
    function loadGoogleTranslate(){
        new google.translate.TranslateElement("google_element");
    }
</script>
</ul>
                <li class="nav-item" >
                  <a class="nav-link" href="../fournisseur/fournisseur_admin.php" style="color:white; font-weight: 600; text-align: center; font-size: 18px; margin-top: 20px;  text-transform: capitalize; padding: 20px;">retourner! &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
                </li>
                <button class="add-button" name="add_fournisseur"> + </button>
              </ul>
            </div>
          </nav>
        </header>
        <div class="content">
<div id="add-form-container" class="form-container" style="display: none;">
<form action="<?php $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
         <h3>AJOUTER UN NOUVEAU PRODUIT</h3>
         <input type="text" placeholder="entrez le nom du produit" name="nom_produit" class="box">
         <input type="text" placeholder="entrez le prix du produit" id="prix" name="prix" class="box">

         <select name="id_fournisseur" id="fournisseur" method="POST">
    <?php 
    $query = "SELECT id_fournisseur, nom_entreprise FROM fournisseur";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['id_fournisseur'] . '">' . $row['nom_entreprise'] . '</option>';
    } 
    ?> 
</select>
         <input type="file" accept="image/png, image/jpeg, image/jpg" name="image" class="box">
         <input type="submit" class="btn" name="add_product" value="ajouter un produit">
      </form>
    </div>
</div>
<section style="padding-top:50px; padding-botton:50px">
<div class="containers">
<div class="containers">
   <div id="search-results"></div> <!-- Move this div above the search input -->
    <div class="search-container" >
        <form id="search-form" style="">
            <div class="searchx">
            <div class="search-icon"><i class="fas fa-search"></i></div>
                <div class="search-input">
                    <input type="text" name="query" placeholder="Rechercher des produits...">
                </div>
                <span class="clear" onclick="document.getElementsByName('query')[0].value=''; searchResults.innerHTML = '';"></span>
            </div>
        </form>
    </div>
</div>
        <div class="container">

            <div class="row">
            <?php
            if (!empty($message)) {
                echo '<div id="message-container" class="alert alert-info">';
                foreach ($message as $msg) {
                    echo $msg . '<br>';
                }
                echo '</div>';
            }
           
            $select = mysqli_query($conn, "SELECT * FROM produit ORDER BY id_produit DESC");
            ?>

<section class="table__body">
                          <table>
       <thead>
   <tr>          <th>action</th>
                <th>N°</th>
               <th>image du produit</th>
               <th>nom du produit</th>
               <th>prix du produit</th>
               <th>fournisseur</th>
               
            </tr>
            </thead>
            <?php  $i = 1; while($row = mysqli_fetch_assoc($select)){ ?>  
                <tr>
                <td>
   <a href="update.php?edit=<?php echo $row['id_produit'];?>" class="btn" style="background-color:rgb(12, 159, 12); color:white;"> <i class="fas fa-edit"></i>modifier </a>
</td>
        <td><?php echo $i ?></td>
   <td><img src="../img/<?php echo $row['image']; ?>" height="100" alt=""></td>
   <td><?php echo $row['nom_produit']; ?></td>
   <td><?php echo $row['prix']; ?> DH</td>
 
<td>
<?php
$fournisseur_id = $row['id_fournisseur'];
$query = "SELECT nom_entreprise FROM fournisseur WHERE id_fournisseur = '$fournisseur_id'";
$result = mysqli_query($conn, $query);
if ($row = mysqli_fetch_assoc($result)) {
    echo $row['nom_entreprise'];
} else {
    echo "N/A";
}
?>
</td>
</tr>
         <?php $i++; } ?>
              
         </table>
<br><br><br>
            </div>
</div>
</section>

<script>
        var addButton = document.querySelector('.add-button');
        var formContainer = document.getElementById('add-form-container');

        addButton.addEventListener('click', function () {
            if (formContainer.style.display === 'none') {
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
  
	<script>



const icon = document.querySelector('.search-icon');
const search = document.querySelector('.searchx');
const searchResultsContainer = document.getElementById('search-results-container');

icon.onclick = function () {
    search.classList.toggle('active');
    if (search.classList.contains('active')) {
        searchResultsContainer.classList.add('active');
    } else {
        searchResultsContainer.classList.remove('active');
    }
};


	</script>
  <script>
    // Function to show the message and then hide it after 3 seconds
    function showMessage() {
        var messageContainer = document.getElementById('message-container');
        messageContainer.style.display = 'block';

        setTimeout(function () {
            messageContainer.style.display = 'none';
        }, 3000); // 3000 milliseconds = 3 seconds
    }

    // Call the showMessage function when the page loads
    window.onload = showMessage;
</script>

<script>
    
		const form = document.getElementById('search-form');
		const searchResults = document.getElementById('search-results');
		let timeoutId;

		form.addEventListener('input', () => {
			clearTimeout(timeoutId);

			const query = form.elements.query.value;

      if (query.trim() !== '') {
    
    timeoutId = setTimeout(() => {
      const xhr = new XMLHttpRequest();
      
      xhr.open('POST', 'recherche.php');
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      
      xhr.onload = () => {
        if (xhr.status === 200) {
          const data = JSON.parse(xhr.responseText);
          
          if (data.length > 0) {
            let html = '';
            for (let i = 0; i < data.length; i++) {
              html += `
               <a href="produit.php?id_produit=${data[i].id_produit}" class="searchbox-link">
                <div class="searchproduct">
                  <h3 class="product-name">${data[i].nom_produit}</h3>
                </div>
              </a>

              `;
            }
            
            searchResults.innerHTML = html;
          } else {
            searchResults.innerHTML = '<p>Aucun résultat trouvé.</p>';
          }
        } else {
          searchResults.innerHTML = "<p>Quelque chose s'est mal passé. Veuillez réessayer plus tard.</p>";
        }
      };
      
      xhr.send(`query=${query}`);
    }, 500);
  } else {
    searchResults.innerHTML = '';
  }
});


  </script>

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
