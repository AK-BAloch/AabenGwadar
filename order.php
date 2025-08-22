<?php
// order.php
header('Content-Type: application/json');
include 'db.php';

// read JSON
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
  http_response_code(400);
  echo json_encode(['status'=>'error','error'=>'No data received']);
  exit;
}

$name    = $conn->real_escape_string($data['name'] ?? '');
$phone   = $conn->real_escape_string($data['phone'] ?? '');
$address = $conn->real_escape_string($data['address'] ?? '');
$notes   = $conn->real_escape_string($data['notes'] ?? '');
$items   = $conn->real_escape_string($data['items'] ?? '');
$total   = $conn->real_escape_string($data['total'] ?? 0.00);

// insert into DB
$sql = "INSERT INTO orders (customer_name, phone, address, notes, order_items, total)
        VALUES ('$name','$phone','$address','$notes','$items','$total')";

if ($conn->query($sql) === TRUE) {
    // Send email notification
    $to = "akbaloch0000@gmail.com";
    $subject = "🛒 New Order — Aab en Gwadar";
    $message = "New order received:\n\n".
               "Name: $name\n".
               "Phone: $phone\n".
               "Address: $address\n".
               "Items: $items\n".
               "Total: PKR $total\n".
               "Notes: $notes\n\n".
               "Time: ".date('Y-m-d H:i:s')."\n";
    $headers = "From: Aab en Gwadar <noreply@yourdomain.com>\r\n";

    // Try to send email (may need SMTP setup on some hosts)
    @mail($to, $subject, $message, $headers);

    echo json_encode(['status'=>'success']);
} else {
    http_response_code(500);
    echo json_encode(['status'=>'error','error'=>$conn->error]);
}

$conn->close();
?>
