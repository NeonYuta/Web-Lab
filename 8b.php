<?php
$conn = new mysqli("localhost", "root", "", "students");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT * FROM students");
if (!$result) {
    die("Query failed: " . $conn->error);
}
$students = $result->fetch_all(MYSQLI_ASSOC);

function selectionSort(&$rows, $key)
{
    for ($i = 0, $n = count($rows); $i < $n - 1; $i++) {
        $min = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            if (strcasecmp($rows[$j][$key], $rows[$min][$key]) < 0) {
                $min = $j;
            }
        }
        [$rows[$i], $rows[$min]] = [$rows[$min], $rows[$i]];
    }
}
selectionSort($students, "name");
$conn->close();
function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sorted Student Records</title>
    <style>
        body { 
            font: 16px Arial, sans-serif; 
            margin: 24px; 
            background: #f3f4f6; 
            color: #222; }
        h2 { text-align: center; color: #3578c8; 
    }
        table { width: 100%; 
        border-collapse: collapse; 
        background: white; 
    }
        th, td { padding: 10px; 
        border: 1px solid #ddd; 
        text-align: left; }
        th { background: #3578c8; color: white; 
    }
        @media (max-width: 700px) {
            table, tbody, tr, td { display: block; }
            thead { display: none; }
            tr { margin-bottom: 12px; }
            td { text-align: right; }
            td::before { 
                content: attr(data-label); 
                float: left; 
                font-weight: bold; 
            }
        }
    </style>
</head>
<body>
    <h2>Student Records Sorted by Name</h2>
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>USN</th><th>Branch</th><th>Email</th><th>Address</th></tr></thead>
        <tbody>
        <?php foreach ($students as $student): ?>
            <tr>
                <td data-label="ID"><?= h($student["id"]) ?></td>
                <td data-label="Name"><?= h($student["name"]) ?></td>
                <td data-label="USN"><?= h($student["usn"]) ?></td>
                <td data-label="Branch"><?= h($student["branch"]) ?></td>
                <td data-label="Email"><?= h($student["email"]) ?></td>
                <td data-label="Address"><?= h($student["address"]) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
