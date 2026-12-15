
<?php

require_once "lib/PdfWriter.php";
require_once "model/user/profile/User.php";
require_once "model/user/skills/Skill.php";
require_once "model/user/exchange/Exchange.php";
require_once "model/user/rating/Rating.php";

class ExportController
{
    private $conn;
    private $userModel;
    private $skillModel;
    private $exchangeModel;
    private $ratingModel;

    public function __construct($conn)
    {
        $this->conn          = $conn;
        $this->userModel     = new User($conn);
        $this->skillModel    = new Skill($conn);
        $this->exchangeModel = new Exchange($conn);
        $this->ratingModel   = new Rating($conn);
    }

    /**
     * Check admin access.
     */
    private function guard()
    {
        if (
            empty($_SESSION["user_id"]) ||
            ($_SESSION["role"] ?? "") !== "Admin"
        ) {
            header("Location: index.php?page=login");
            exit;
        }
    }

    /**
     * Download CSV file.
     */
    private function downloadCsv($filename, $headers, $rows)
    {
        header("Content-Type: text/csv; charset=utf-8");

        header(
            'Content-Disposition: attachment; filename="' .
                $filename . '"'
        );

        $out = fopen("php://output", "w");

        // UTF-8 BOM for Excel
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($out, $headers);

        foreach ($rows as $row) {
            fputcsv($out, $row);
        }

        fclose($out);
        exit;
    }

    /**
     * Download PDF containing only the table.
     * No title and no date.
     */
    private function downloadPdf($filename, $headers, $rows, $widths)
    {
        $pdf = new PdfWriter();

        $pdf->table($headers, $rows, $widths);

        $data = $pdf->output();

        header("Content-Type: application/pdf");

        header(
            'Content-Disposition: attachment; filename="' .
                $filename . '"'
        );

        header("Content-Length: " . strlen($data));

        echo $data;
        exit;
    }

    /**
     * Export users.
     */
    public function users()
    {
        $this->guard();

        $format = $_GET["format"] ?? "csv";

        $users = $this->userModel->tousLesUtilisateurs(
            "",
            "all",
            10000,
            0
        );

        $headers = [
            "ID",
            "First name",
            "Last name",
            "Email",
            "Status",
            "Registered"
        ];

        $rows = [];

        foreach ($users as $u) {
            $rows[] = [
                $u["id"],
                $u["first_name"],
                $u["last_name"],
                $u["email"],
                ((int)$u["is_blocked"] === 1 ? "Blocked" : "Active"),
                $u["created_at"]
            ];
        }

        if ($format === "pdf") {
            $this->downloadPdf(
                "users.pdf",
                $headers,
                $rows,
                [30, 90, 90, 170, 55, 80]
            );
        }

        $this->downloadCsv(
            "users.csv",
            $headers,
            $rows
        );
    }

    /**
     * Export skills.
     */
    public function skills()
    {
        $this->guard();

        $format = $_GET["format"] ?? "csv";

        $skills = $this->skillModel->tousLesSkills(
            "",
            0,
            "",
            "all",
            10000,
            0
        );

        $headers = [
            "ID",
            "Name",
            "Owner",
            "Category",
            "Level",
            "Status",
            "Created"
        ];

        $rows = [];

        foreach ($skills as $s) {
            $rows[] = [
                $s["id"],
                $s["name"],
                $s["owner_first"] . " " . $s["owner_last"],
                $s["category_name"] ?? "-",
                $s["level"],
                ((int)$s["is_active"] === 1 ? "Active" : "Inactive"),
                $s["created_at"]
            ];
        }

        if ($format === "pdf") {
            $this->downloadPdf(
                "skills.pdf",
                $headers,
                $rows,
                [25, 120, 100, 80, 60, 55, 75]
            );
        }

        $this->downloadCsv(
            "skills.csv",
            $headers,
            $rows
        );
    }

    /**
     * Export exchanges.
     */
    public function exchanges()
    {
        $this->guard();

        $format = $_GET["format"] ?? "csv";

        $exchanges = $this->exchangeModel->toutesLesDemandes(
            "all",
            10000,
            0
        );

        $headers = [
            "ID",
            "Sender",
            "Receiver",
            "Requested",
            "Offered",
            "Status",
            "Date"
        ];

        $rows = [];

        foreach ($exchanges as $x) {
            $rows[] = [
                $x["id"],
                $x["sender"],
                $x["receiver"],
                $x["skill"],
                $x["offered_skill"] ?? "-",
                $x["status"],
                $x["created_at"]
            ];
        }

        if ($format === "pdf") {
            $this->downloadPdf(
                "exchanges.pdf",
                $headers,
                $rows,
                [25, 80, 80, 100, 100, 55, 75]
            );
        }

        $this->downloadCsv(
            "exchanges.csv",
            $headers,
            $rows
        );
    }

    /**
     * Export comments.
     */
    public function comments()
    {
        $this->guard();

        $format = $_GET["format"] ?? "csv";

        $comments = $this->ratingModel->tousLesCommentaires(
            "all",
            "",
            10000,
            0
        );

        $headers = [
            "Author",
            "Target",
            "Rating",
            "Comment",
            "Date",
            "Hidden"
        ];

        $rows = [];

        foreach ($comments as $c) {
            $rows[] = [
                $c["auteur"] . " " . $c["auteur_nom"],
                $c["cible"],
                $c["rating"] . "/5",
                $c["comment"] ?? "",
                $c["created_at"],
                ((int)$c["is_hidden"] === 1 ? "Yes" : "No")
            ];
        }

        if ($format === "pdf") {
            $this->downloadPdf(
                "comments.pdf",
                $headers,
                $rows,
                [80, 80, 40, 200, 75, 40]
            );
        }

        $this->downloadCsv(
            "comments.csv",
            $headers,
            $rows
        );
    }
}
