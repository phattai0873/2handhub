<?php
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

require_once __DIR__."/../../config/db_connect.php";

class Chat implements MessageComponentInterface {
    protected $clients;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        echo "New connection: {$conn->resourceId}\n";
    }

public function onMessage(ConnectionInterface $from, $msg) {
    echo "Received raw: $msg\n";

    $data = json_decode($msg, true);
    if (!$data) {
        echo "Lỗi JSON\n";
        return;
    }

    echo "Data decoded:\n";
    print_r($data);

    $this->saveMessageToDatabase($data['sender_id'], $data['receiver_id'], $data['content']);

    foreach ($this->clients as $client) {
        $client->send(json_encode($data));
    }
}

private function saveMessageToDatabase($sender_id, $receiver_id, $content) {
    global $conn;

    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)");
    
    if (!$stmt) {
        echo "Prepare failed: " . $conn->error . "\n";
        return;
    }

    if (!$stmt->bind_param("iis", $sender_id, $receiver_id, $content)) {
        echo "Bind failed: " . $stmt->error . "\n";
        return;
    }

    if (!$stmt->execute()) {
        echo "Execute failed: " . $stmt->error . "\n";
    } else {
        echo "Message saved successfully.\n";
    }

    $stmt->close();
}

    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "Error: {$e->getMessage()}\n";
        $conn->close();
    }
}
