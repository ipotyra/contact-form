<?php   


$nome = $_POST["nome"] ?? '';
$sobrenome = $_POST["sobrenome"] ?? '';
$email = $_POST["email"] ?? '';
$cor = $_POST["cor"] ?? '';
$estado_codigo = $_POST["estado"] ?? '';
$lugar = $_POST["lugar"] ?? '';
$sobrevoce = $_POST["sobrevoce"] ?? '';

$message = "<span style='color: #59429d; font-size: 1.5em;'> <b>Obrigada $nome $sobrenome, em breve entraremos em contato!</b><br><br>";
$messages = "<b>Recapitulando suas informacoes enviadas:</b><br><b>Nome:</b> $nome <br><b>Sobrenome:</b> $sobrenome <br><b>Email:</b> $email <br><b>Cor favorita:</b> $cor <br><b>Seu Estado:</b> $estado_codigo <br><b>Lugar favorito:</b> $lugar <br><b>Um pouco sobre voce:</b> $sobrevoce";
echo $message;
echo $messages;

?>