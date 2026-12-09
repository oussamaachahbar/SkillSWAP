<?php
class Exchange
{
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }
    public function compter() {
        $sql = "SELECT COUNT(*) FROM exchanges";
        $result = $this->conn->query($sql);
        return $result->fetchColumn();
    }
    public function compterDemandes($status) {
        if ($status == "all") {
            $sql = "SELECT COUNT(*) FROM exchanges";
            $result = $this->conn->query($sql);
            return $result->fetchColumn();
        }
        $sql = "SELECT COUNT(*) FROM exchanges WHERE status = ?";
        $request = $this->conn->prepare($sql);
        $request->execute([$status]);
        return $request->fetchColumn();
    }
    public function demandesRecentes($days) {
        $sql = "SELECT DATE(created_at) AS jour, COUNT(*) AS total FROM exchanges WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY) GROUP BY DATE(created_at)";
        $request = $this->conn->prepare($sql);
        $request->execute([$days - 1]);
        $rows = $request->fetchAll(PDO::FETCH_ASSOC);
        $byDate = [];
        foreach ($rows as $row) { $byDate[$row["jour"]] = $row["total"]; }
        $result = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date("Y-m-d", strtotime("-" . $i . " day"));
            if (isset($byDate[$date])) { $total = $byDate[$date]; } else { $total = 0; }
            $result[] = ["jour" => $date, "total" => $total];
        }
        return $result;
    }
    public function parUtilisateur($id) {
        $sql = "SELECT e.*, s.first_name AS sender, r.first_name AS receiver, sk.name AS skill FROM exchanges e JOIN users s ON e.sender_id = s.id JOIN users r ON e.receiver_id = r.id JOIN skills sk ON e.requested_skill_id = sk.id WHERE e.sender_id = ? OR e.receiver_id = ? ORDER BY e.created_at DESC";
        $request = $this->conn->prepare($sql);
        $request->execute([$id, $id]);
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }
}