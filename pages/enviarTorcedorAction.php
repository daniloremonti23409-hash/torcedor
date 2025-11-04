<?php 


echo "<h1> Dados enviados </h1>";
echo "<p>torcedor: " . $_POST['name'] . "</p>";
echo "<p>CPF: " . $_POST['cpf'] . "</p>";
echo "<p> Email: " . $_POST['email'] . "</p>";
echo "<p>Socio Torcedor:" . $_POST['socio'] . "</p>";
echo "<p> Frequencia:" . $_POST['frequencia'] . "</p>";
echo "<p> Qual o seu clube do coração?" . $_POST['clube'] . "</p>";
echo "<p> possui camisa ofocial?" . $_POST['camisa'] . "</p>";


$socio_torcedor = isset($_POST['socio_torcedor']) ? $_POST['socio_torcedor'] : "Não";
echo "<p> Sou Sócio Torcedor do meu clube " . $socio_torcedor . "</p>";

//var_dump($_POST);

//var_dump($_GET);

//echo "<p>torcedor: {$_POST['name]} </p>";

?>