<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <h1>Hello world</h1>
  <?php
  echo "<p>วันนี้วันที่: " . date("d/m/Y") . "</p>";

  $productsName = "กาแฟเย็น";
  $productsPrice = 50;
  $name = 'Mouse';


  echo "<p>ชื่อสินค้า: $productsName</p>";
  echo "<p>ราคาสินค้า: $productsPrice บาท</p>";
  echo '$name';
  echo '<br>';
  echo "$name";
  echo '<br>';
  echo 'Product: ' . $name;
  echo '<br>';
  echo '<br>';


  ?>


  <?php
  $value = 100;

  var_dump($value);
  echo '<br>';
  $value = 99.50;
  var_dump($value);
  echo '<br>';

  $value = 'PHP';
  var_dump($value);
  echo '<br>';
  echo gettype($value);
  ?>
  <?php
  var_dump(5 == '5');
  echo '<br>';
  var_dump(5 === '5');

  ?>

  <?php
  $products = ['Keyboard', 'Mouse'];

  $products[] = 'Monitor';
  $products[1] = 'Wireless Mouse';
  echo '<pre>';
  print_r($products)
    ?>


  <?php
  function showTitle($title)
  {
    echo "<h1>$title</h1>";
  }
  showTitle("Product Management");
  showTitle("Product 1");
  showTitle("Product 2");

  ?>

  <?php
  function celsiusToFahrenheit($celsius)
  {
    return $celsius * 9 / 5 + 32;
  }

  function fahrenheitToCelsius($fahrenheit)
  {
    return ($fahrenheit - 32) * 5 / 9;
  }

  echo '<p>0 °C = ' . celsiusToFahrenheit(37) . ' °F</p>';
  echo '<p>0 °F = ' . fahrenheitToCelsius(100) . ' °C</p>';
  ?>

</body>


</html>
