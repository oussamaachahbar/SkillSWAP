<?php
require_once __DIR__ . "/../../model/user/profile/User.php";
require_once __DIR__ . "/../../model/user/rating/Rating.php";
require_once __DIR__ . "/../../model/user/exchange/Exchange.php";
require_once __DIR__ . "/../../model/user/skills/Skill.php";
require_once __DIR__ . "/../../model/user/message/Message.php";

abstract class UserControllerBase
{
    protected $conn;
    protected $userModel;
    protected $ratingModel;
    protected $exchangeModel;
    protected $skillModel;
    protected $messageModel;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->userModel = new User($conn);
        $this->ratingModel = new Rating($conn);
        $this->exchangeModel = new Exchange($conn);
        $this->skillModel = new Skill($conn);
        $this->messageModel = new Message($conn);
    }

    protected function guard()
    {
        if (empty($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "User") {
            header("Location: index.php?page=login");
            exit;
        }
    }

    protected function userCounters()
    {
        return [
            "inbox" => $this->exchangeModel->compterEnAttenteRecues($_SESSION["user_id"]),
            "unread" => $this->messageModel->compterNonLus($_SESSION["user_id"]),
        ];
    }
}
