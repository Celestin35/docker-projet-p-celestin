<?php

$host = getenv('DB_HOST');
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

function getConnection($host, $dbname, $user, $pass)
{
    try {
        return new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (PDOException $e) {
        return null;
    }
}

$pdo = getConnection($host, $dbname, $user, $pass);

function generateBandNames($pdo, $count = 10)
{
    if ($pdo) {
        echo "<p><strong>Communication avec la base de données établie</strong></p>";
    } else {
        echo "<p><strong>Impossible de se connecter à la base de données</strong></p>";
    }

    $adjectives = $pdo->query("SELECT word FROM adjectives")->fetchAll(PDO::FETCH_COLUMN);
    $nouns = $pdo->query("SELECT word FROM nouns")->fetchAll(PDO::FETCH_COLUMN);

    $results = [];

    for ($i = 0; $i < $count; $i++) {
        $adj = $adjectives[array_rand($adjectives)];
        $noun = $nouns[array_rand($nouns)];
        $results[] = "The $adj $noun";
    }

    return $results;
}

$bandNames = generateBandNames($pdo);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Band Names Generator</title>
</head>

<body>

    <h1>Band Names Generator</h1>

    <ul>
        <?php foreach ($bandNames as $name): ?>
            <li><?= htmlspecialchars($name) ?></li>
        <?php endforeach; ?>
    </ul>

</body>

</html>