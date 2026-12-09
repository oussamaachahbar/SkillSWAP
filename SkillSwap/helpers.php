<?php
function e($value) { return htmlspecialchars($value); }
function csrf_token() {
    if (empty($_SESSION["csrf"])) { $_SESSION["csrf"] = bin2hex(random_bytes(32)); }
    return $_SESSION["csrf"];
}
function csrf_field() {
    $token = csrf_token();
    return "<input type=\"hidden\" name=\"csrf\" value=\"" . $token . "\">";
}
function csrf_check() {
    $sent = $_POST["csrf"] ?? "";
    $saved = $_SESSION["csrf"] ?? "";
    if ($sent !== $saved) { http_response_code(403); die("Invalid CSRF"); }
}
function flash($key, $message = null) {
    if ($message !== null) { $_SESSION["flash"][$key] = $message; return null; }
    $value = $_SESSION["flash"][$key] ?? null;
    unset($_SESSION["flash"][$key]);
    return $value;
}
function paginate($total, $current, $perPage) {
    $pages = ceil($total / $perPage);
    if ($pages < 1) { $pages = 1; }
    $current = (int)$current;
    if ($current < 1) { $current = 1; }
    if ($current > $pages) { $current = $pages; }
    $offset = ($current - 1) * $perPage;
    return [$current, $pages, $offset];
}
function status_label($status) {
    if ($status == "Pending") { return ["Pending", "active"]; }
    if ($status == "Accepted") { return ["Accepted", "active"]; }
    if ($status == "Rejected") { return ["Rejected", "blocked"]; }
    if ($status == "Completed") { return ["Completed", "active"]; }
    if ($status == "Cancelled") { return ["Cancelled", "blocked"]; }
    return [$status, ""];
}
function level_badge($level) {
    if ($level == "Beginner") { return "lv-beginner"; }
    if ($level == "Intermediate") { return "lv-intermediate"; }
    if ($level == "Advanced") { return "lv-advanced"; }
    if ($level == "Expert") { return "lv-expert"; }
    return "";
}