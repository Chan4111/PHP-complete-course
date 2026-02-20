<?php
$filename = __DIR__ . "\\multiplereservation.sql";

$command = "D:\\laragon\\bin\\mysql\\mysql8.4.3\\bin\\mysqldump.exe --host=localhost --user=root --password= --routines --triggers --single-transaction --quick --lock-tables=false --databases multiplereservation > \"$filename\"";

exec("cmd /c $command", $output, $return_var);

if ($return_var === 0 && file_exists($filename) && filesize($filename) > 0) {
    echo "Database dumped successfully: $filename\n";
} else {
    echo "Error dumping database\n";
    var_dump($output);
}
?>
