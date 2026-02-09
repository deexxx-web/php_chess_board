<!DOCTYPE html>
<html>
<head>
    <style>
        table {
            border-collapse: collapse;
        }
        td {
            width: 60px;
            height: 60px;
        }
        .black {
            background-color: black;
        }
        .white {
            background-color: white;
        }
    </style>
</head>
<body>

<?php
echo "<table border='1'>";

for ($row = 1; $row <= 4; $row++) {
    echo "<tr>";
    for ($col = 1; $col <= 4; $col++) {
        if (($row + $col) % 2 == 0) {
            echo "<td class='white'></td>";
        } else {
            echo "<td class='black'></td>";
        }
    }
    echo "</tr>";
}

echo "</table>";
?>

</body>
</html>
