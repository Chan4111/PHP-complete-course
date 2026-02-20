<?php
$host = "localhost";
$dbname = "multiplereservation";
$username = "root";
$password = "";

$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

$filename = __DIR__ . "/database_dump.sql";
$file = fopen($filename, "w");

/* Header */
fwrite($file, "-- Custom PHP SQL Dump\n");
fwrite($file, "-- Generation Time: " . date("Y-m-d H:i:s") . "\n\n");
fwrite($file, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
fwrite($file, "START TRANSACTION;\n\n");

/* Get all tables */
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

foreach ($tables as $table) {

    fwrite($file, "\n-- ---------------------------------------\n");
    fwrite($file, "-- Table structure for table `$table`\n");
    fwrite($file, "-- ---------------------------------------\n\n");

    /* Table Structure */
    $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC);
    fwrite($file, $create['Create Table'] . ";\n\n");

    /* Table Data */
    fwrite($file, "-- Dumping data for table `$table`\n\n");

    $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($rows)) {

        $columns = "`" . implode("`,`", array_keys($rows[0])) . "`";

        foreach ($rows as $row) {

            $values = array_map(function($v){
                if ($v === null) return "NULL";
                return "'" . str_replace("'", "''", $v) . "'";
            }, array_values($row));

            fwrite($file, "INSERT INTO `$table` ($columns) VALUES (" . implode(",", $values) . ");\n");
        }

        fwrite($file, "\n");
    }
}

fwrite($file, "COMMIT;\n");
fclose($file);

echo "✅ Full database dump created: " . $filename;
?>