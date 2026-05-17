<<<<<<< HEAD
<?php
// Simple WebSocket server for real-time messaging
// Note: This is a basic implementation. For production, consider using ReactPHP or similar

require_once 'config/database.php';

class WebSocketServer {
    private $socket;
    private $clients = [];
    private $db;

    public function __construct($host = 'localhost', $port = 8080) {
        $this->db = new Database();
        $this->socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
        socket_set_option($this->socket, SOL_SOCKET, SO_REUSEADDR, 1);
        socket_bind($this->socket, $host, $port);
        socket_listen($this->socket);
        
        echo "WebSocket server started on $host:$port\n";
    }

    public function run() {
        while (true) {
            $read = array_merge([$this->socket], $this->clients);
            $write = null;
            $except = null;
            
            if (socket_select($read, $write, $except, 0, 100000) > 0) {
                if (in_array($this->socket, $read)) {
                    $client = socket_accept($this->socket);
                    $this->clients[] = $client;
                    echo "New client connected\n";
                }
                
                foreach ($this->clients as $key => $client) {
                    if (in_array($client, $read)) {
                        $data = socket_read($client, 1024);
                        
                        if ($data === false || $data === '') {
                            unset($this->clients[$key]);
                            socket_close($client);
                            echo "Client disconnected\n";
                            continue;
                        }
                        
                        $this->handleMessage($client, $data);
                    }
                }
            }
        }
    }

    private function handleMessage($client, $data) {
        $message = json_decode($data, true);
        
        if (!$message) {
            return;
        }
        
        switch ($message['type']) {
            case 'message':
                $this->broadcastMessage($message);
                break;
            case 'typing':
                $this->broadcastTyping($message);
                break;
            case 'online':
                $this->updateOnlineStatus($message);
                break;
        }
    }

    private function broadcastMessage($message) {
        $response = json_encode([
            'type' => 'message',
            'data' => $message['data']
        ]);
        
        foreach ($this->clients as $client) {
            socket_write($client, $response);
        }
    }

    private function broadcastTyping($message) {
        $response = json_encode([
            'type' => 'typing',
            'data' => $message['data']
        ]);
        
        foreach ($this->clients as $client) {
            socket_write($client, $response);
        }
    }

    private function updateOnlineStatus($message) {
        // Update user online status in database
        $userId = $message['data']['user_id'];
        $isOnline = $message['data']['is_online'];
        
        $this->db->query(
            "INSERT INTO user_status (user_id, is_online, last_seen) VALUES (?, ?, NOW()) 
             ON DUPLICATE KEY UPDATE is_online = ?, last_seen = NOW()",
            [$userId, $isOnline, $isOnline]
        );
    }
}

// Start the WebSocket server
$server = new WebSocketServer();
$server->run();
?>
=======
<?php
// Simple WebSocket server for real-time messaging
// Note: This is a basic implementation. For production, consider using ReactPHP or similar

require_once 'config/database.php';

class WebSocketServer {
    private $socket;
    private $clients = [];
    private $db;

    public function __construct($host = 'localhost', $port = 8080) {
        $this->db = new Database();
        $this->socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
        socket_set_option($this->socket, SOL_SOCKET, SO_REUSEADDR, 1);
        socket_bind($this->socket, $host, $port);
        socket_listen($this->socket);
        
        echo "WebSocket server started on $host:$port\n";
    }

    public function run() {
        while (true) {
            $read = array_merge([$this->socket], $this->clients);
            $write = null;
            $except = null;
            
            if (socket_select($read, $write, $except, 0, 100000) > 0) {
                if (in_array($this->socket, $read)) {
                    $client = socket_accept($this->socket);
                    $this->clients[] = $client;
                    echo "New client connected\n";
                }
                
                foreach ($this->clients as $key => $client) {
                    if (in_array($client, $read)) {
                        $data = socket_read($client, 1024);
                        
                        if ($data === false || $data === '') {
                            unset($this->clients[$key]);
                            socket_close($client);
                            echo "Client disconnected\n";
                            continue;
                        }
                        
                        $this->handleMessage($client, $data);
                    }
                }
            }
        }
    }

    private function handleMessage($client, $data) {
        $message = json_decode($data, true);
        
        if (!$message) {
            return;
        }
        
        switch ($message['type']) {
            case 'message':
                $this->broadcastMessage($message);
                break;
            case 'typing':
                $this->broadcastTyping($message);
                break;
            case 'online':
                $this->updateOnlineStatus($message);
                break;
        }
    }

    private function broadcastMessage($message) {
        $response = json_encode([
            'type' => 'message',
            'data' => $message['data']
        ]);
        
        foreach ($this->clients as $client) {
            socket_write($client, $response);
        }
    }

    private function broadcastTyping($message) {
        $response = json_encode([
            'type' => 'typing',
            'data' => $message['data']
        ]);
        
        foreach ($this->clients as $client) {
            socket_write($client, $response);
        }
    }

    private function updateOnlineStatus($message) {
        // Update user online status in database
        $userId = $message['data']['user_id'];
        $isOnline = $message['data']['is_online'];
        
        $this->db->query(
            "INSERT INTO user_status (user_id, is_online, last_seen) VALUES (?, ?, NOW()) 
             ON DUPLICATE KEY UPDATE is_online = ?, last_seen = NOW()",
            [$userId, $isOnline, $isOnline]
        );
    }
}

// Start the WebSocket server
$server = new WebSocketServer();
$server->run();
?>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
