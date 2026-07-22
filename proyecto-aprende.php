<!DOCTYPE html>
<html lang="es">
<?php
const API_URL = "https://whenisthenextmcufilm.com/api";

// iniciar una sesion nueva con la APi
$ch = curl_init(API_URL);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
$data = json_decode($result, true);

curl_close($ch);

?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La proxima prelicula de marvel </title>
    <!-- Centered viewport -->
    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
    <style>
        body {
            background-color: black;
            h1,h2,p
            {color:aliceblue;}
    
            display: grid;
            place-items: center;
    
            min-height: 100vh;
            margin: 0;
        }
    
        main {
            text-align: center;
    
        }
    
        img {
            max-width: 300px;
        }
    </style>
</head>

<body>

    <main>

        <h1>Proxima pelicula de marvel</h1>

        <hgroup>
            <h2><?= $data["title"];  ?> se estrena en <?= $data["days_until"] ?> dias</h2>

            <p>fecha de estreo: <?= $data["release_date"]; ?></p>


        </hgroup>

        <img src="<?= $data["poster_url"] ?>">
    </main>
</body>

</html>