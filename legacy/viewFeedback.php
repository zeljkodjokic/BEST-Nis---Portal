<?php
include("func.php");
include("database.php");

global $databaseHost;
global $databaseName;
global $databaseUser;
global $databasePassword;

$aDBLink = mysql_connect($databaseHost, $databaseUser, $databasePassword);
encod();

$returned = array();
$i = 0;

if (!empty($aDBLink)) {
    if (mysql_select_db($databaseName, $aDBLink)) {
        $aSQL = "SELECT * FROM hr_fr_feedback";
        $aQResult = mysql_query($aSQL, $aDBLink) or die (sql_failure_handler($aSQL, mysql_error()));

        if ($aQResult) {
            while ($aRow = mysql_fetch_array($aQResult)) {
                $returned[$i] = array();
                $returned[$i][0] = $aRow["app"];
                $returned[$i][1] = $aRow["type"];
                $returned[$i][2] = $aRow["feedback"];
                $i++;
            }
        } else {
            $returned[$i++] = null;
        }
    } else {
        return false;
    }
} else {
    return false;
}
echo "<table border=1>";
foreach ($returned as $feedback) {
    echo "<tr><td>";
    echo $feedback[0] . " </td><td>" . $feedback[1];
    echo "<td/><td width='500' style='word-wrap:break-word;'>";
    echo $feedback[2];
    echo "</td></tr>";
}
echo "</table>";
?>