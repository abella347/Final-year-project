<?php
class Scan {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getUserScans($userId, $limit = 20) {
        $query = "(SELECT 'URL' as type, url as input, risk_level, risk_score, created_at FROM url_scans WHERE user_id = :u1) 
                  UNION ALL 
                  (SELECT 'Email' as type, content as input, risk_level, risk_score, created_at FROM email_scans WHERE user_id = :u2) 
                  ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':u1', $userId);
        $stmt->bindParam(':u2', $userId);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
