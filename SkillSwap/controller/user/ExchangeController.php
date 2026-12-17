<?php
require_once __DIR__ . "/UserControllerBase.php";

class ExchangeController extends UserControllerBase
{
    public function sendRequest($skillId)
    {
        $this->guard();
        $userId = $_SESSION["user_id"];
        $skill  = $this->skillModel->detail($skillId);
        if (!$skill) {
            http_response_code(404);
            require "views/404.php";
            return;
        }
        if ($skill["user_id"] == $userId) {
            flash("error", "You cannot request your own skill.");
            header("Location: index.php?page=user_browse");
            exit;
        }
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $message = trim($_POST["message"] ?? "");
            $this->exchangeModel->creer($userId, $skill["user_id"], $skillId, $message);
            flash("success", "Request sent! The receiver will be notified.");
            header("Location: index.php?page=user_outbox");
            exit;
        }
        $counters = $this->userCounters();
        require "views/user/exchange/create.php";
    }

    public function allExchanges()
    {
        $this->guard();
        $requests = $this->exchangeModel->parUtilisateur($_SESSION["user_id"]);
        $counters = $this->userCounters();
        require "views/user/exchange/all.php";
    }

    public function inbox()
    {
        $this->guard();
        $requests = $this->exchangeModel->demandesRecues($_SESSION["user_id"]);
        $counters = $this->userCounters();
        require "views/user/exchange/inbox.php";
    }

    public function outbox()
    {
        $this->guard();
        $requests = $this->exchangeModel->demandesEnvoyees($_SESSION["user_id"]);
        $counters = $this->userCounters();
        require "views/user/exchange/outbox.php";
    }

    public function requestDetail($id)
    {
        $this->guard();
        $userId = $_SESSION["user_id"];
        $exchange = $this->exchangeModel->detail($id);
        if (!$exchange) {
            http_response_code(404);
            require "views/404.php";
            return;
        }
        $isSender   = $exchange["sender_user_id"]   == $userId;
        $isReceiver = $exchange["receiver_user_id"] == $userId;
        if (!$isSender && !$isReceiver) {
            flash("error", "Access denied.");
            header("Location: index.php?page=user_browse");
            exit;
        }
        $counters = $this->userCounters();
        require "views/user/exchange/show.php";
    }

    public function acceptRequest($id)
    {
        $this->guard();
        $userId = $_SESSION["user_id"];
        $exchange = $this->exchangeModel->detail($id);
        if (!$exchange) {
            http_response_code(404);
            require "views/404.php";
            return;
        }
        if ($exchange["receiver_user_id"] != $userId) {
            flash("error", "Access denied.");
            header("Location: index.php?page=user_inbox");
            exit;
        }
        if ($exchange["status"] != "Pending") {
            flash("error", "This request is no longer pending.");
            header("Location: index.php?page=user_request_detail&id=$id");
            exit;
        }
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $offered = (int)($_POST["offered_skill_id"] ?? 0);
            if ($offered === 0) $error = "Please select one of your skills to offer.";
            else {
                $s = $this->skillModel->detail($offered);
                if (!$s || $s["user_id"] != (int)$exchange["sender_user_id"] || (int)$s["is_active"] !== 1) $error = "Please choose an active skill belonging to the sender.";
                else {
                    $this->exchangeModel->accepter($id, $offered);
                    flash("success", "Request accepted! You can now message each other.");
                    header("Location: index.php?page=user_messages&id=$id");
                    exit;
                }
            }
        }
        $senderSkills = $this->skillModel->skillsActifsParUtilisateur((int)$exchange["sender_user_id"]);
        $counters = $this->userCounters();
        require "views/user/exchange/accept.php";
    }

    public function rejectRequest($id)
    {
        $this->guard();
        $exchange = $this->exchangeModel->detail($id);
        if (!$exchange) {
            http_response_code(404);
            require "views/404.php";
            return;
        }
        if ($exchange["receiver_user_id"] != $_SESSION["user_id"]) {
            flash("error", "Access denied.");
            header("Location: index.php?page=user_inbox");
            exit;
        }
        $this->exchangeModel->refuser($id);
        flash("success", "Request rejected.");
        header("Location: index.php?page=user_inbox");
        exit;
    }

    public function completeExchange($id)
    {
        $this->guard();
        $userId = $_SESSION["user_id"];
        $exchange = $this->exchangeModel->detail($id);
        if (!$exchange) {
            http_response_code(404);
            require "views/404.php";
            return;
        }
        if ($exchange["sender_user_id"] != $userId && $exchange["receiver_user_id"] != $userId) {
            flash("error", "Access denied.");
            header("Location: index.php?page=user_browse");
            exit;
        }
        if ($exchange["status"] != "Accepted") {
            flash("error", "Only accepted exchanges can be completed.");
            header("Location: index.php?page=user_request_detail&id=$id");
            exit;
        }
        $this->exchangeModel->terminer($id);
        flash("success", "Exchange completed! You can now leave a rating.");
        header("Location: index.php?page=user_rate&id=$id");
        exit;
    }
}
