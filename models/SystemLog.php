<?php
class SystemLog {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function log($userId, $action, $detail) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $stmt = $this->db->prepare("INSERT INTO system_logs (user_id, action, detail, ip_address) VALUES (:user, :action, :detail, :ip)");
        $stmt->bindParam(':user', $userId);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':detail', $detail);
        $stmt->bindParam(':ip', $ip);
        return $stmt->execute();
    }
}
?>
