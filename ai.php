<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);


if (!isset($_GET['id'])) {
    die("Error: No patient ID provided");
}

$patientId = intval($_GET['id']);


$conn = mysqli_connect('localhost', 'root', '', 'medicine');
if (!$conn) {
    die("Database connection error: " . mysqli_connect_error());
}


$query = "SELECT name, disease FROM patient WHERE ID = $patientId";
$result = mysqli_query($conn, $query);
$patient = mysqli_fetch_assoc($result);

if (!$patient) {
    die("Error: patient not found.");
}

$name = $patient['name'];
$disease = $patient['disease'];


$url = "https://openrouter.ai/api/v1/chat/completions";
$apiKey = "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"; // <-- replace with your key

$payload = json_encode([
    "model" => "openai/gpt-oss-20b:free",
    "messages" => [
        ["role" => "system", "content" => "You are a medical assistant. Give safe, non-diagnostic advice."],
        ["role" => "user", "content" => "The patient has this disease: $disease. Suggest possible treatments or cures in simple language."]
    ],
    "extra_body" => [
        "reasoning" => ["enabled" => true]
    ]
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $apiKey"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

// Decode AI response
$data = json_decode($response, true);
$aiResponse = $data['choices'][0]['message']['content'] ?? "AI did not return a response.";

?>
<!DOCTYPE html>
<html>
<head>
    <title>AI Medical Advice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>AI Medical Advice</h2>
    <p><strong>Patient:</strong> <?= htmlspecialchars($name) ?></p>
    <p><strong>Disease:</strong> <?= htmlspecialchars($disease) ?></p>

    <h3>AI Suggested Treatments:</h3>
    <div style="white-space: pre-wrap; font-size: 18px; line-height: 1.5;">
        <?= htmlspecialchars($aiResponse) ?>
    </div>

    <br>
    <a class="button-link" href="check.php">Back to Database</a>
</div>
</body>
</html>
