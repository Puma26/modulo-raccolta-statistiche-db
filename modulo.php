<?php
require "connessione.php";


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/code.css">
    <title>Homepage</title>
</head>
<body>
    <main>
        <form action="elabora.php" method="GET">
            <fieldset>
                <legend>Inserisci fino a 10 numeri (0 = ignorato)</legend>
                <input type="number" name="numero1" id="number1" value="0">
                <input type="number" name="numero2" id="number2" value="0">
                <input type="number" name="numero3" id="number3" value="0">
                <input type="number" name="numero4" id="number4" value="0">
                <input type="number" name="numero5" id="number5" value="0">
                <input type="number" name="numero6" id="number6" value="0">
                <input type="number" name="numero7" id="number7" value="0">
                <input type="number" name="numero8" id="number8" value="0">
                <input type="number" name="numero9" id="number9" value="0">
                <input type="number" name="numero10" id="number10" value="0">
            </fieldset>
            <fieldset>
                <legend>Operazioni da calcolare</legend>
                <input type="checkbox" name="somma" id="somma">
                <label for="somma">Somma</label>
                <input type="checkbox" name="prodotto" id="prodotto">
                <label for="prodotto">Prodotto</label>
                <input type="checkbox" name="media" id="media">
                <label for="media">Media</label>
                <input type="checkbox" name="min" id="min">
                <label for="min">Minimo</label>
                <input type="checkbox" name="max" id="max">
                <label for="max">Massimo</label>
            </fieldset>
            <fieldset>
                <legend>Ordinamento</legend>
                <input type="radio" name="ordinamento" id="none" value="none"> 
                <label for="none">Nessuno</label>
                <input type="radio" name="ordinamento" id="asc" value="asc">
                <label for="asc">Crescente</label>
                <input type="radio" name="ordinamento" id="desc" value="desc">
                <label for="desc">Decrescente</label>
            </fieldset>
            <button type="submit">Elabora e Salva</button>
            <button type="reset">Azzera</button>
        </form>
        <div>
            <fieldset>
                <legend>Ultime 5 elaborazioni salvate (Database)</legend>

                <table>
                    <tr>
                        <th>Data</th>
                        <th>Numeri</th>
                        <th>Somma</th>
                        <th>Prodotto</th>
                        <th>Media</th>
                        <th>Min</th>
                        <th>Max</th>
                    </tr>

                </table>
            </fieldset>
        </div>
    </main>
</body>
</html>