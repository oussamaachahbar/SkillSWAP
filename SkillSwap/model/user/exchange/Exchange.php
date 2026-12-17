<?php
class Exchange
{
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

    public function compter() {
        return $this->conn->query("SELECT COUNT(*) FROM exchanges")->fetchColumn();
    }
    public function compterDemandes($status) {
        if ($status == "all") return $this->conn->query("SELECT COUNT(*) FROM exchanges")->fetchColumn();
        $r = $this->conn->prepare("SELECT COUNT(*) FROM exchanges WHERE status=?");
        $r->execute([$status]); return $r->fetchColumn();
    }
    public function demandesRecentes($days) {
        $r = $this->conn->prepare("SELECT DATE(created_at) AS jour, COUNT(*) AS total
                                   FROM exchanges WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
                                   GROUP BY DATE(created_at)");
        $r->execute([$days - 1]);
        $byDate = [];
        foreach ($r->fetchAll(PDO::FETCH_ASSOC) as $row) $byDate[$row["jour"]] = $row["total"];
        $result = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = date("Y-m-d", strtotime("-$i day"));
            $result[] = ["jour" => $d, "total" => $byDate[$d] ?? 0];
        }
        return $result;
    }
    public function toutesLesDemandes($status, $limit, $offset) {
        $sql = "SELECT e.*, s.first_name AS sender, r.first_name AS receiver, sk.name AS skill,
                       so.name AS offered_skill
                FROM exchanges e
                JOIN users s ON e.sender_id=s.id
                JOIN users r ON e.receiver_id=r.id
                JOIN skills sk ON e.requested_skill_id=sk.id
                LEFT JOIN skills so ON e.offered_skill_id=so.id";
        $p = [];
        if ($status != "all") { $sql .= " WHERE e.status=?"; $p[] = $status; }
        $sql .= " ORDER BY e.created_at DESC LIMIT $limit OFFSET $offset";
        $r = $this->conn->prepare($sql); $r->execute($p);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function detail($id) {
        $sql = "SELECT e.*,
                s.first_name AS sender, s.last_name AS sender_nom, s.id AS sender_user_id, s.email AS sender_email,
                r.first_name AS receiver, r.last_name AS receiver_nom, r.id AS receiver_user_id, r.email AS receiver_email,
                sk.name AS skill, sk.description AS skill_desc,
                so.name AS offered_skill, so.description AS offered_desc
                FROM exchanges e
                JOIN users s ON e.sender_id=s.id
                JOIN users r ON e.receiver_id=r.id
                JOIN skills sk ON e.requested_skill_id=sk.id
                LEFT JOIN skills so ON e.offered_skill_id=so.id
                WHERE e.id=?";
        $r = $this->conn->prepare($sql); $r->execute([$id]);
        return $r->fetch(PDO::FETCH_ASSOC);
    }
    public function parUtilisateur($id) {
        $sql = "SELECT e.*, s.first_name AS sender_first, s.last_name AS sender_last,
                       r.first_name AS receiver_first, r.last_name AS receiver_last,
                       sk.name AS requested_skill_name, so.name AS offered_skill_name
                FROM exchanges e
                JOIN users s ON e.sender_id=s.id
                JOIN users r ON e.receiver_id=r.id
                JOIN skills sk ON e.requested_skill_id=sk.id
                LEFT JOIN skills so ON e.offered_skill_id=so.id
                WHERE e.sender_id=? OR e.receiver_id=? ORDER BY e.created_at DESC";
        $r = $this->conn->prepare($sql); $r->execute([$id, $id]);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function creer($sender, $receiver, $skill, $message) {
        $r = $this->conn->prepare("INSERT INTO exchanges (sender_id,receiver_id,requested_skill_id,message,status)
                                   VALUES (?,?,?,?, 'Pending')");
        return $r->execute([$sender, $receiver, $skill, $message]);
    }
    public function demandesRecues($userId) {
        $sql = "SELECT e.*, u.first_name AS sender_first, u.last_name AS sender_last, sk.name AS skill_name
                FROM exchanges e JOIN users u ON e.sender_id=u.id JOIN skills sk ON e.requested_skill_id=sk.id
                WHERE e.receiver_id=? ORDER BY e.created_at DESC";
        $r = $this->conn->prepare($sql); $r->execute([$userId]);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function demandesEnvoyees($userId) {
        $sql = "SELECT e.*, u.first_name AS receiver_first, u.last_name AS receiver_last, sk.name AS skill_name
                FROM exchanges e JOIN users u ON e.receiver_id=u.id JOIN skills sk ON e.requested_skill_id=sk.id
                WHERE e.sender_id=? ORDER BY e.created_at DESC";
        $r = $this->conn->prepare($sql); $r->execute([$userId]);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function compterEnAttenteRecues($userId) {
        $r = $this->conn->prepare("SELECT COUNT(*) FROM exchanges WHERE receiver_id=? AND status='Pending'");
        $r->execute([$userId]); return $r->fetchColumn();
    }
    public function accepter($id, $offeredSkillId) {
        $r = $this->conn->prepare("UPDATE exchanges SET status='Accepted', offered_skill_id=?, accepted_at=NOW() WHERE id=?");
        return $r->execute([$offeredSkillId, $id]);
    }
    public function refuser($id)  { $r = $this->conn->prepare("UPDATE exchanges SET status='Rejected' WHERE id=?"); return $r->execute([$id]); }
    public function terminer($id) { $r = $this->conn->prepare("UPDATE exchanges SET status='Completed', completed_at=NOW() WHERE id=?"); return $r->execute([$id]); }

    /* === WhatsApp: conversation list for user === */
    public function conversations($userId) {
        $sql = "SELECT e.id AS exchange_id,
                    IF(e.sender_id=?, e.receiver_id, e.sender_id) AS other_id,
                    IF(e.sender_id=?, ru.first_name, su.first_name) AS other_first,
                    IF(e.sender_id=?, ru.last_name,  su.last_name)  AS other_last,
                    (SELECT body      FROM messages WHERE exchange_id=e.id ORDER BY created_at DESC LIMIT 1) AS last_message,
                    (SELECT created_at FROM messages WHERE exchange_id=e.id ORDER BY created_at DESC LIMIT 1) AS last_message_at,
                    (SELECT COUNT(*)  FROM messages WHERE exchange_id=e.id AND is_read=0 AND sender_id<>?) AS unread
                FROM exchanges e
                JOIN users su ON e.sender_id=su.id
                JOIN users ru ON e.receiver_id=ru.id
                WHERE (e.sender_id=? OR e.receiver_id=?)
                  AND e.status IN ('Accepted','Completed')
                ORDER BY last_message_at DESC, e.created_at DESC";
        $r = $this->conn->prepare($sql);
        $r->execute([$userId, $userId, $userId, $userId, $userId, $userId]);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
}