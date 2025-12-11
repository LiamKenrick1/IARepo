<?php 
if(!isset($_GET['juego'])){
    header("Location: Paginadeinicio.html");
    exit();
}

$juego = htmlspecialchars($_GET['juego']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Compra - <?= $juego ?></title>
    <style>
        body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, lightgrey, white);
    margin: 0;
    padding: 0;
}

.form-container {
    background-image: url('img/fondo2.jpg'); 
    background-size: cover;      
    background-position: center; 
    background-repeat: no-repeat; 
    width: 100%;
    height: 100vh; 
    display: flex;
    flex-direction: column;
    justify-content: center; 
    align-items: center;     
    padding: 40px;
    box-sizing: border-box;
}

h2 {
    text-align: center;
    margin-bottom: 40px;
    color: #333;
    font-size: 28px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
    font-size: 16px;
}

input {
    width: 100%;
    max-width: 500px; 
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
    box-sizing: border-box;
}

input:focus {
    border-color: #ff4c4c;
    outline: none;
    box-shadow: 0 0 5px rgba(255,76,76,0.5);
}

button {
    width: 100%;
    max-width: 500px; 
    padding: 16px;
    background: #ff4c4c;
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 18px;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

button:hover {
    background: #e53e3e;

}

.game-info {
    text-align: center;
    margin-bottom: 30px;
    font-size: 22px;
    font-weight: bold;
    color: black;
}

    </style>
</head>
<body>

<div class="form-container">
    <h2>Formulario de Compra</h2>

    <div class="game-info">
        <?= $juego ?>
    </div>

    <form action="procesar.php" method="POST">
        <input type="hidden" name="juego" value="<?= $juego ?>">

        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Apellido(s)</label>
        <input type="text" name="apellidos" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Tarjeta de crédito</label>
        <input type="text" name="tarjeta" required>

<button type="button" class="button" onclick="window.location.href='fin.html'">Finalizar compra</button>
</div>

</body>
</html>
