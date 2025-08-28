<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Exercício 4</title>
    <style>
    body {
        font-family: Arial;
        margin: 20px;
    }

    table {
        border-collapse: collapse;
    }

    td {
        border: 1px solid #333;
        padding: 5px;
    }
    </style>
</head>

<body>
    <h2>Tabuada</h2>
    <form method="post">
        <input type="number" name="num" placeholder="Digite um número">
        <input type="submit" value="Gerar">
    </form>
    <?php
        if (isset($_POST['num'])) {
            $numero = $_POST['num'];
            echo "<h3>Tabuada do $numero</h3>";
            echo "<table>";
            for ($i = 1; $i <= $numero; $i++){
            
            echo "<tr><td>$numero x $i</td><td>" . ($numero*$i) . "</td></tr>";
            }
            echo "</table>";
            }
 ?>
</body>

</html>