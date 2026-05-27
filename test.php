<?php

$conn_string = "host=127.0.0.1 port=5432 dbname=esurv user=postgres password=root";
$dbconn = pg_connect($conn_string);

// Check connection
if (!$dbconn) {
    echo "Error: Unable to connect to PostgreSQL.\n";
    exit;
}

echo "<h3>Connected successfully to PostgreSQL</h3>";

// Run a query
$query = "SELECT * FROM loginusers";
$result = pg_query($dbconn, $query);

// Check for query errors
if (!$result) {
    echo "An error occurred while querying.\n";
    exit;
}

// Display results as a simple table
echo "<table border='1' cellpadding='5'>";
echo "<tr>";
for ($i = 0; $i < pg_num_fields($result); $i++) {
    $field_name = pg_field_name($result, $i);
    echo "<th>$field_name</th>";
}
echo "</tr>";

// Fetch rows
while ($row = pg_fetch_assoc($result)) {
    echo "<tr>";
    foreach ($row as $value) {
        echo "<td>" . htmlspecialchars($value) . "</td>";
    }
    echo "</tr>";
}
echo "</table>";

// Close connection
pg_close($dbconn);
?>
