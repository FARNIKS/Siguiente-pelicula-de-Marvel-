<?php
const API_URL = "https://whenisthenextmcufilm.com/api";
#inicializamos una nueva sesion de cURL; ch = curl handle
$ch = curl_init(API_URL);
//indicar que queremos recibir el resultado de la peticion y no mostrarlo por pantalla
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // devuelve el resultado sin mostrarlo en pantalla 
/*Ejecutamos resultado y 
guardamos el resultado en una variable*/
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // para evitar problemas con certificados SSL, aunque no es recomendable en producción
$result = curl_exec($ch); // para ejecutar la petición y guardar el resultado en una variable
$data = json_decode($result, true); // decodificar el resultado JSON a un array asociativo

curl_close($ch); // cerrar la sesión de cURL    

?>

<head>
    <title>Próxima película de Marvel</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
</head>
<main>
    <h1>Próxima película de Marvel</h1>
    <pre style="font-size: 10px; overflow: scroll; max-height: 300px;">
        <?php var_dump($data); // mostrar el resultado decodificadoz 
        ?>
    </pre>
    <section>
        <img src="<?= $data["poster_url"]; ?>" width="300" alt="Poster de <?= $data["title"]; ?>"
            style=" border-radius: 10px;">
    </section>
    <hgroup>
        <h2><?= $data["title"]; ?> se estrena en <?= $data["days_until"]; ?> días</h2>
        <p>Fecha de estreno: <?= $data["release_date"]; ?></p>
        <p>La siguiente película de Marvel es <?= $data["following_production"]["title"]; ?> se estrena en <?= $data["following_production"]["days_until"]; ?> días</p>

    </hgroup>
</main>


<style>
    :root {
        color-scheme: light dark;
    }

    section {
        display: flex;
        justify-content: center;
    }

    hgroup {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    image {
        margin: 0 auto;
    }

    body {
        display: grid;
        place-content: center;
    }
</style>