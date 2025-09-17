

<?php
$conn = mysqli_connect("localhost", "root", "", "gestion_users");
$sql = "SELECT * FROM utilisateurs";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
echo "ID: " . $row['id'] . " - Nom: " . $row['nom'] . " - Email: " .
$row['email'] . "<br>";
}
?>

<?php
$conn = mysqli_connect("localhost", "root", "", "gestion_users");
$sql = "UPDATE utilisateurs SET email = 'alice_new@mail.com' WHERE id = 1";
mysqli_query($conn, $sql);
?>

<?php
$conn = mysqli_connect("localhost", "root", "", "gestion_users");
$sql = "DELETE FROM utilisateurs WHERE id = 1";
mysqli_query($conn, $sql);
?>



