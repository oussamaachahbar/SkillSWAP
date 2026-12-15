<?php
/**
 * Read-only queries used by the administration dashboard.
 */
class AdminDashboard
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function statistics()
    {
        $sql = "SELECT
                    (SELECT COUNT(*) FROM users WHERE role = 'User') AS users,
                    (SELECT COUNT(*) FROM users WHERE role = 'User' AND is_blocked = 1) AS blocked,
                    (SELECT COUNT(*) FROM exchanges) AS exchanges,
                    (SELECT COUNT(*) FROM exchanges WHERE status = 'Pending') AS pending,
                    (SELECT COUNT(*) FROM ratings) AS ratings,
                    (SELECT COUNT(*) FROM ratings WHERE comment IS NOT NULL AND comment <> '') AS comments,
                    (SELECT COALESCE(ROUND(AVG(rating), 1), 0) FROM ratings) AS avg_rating,
                    (SELECT COUNT(*) FROM skills) AS skills";
        $row = $this->conn->query($sql)->fetch(PDO::FETCH_ASSOC);

        return [
            "users" => (int)$row["users"],
            "blocked" => (int)$row["blocked"],
            "exchanges" => (int)$row["exchanges"],
            "pending" => (int)$row["pending"],
            "ratings" => (int)$row["ratings"],
            "comments" => (int)$row["comments"],
            "avg_rating" => (float)$row["avg_rating"],
            "skills" => (int)$row["skills"],
        ];
    }

    public function exchangeActivityBetween($startDate, $endDate)
    {
        $start = DateTime::createFromFormat('!Y-m-d', $startDate);
        $end = DateTime::createFromFormat('!Y-m-d', $endDate);

        if (!$start || !$end || $start->format('Y-m-d') !== $startDate ||
            $end->format('Y-m-d') !== $endDate || $start > $end) {
            throw new InvalidArgumentException('Invalid date range.');
        }

        $stmt = $this->conn->prepare(
            "SELECT DATE(created_at) AS activity_date, COUNT(*) AS total
             FROM exchanges
             WHERE created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 DAY)
             GROUP BY DATE(created_at)
             ORDER BY DATE(created_at)"
        );
        $stmt->execute([$startDate, $endDate]);

        $countsByDate = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $countsByDate[$row["activity_date"]] = (int)$row["total"];
        }

        $result = [];
        $period = new DatePeriod($start, new DateInterval('P1D'), (clone $end)->modify('+1 day'));
        foreach ($period as $date) {
            $key = $date->format('Y-m-d');
            $result[] = ["jour" => $key, "total" => $countsByDate[$key] ?? 0];
        }
        return $result;
    }

    public function recentExchangeActivity($days = 7)
    {
        $days = max(1, min(366, (int)$days));
        $endDate = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
        return $this->exchangeActivityBetween($startDate, $endDate);
    }
}
