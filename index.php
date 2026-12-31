<?php
require __DIR__ . '/connect.php';

$hotel = $pdo->query('SELECT * FROM exam_hotels')->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Hotels</h1>
  <form>
  <label for="hotel_name">hotel name:</label><br>
  <input type="text" id="hotel_name" name="hotel_name"><br>
  <label for="price">price:</label><br>
  <input type="text" id="price" name="price"><br>
  <label for="city_name">city name:</label><br>
  <input type="text" id="city_name" name="city_name">
  <button>subbmit</button>
</form>

  <table border="1">
  <tr>
    <th>hotel_name</th>
    <th>price</th>
    <th>city name</th>
  </tr>
  <?php foreach ($hotel as $hotels): ?>
    <tr>
      <td><?= htmlspecialchars($hotels['hotel_name']) ?></td>
      <td><?= htmlspecialchars($hotels['price']) ?></td>
      <td><?= htmlspecialchars($hotels['city_name']) ?></td>
      <td>
    </tr>
  <?php endforeach; ?>
</table>
</body>
</html>

