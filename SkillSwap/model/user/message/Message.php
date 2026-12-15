<?php
class Message
{
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

        public function exchangePourUtilisateur($exchangeId, $userId) {
        $sql = "SELECT e.id, e.sender_id, e.receiver_id, e.status,
                       u.id AS other_id, u.first_name AS other_first, u.last_name AS other_last
                FROM exchanges e
                JOIN users u ON u.id = CASE WHEN e.sender_id = ? THEN e.receiver_id ELSE e.sender_id END
                WHERE e.id = ? AND (e.sender_id = ? OR e.receiver_id = ?)";
        $r = $this->conn->prepare($sql);
        $r->execute([$userId, $exchangeId, $userId, $userId]);
        return $r->fetch(PDO::FETCH_ASSOC);
    }

        public function conversations($userId) {
        $sql = "SELECT e.id AS exchange_id, e.status,
                    CASE WHEN e.sender_id = ? THEN e.receiver_id ELSE e.sender_id END AS other_id,
                    u.first_name AS other_first, u.last_name AS other_last,
                    (SELECT body       FROM messages WHERE exchange_id = e.id ORDER BY id DESC LIMIT 1) AS last_message,
                    (SELECT created_at FROM messages WHERE exchange_id = e.id ORDER BY id DESC LIMIT 1) AS last_message_at,
                    (SELECT COUNT(*)   FROM messages WHERE exchange_id = e.id AND is_read = 0 AND sender_id <> ?) AS unread
                FROM exchanges e
                JOIN users u ON u.id = CASE WHEN e.sender_id = ? THEN e.receiver_id ELSE e.sender_id END
                WHERE (e.sender_id = ? OR e.receiver_id = ?)
                  AND e.status IN ('Accepted', 'Completed')
                ORDER BY (last_message_at IS NULL), last_message_at DESC, e.created_at DESC";
        $r = $this->conn->prepare($sql);
        $r->execute([$userId, $userId, $userId, $userId, $userId]);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }

    public function envoyer($exchangeId, $senderId, $body) {
        $r = $this->conn->prepare("INSERT INTO messages (exchange_id, sender_id, body, is_read) VALUES (?, ?, ?, 0)");
        $r->execute([$exchangeId, $senderId, $body]);
        return (int)$this->conn->lastInsertId();
    }

        public function parExchange($exchangeId, $currentUserId) {
        $sql = "SELECT m.*, u.first_name AS sender_first, u.last_name AS sender_last
                FROM messages m JOIN users u ON m.sender_id = u.id
                WHERE m.exchange_id = ? ORDER BY m.id ASC";
        $r = $this->conn->prepare($sql);
        $r->execute([$exchangeId]);
        return $this->formater($r->fetchAll(PDO::FETCH_ASSOC), $currentUserId);
    }

        public function messagesApres($exchangeId, $afterDate, $userId, $afterId = 0) {
        if ($afterId > 0) {
            $sql = "SELECT m.*, u.first_name AS sender_first FROM messages m JOIN users u ON m.sender_id = u.id
                    WHERE m.exchange_id = ? AND m.id > ? ORDER BY m.id ASC";
            $params = [$exchangeId, $afterId];
        } else {
            $sql = "SELECT m.*, u.first_name AS sender_first FROM messages m JOIN users u ON m.sender_id = u.id
                    WHERE m.exchange_id = ? AND m.created_at > ? ORDER BY m.id ASC";
            $params = [$exchangeId, $afterDate];
        }
        $r = $this->conn->prepare($sql);
        $r->execute($params);
        return $this->formater($r->fetchAll(PDO::FETCH_ASSOC), $userId);
    }

        public function marquerLus($exchangeId, $userId) {
        $r = $this->conn->prepare("UPDATE messages SET is_read = 1, read_at = NOW()
                                   WHERE exchange_id = ? AND sender_id <> ? AND is_read = 0");
        return $r->execute([$exchangeId, $userId]);
    }

        public function compterNonLus($userId) {
        $sql = "SELECT COUNT(*) FROM messages m JOIN exchanges e ON m.exchange_id = e.id
                WHERE (e.sender_id = ? OR e.receiver_id = ?) AND m.sender_id <> ? AND m.is_read = 0";
        $r = $this->conn->prepare($sql);
        $r->execute([$userId, $userId, $userId]);
        return (int)$r->fetchColumn();
    }

        public function compterDemandesRecues($userId) {
        $r = $this->conn->prepare("SELECT COUNT(*) FROM exchanges WHERE receiver_id = ? AND status = 'Pending'");
        $r->execute([$userId]);
        return (int)$r->fetchColumn();
    }

        private function formater($rows, $userId) {
        foreach ($rows as &$row) {
            $row["mine"] = ($row["sender_id"] == $userId);
            $row["time"] = date("H:i", strtotime($row["created_at"]));
            $row["day"]  = date("Y-m-d", strtotime($row["created_at"]));
        }
        return $rows;
    }
}
