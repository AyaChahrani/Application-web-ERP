<?php
//bedli rahmapc b smia dial base de donnée dialek

$conn = new mysqli("localhost", "root", "", "erp");

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
  }
  
  $query = $conn->real_escape_string($_POST['query']);

  //bedli products b smia dial base donnée li fiha les produits 
  //bedli name b smia dial lcolonne li diha smia dial les produits
  //bedli description ou category b colonnes li i9der utilisateur i9alb 3la chi 7aja fihom
                                    //name// 
  $sql = "SELECT * FROM produit WHERE nom_produit LIKE '%$query%'";
  $result = $conn->query($sql);
  
  if ($result->num_rows > 0) {
    $data = array();
    
    while ($row = $result->fetch_assoc()) {
      $data[] = $row;
    }
    
    echo json_encode($data);
  } else {
    echo json_encode(array());
  }
  
  $conn->close();
  
  ?>
