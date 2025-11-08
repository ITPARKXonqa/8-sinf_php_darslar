<?php
$talabalar = [
    ['ism'=>"Shamshod", 'familiya'=>"Abdullayev", 'yoshi'=>16,'bahosi'=>5],
    ["ism" => "Ali", "familiya" => "Ozodov","yoshi" => 15,'bahosi' => 5],
    ["ism" => "Odilbek", "familiya" => "Karimov","yoshi" => 16, 'bahosi' => 4],
    ["ism" => "Bekzod", "familiya" => "Masharipov","yoshi" => 14, 'bahosi' => 5],
    ["ism" => "Azamat", "familiya" => "Omonov","yoshi" => 15, 'bahosi' => 5],
    ["ism" => "Bobur", "familiya" => "Hakimov","yoshi" => 15, 'bahosi' => 5],
    ["ism" => "Sardor", "familiya" => "Abdullayev","yoshi" => 17, 'bahosi' => 5],
];

?>


<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chiroyli Jadval</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <h2 class="title">Talabalar Ro'yxati</h2>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Ism</th>
        <th>Familiya</th>
        <th>Yosh</th>
        <th>Bahosi</th>
      </tr>
    </thead>
    <tbody>
        <?php foreach($talabalar as $key => $item): ?>
            <tr>
                
                <td><?php echo ++$key ?></td>
                <td> <?= $item['ism'] ?></td>
                <td><?= $item['familiya'] ?></td>
                <td><?php echo $item['yoshi'] ?></td>
                <td><?php echo $item['bahosi'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
  </table>

</body>
</html>