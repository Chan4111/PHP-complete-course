<?php
$host = "localhost";
$dbname = "multiplereservation";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    /**
     * Dump a single table or all tables
     * @param string|null $tableName
     * @return string SQL file path
     */
    function dump($tableName = null) {
        global $pdo;

        $filename = __DIR__ . "/" . ($tableName ?? "all_tables") . "_dump.sql";
        $fh = fopen($filename, 'w');
        if (!$fh) throw new Exception("Cannot open file: $filename");

        // Get tables
        $tables = $tableName ? [$tableName] : $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            // Table structure
            $createStmt = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_ASSOC)['Create Table'];
            fwrite($fh, "-- Structure for table `$table`\n$createStmt;\n\n");

            // Table data
            $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
            if ($rows) {
                $cols = array_map(fn($c) => "`$c`", array_keys($rows[0]));
                $colStr = implode(",", $cols);

                $insertSQL = implode("\n", array_map(function($row) use ($table, $colStr) {
                    $vals = array_map(fn($v) => isset($v) ? "'" . str_replace("'", "''", $v) . "'" : "NULL", array_values($row));
                    return "INSERT INTO `$table` ($colStr) VALUES (" . implode(",", $vals) . ");";
                }, $rows));

                fwrite($fh, $insertSQL . "\n\n");
            }
        }

        fclose($fh);
        return $filename;
    }

    //for a signal table data dump:
    $file1 = dump("reservations"); // single table dump
    echo "Single table dumped at: $file1\n";

    $file2 = dump(); // all tables dump
    echo "All tables dumped at: $file2\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>