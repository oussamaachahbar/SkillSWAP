<?php
require_once __DIR__ . "/UserControllerBase.php";

class RatingController extends UserControllerBase
{
    public function rateExchange($id)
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
        if ($exchange["status"] !== "Completed") {
            flash("error", "You can only rate completed exchanges.");
            header("Location: index.php?page=user_request_detail&id=$id");
            exit;
        }
        $reviewedUserId = $isSender ? $exchange["receiver_user_id"] : $exchange["sender_user_id"];
        $alreadyRated   = $this->ratingModel->dejaNote($id, $userId);
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST" && !$alreadyRated) {
            csrf_check();
            $rating  = (int)($_POST["rating"] ?? 0);
            $comment = trim($_POST["comment"] ?? "");
            if ($rating < 1 || $rating > 5) $error = "Rating must be between 1 and 5.";
            else {
                $this->ratingModel->ajouter($id, $userId, $reviewedUserId, $rating, $comment);
                flash("success", "Thank you for your rating!");
                header("Location: index.php?page=user_request_detail&id=$id");
                exit;
            }
        }
        $counters = $this->userCounters();
        require "views/user/rating/create.php";
    }
}
