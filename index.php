<?php
require 'connect.php';

$stmt = $pdo->prepare(
    'SELECT city_id, city_name
     FROM exam_cities
     INNER JOIN exam_players ON exam_cities
     ORDER BY player_id'
);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Players</h1>
  <button type="button">Insert</button>

  <form>
  <label for="player_name">player name:</label><br>
  <input type="text" id="player_name" name="player_name"><br>
  <label for="age">age:</label><br>
  <input type="int" id="age" name="age">
  <label for="city_id">city ID</label><br>
  <input type="int" id="city_id" name="city_id">
</form>

    <?php foreach ($rows as $row): ?>
      <tr>
        <td><?= htmlspecialchars($row['player_name']) ?></td>
        <td><?= htmlspecialchars($row['age']) ?></td>
        <td><?= htmlspecialchars($row['city_name']) ?></td>
        
        
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>