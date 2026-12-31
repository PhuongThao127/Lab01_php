<?php
$C = 37;
$F = $C * 9 / 5 + 32;
$k = $C +273.15;
?>

<DOCTYPE html>
    <html>
        <head>
            <meta charset="UTF-8">
            <title> Doi nhiet do </title>
        </head>
        <body>
            <h1> CHUONG TRINH DOI NHIET DO </h1>
            <P> Nhiet do Celius: <?php echo $C; ?> do C</P>
             <P> Nhiet do Fahrenheit: <?php echo number_format ($F,2); ?> do F</P>
              <P> Nhiet do Kelvin: <?php echo number_format($K,2); ?> do K</P>
        </body>
    </html>
</DOCTYPE>