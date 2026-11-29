<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'erp');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['checkout'])) {
    $user_id = $_SESSION['user_id'];
    $grand_total = $_POST['grand_total'];

    // Insert the checkout information into the 'commande' table
    $insert_commande = mysqli_query($conn, "INSERT INTO commande (id_client, grand_total) VALUES ('$user_id', '$grand_total')");

    if ($insert_commande) {
        // Get the ID of the newly inserted commande
        $commande_id = mysqli_insert_id($conn);

        // Fetch cart items
        $cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id'");

        if (mysqli_num_rows($cart_query) > 0) {
            while ($fetch_cart = mysqli_fetch_assoc($cart_query)) {
                $id_produit=$fetch_cart['id_produit'];
                $nom_produit = $fetch_cart['nom_produit'];
                $prix = $fetch_cart['prix'];
                $quantite = $fetch_cart['quantite'];

                // Insert cart items into 'commande_produit' table
                mysqli_query($conn, "INSERT INTO order_details (id_produit,id_commande, nom_produit, prix, quantite) VALUES ('$id_produit','$commande_id', '$nom_produit', '$prix', '$quantite')");
            }

            // Clear the user's cart
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");

            // Redirect to the confirmation page with the commande_id
            header("Location: confirmation.php?id_commande=$commande_id");
            exit();
        } else {
            echo "No items in cart";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header('Location: index1.php');
    exit();
}
?>
