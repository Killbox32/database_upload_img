<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $people = [
            [
                'name' => ' ko ko ',
                'age' => 20,
                'gender' => 'male',
                'position' => 'It',
            ],
            [
                'name' => ' sam sam ',
                'age' => 18,
                'gender' => 'male',
                'position' => 'Account'
            ]
        ];
        foreach ($people as $person) {
            foreach ($person as $key => $value){
                ?>
                    <h1><?= $key ?> : <?= $value ?></h1>
                <?php
            }
            ?>
                <hr>
            <?php
        }
    ?>
</body>
</html>