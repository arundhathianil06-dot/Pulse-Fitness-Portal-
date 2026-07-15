<?php
// Allow cross-origin requests and define JSON content type
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// 1. Database Credentials
$host = 'localhost';
$dbname = 'pulse_fitness';
$username = 'pulse_admin';    // Replace with your MySQL username
$password = 'pulse_password'; // Replace with your MySQL password

try {
    // 2. Connect to the database using PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Enable exception handling for database errors
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 3. Read the incoming JSON data from the fetch request
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // Verify data exists
    if ($data) {
        // 4. Prepare the SQL statement to prevent SQL injection
        $sql = "INSERT INTO daily_logs (name, weight, energy_level, sleep_quality) VALUES (:name, :weight, :energy, :sleep)";
        $stmt = $pdo->prepare($sql);

        // 5. Execute the query with the mapped data
        $stmt->execute([
            ':name' => $data['name'],
            ':weight' => $data['weight'],
            ':energy' => $data['energy'],
            ':sleep' => $data['sleep']
        ]);

        // Send a success response back to the browser
        http_response_code(200);
        echo json_encode(["message" => "Log saved successfully to MySQL!"]);
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Invalid JSON data received."]);
    }

} catch (PDOException $e) {
    // Return an error if the database connection or query fails
    http_response_code(500);
    echo json_encode(["message" => "Database Error: " . $e->getMessage()]);
}
?>
