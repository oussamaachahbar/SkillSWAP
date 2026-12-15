<?php
require_once "model/user/skills/Skill.php";
class PublicController {
    private $skillModel;
    public function __construct($c){ $this->skillModel=new Skill($c); }

    public function home(){
        $featured=$this->skillModel->featured(6);
        $totalSkills=$this->skillModel->compterTotal();
        $categories=$this->skillModel->categories();
        require "views/public/home.php";
    }

    public function browseSkills(){
        $search=trim($_GET["search"]??"");
        $category=(int)($_GET["category"]??0);
        $level=$_GET["level"]??"";
        $total=$this->skillModel->compterBrowse($search,$category,$level,0);
        list($page,$pages,$offset)=paginate($total,$_GET["p"]??1,12);
        $skills=$this->skillModel->browse($search,$category,$level,0,12,$offset);
        $categories=$this->skillModel->categories();
        require "views/public/skills.php";
    }

    public function viewSkill($id){
        $skill=$this->skillModel->detail($id);
        if(!$skill||(int)$skill["is_active"]!==1){ http_response_code(404); require "views/404.php"; return; }
        $owner=$this->skillModel;
        require "views/public/skill_view.php";
    }
}