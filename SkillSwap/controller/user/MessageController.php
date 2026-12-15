<?php
require_once "model/user/message/Message.php";

class MessageController
{
    private $conn;
    private $messageModel;
    const MAX_LENGTH = 1000;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->messageModel = new Message($conn);
    }

    private function guard() {
        if (empty($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "User") {
            header("Location: index.php?page=login"); exit;
        }
    }

    private function json($data) {
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($data);
        exit;
    }

    private function counters($userId) {
        return [
            "inbox"  => $this->messageModel->compterDemandesRecues($userId),
            "unread" => $this->messageModel->compterNonLus($userId),
        ];
    }

        public function conversations() {
        $this->guard();
        $userId = $_SESSION["user_id"];
        $conversations = $this->messageModel->conversations($userId);
        $counters = $this->counters($userId);
        require "view/user/message/conversations.php";
    }

        public function messages($id) {
        $this->guard();
        if ($id === 0) { $this->conversations(); return; }
        $userId = $_SESSION["user_id"];

        $exchange = $this->messageModel->exchangePourUtilisateur($id, $userId);
        if (!$exchange) {
            flash("error", "Access denied.");
            header("Location: index.php?page=user_conversations"); exit;
        }
        if (!in_array($exchange["status"], ["Accepted", "Completed"])) {
            flash("error", "Messaging is only available after acceptance.");
            header("Location: index.php?page=user_request_detail&id=$id"); exit;
        }

        $this->messageModel->marquerLus($id, $userId);
        $messages      = $this->messageModel->parExchange($id, $userId);
        $conversations = $this->messageModel->conversations($userId);
        $otherName     = $exchange["other_first"] . " " . $exchange["other_last"];
        $otherId       = $exchange["other_id"];
        $lastId        = count($messages) ? (int)end($messages)["id"] : 0;

        $byDay = [];
        foreach ($messages as $m) { $byDay[$m["day"]][] = $m; }

        $counters = $this->counters($userId);
        require "view/user/message/messages.php";
    }

        public function sendMessageAjax($exchangeId) {
        $this->guard();
        $userId = $_SESSION["user_id"];
        if ($_SERVER["REQUEST_METHOD"] !== "POST") { $this->json(["error" => "method"]); }
        if (!hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf"] ?? "")) { $this->json(["error" => "csrf"]); }

        $exchange = $this->messageModel->exchangePourUtilisateur($exchangeId, $userId);
        if (!$exchange) { $this->json(["error" => "forbidden"]); }
        if (!in_array($exchange["status"], ["Accepted", "Completed"])) { $this->json(["error" => "closed"]); }

        $body = trim($_POST["body"] ?? "");
        if ($body === "") { $this->json(["error" => "empty"]); }
        if (mb_strlen($body) > self::MAX_LENGTH) { $this->json(["error" => "too_long"]); }

        $newId = $this->messageModel->envoyer($exchangeId, $userId, $body);
        $this->json(["ok" => 1, "id" => $newId, "created_at" => date("Y-m-d H:i:s")]);
    }

        public function pollMessages($exchangeId) {
        $this->guard();
        $userId = $_SESSION["user_id"];
        if (!$this->messageModel->exchangePourUtilisateur($exchangeId, $userId)) { $this->json(["messages" => []]); }

        $afterId = (int)($_GET["after_id"] ?? 0);
        $last    = $_GET["last"] ?? date("Y-m-d H:i:s", 0);

        $this->messageModel->marquerLus($exchangeId, $userId);
        $rows = $this->messageModel->messagesApres($exchangeId, $last, $userId, $afterId);
        $this->json(["messages" => $rows]);
    }
}
