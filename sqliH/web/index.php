<?php

declare(strict_types=1);

require_once 'config.php';

$database = new ChallengeDatabase();
$queryValue = $_GET['query'] ?? '%';

$sql = sprintf(
    'SELECT username FROM %s WHERE username LIKE "%s"',
    $database->getTableName(),
    $queryValue
);

$resultsOutput = '';

try {
    error_log(sprintf('DEBUG: query=%s', $queryValue));
    $result = $database->queryUnsafe($sql);

    if ($result !== false) {
        $usernames = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $usernames[] = $row['username'];
        }
        $resultsOutput = implode("\n", $usernames);
    }
} catch (Throwable $error) {
    $resultsOutput = 'SQL error: ' . $error->getMessage();
}

$redactedSql = str_replace($database->getTableName(), 'REDACTED', $sql);

$safeQueryValue = htmlspecialchars($queryValue, ENT_QUOTES, 'UTF-8');
$safeSql = htmlspecialchars($redactedSql, ENT_QUOTES, 'UTF-8');
$safeResults = htmlspecialchars($resultsOutput, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>User Query Service</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: #050e1c;
            color: #cdd9f2;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wrapper {
            width: 560px;
            background: rgba(10, 20, 40, 0.92);
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
        }

        h1 {
            margin-top: 0;
            font-size: 1.6rem;
            color: #fff;
        }

        .image-wrapper {
            width: 180px;
            height: 180px;
            margin: 12px auto 24px;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.35);
        }

        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        form {
            display: flex;
            gap: 12px;
            margin-bottom: 18px;
        }

        input[type="text"] {
            flex: 1;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #33456b;
            background: #0b172b;
            color: #fff;
            font-size: 1rem;
        }

        button {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            background: #3d7eff;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        pre {
            background: #020817;
            padding: 14px;
            border-radius: 8px;
            overflow-x: auto;
            border: 1px solid #1c2944;
            color: #9fb4e6;
        }

        hr {
            border: none;
            border-top: 1px solid #1c2944;
            margin: 24px 0;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <h1>Welcome to the user query service!</h1>
    <div class="image-wrapper">
        <img src="IMG_5591.png" alt="Access Control">
    </div>
    <form method="get">
        <label>
            Query:
            <input type="text" name="query" value="<?= $safeQueryValue ?>">
        </label>
        <button type="submit">Submit</button>
    </form>
    <hr>
    <strong>Query:</strong>
    <pre><?= $safeSql ?></pre>
    <strong>Results:</strong>
    <pre><?= $safeResults ?></pre>
</div>
</body>
</html>
