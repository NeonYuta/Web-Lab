<?php
$countFile = 'count.txt';
if (!file_exists($countFile)) {
    file_put_contents($countFile, '0');
}
$count = (int)file_get_contents($countFile);
$count++;
file_put_contents($countFile, $count);
?>
<!DOCTYPE html>
<head>
    <title>Visitor Counter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
            margin: 0;
        }
        .container {
            text-align: center;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
        }
        .count {
            font-size: 2em;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Visitor Counter</h1>
        <p class="count">You are visitor number: <?php echo $count; ?></p>
    </div>
</body>
</html>

