<?php

$apiKey = "d24032ecb2544930b30102822262706";
$city = "Delhi";

$url = "https://api.weatherapi.com/v1/current.json?key=$apiKey&q=$city";

$response = @file_get_contents($url);

$weather = json_decode($response, true);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Weather</title>

    <style>

        body{
            font-family:Arial;
            background:#f2f2f2;
            padding:40px;
        }

        .card{

            width:350px;

            background:white;

            padding:20px;

            border-radius:10px;

            box-shadow:0 0 10px rgba(0,0,0,.2);

        }

    </style>

</head>
<body>

<div class="card">

<h2>Current Weather</h2>

<?php if(isset($weather['location'])){ ?>

<h3><?php echo $weather['location']['name']; ?></h3>

<p>
Temperature:
<?php echo $weather['current']['temp_c']; ?> °C
</p>

<p>
Condition:
<?php echo $weather['current']['condition']['text']; ?>
</p>

<img src="https:<?php echo $weather['current']['condition']['icon']; ?>">

<?php } else { ?>

<p>Unable to fetch weather data.</p>

<?php } ?>

</div>

</body>
</html>