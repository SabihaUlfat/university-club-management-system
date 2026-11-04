<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_start();
}
require_once __DIR__.'/db.php';
function e($v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $to): never { header('Location: '.$to); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type,'message'=>$message]; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = (string)($_POST['csrf_token'] ?? '');
        if (!$sent || !hash_equals(csrf_token(), $sent)) { http_response_code(419); exit('Session expired or invalid request. Refresh the page and try again.'); }
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) { flash('warning','Please log in to continue.'); redirect('login.php'); } }
function has_role(array|string $roles): bool { $u=current_user(); if (!$u) return false; return in_array($u['role'], (array)$roles, true); }
function require_role(array|string $roles): void { require_login(); if (!has_role($roles)) { http_response_code(403); exit('Access denied: your account does not have permission to do this.'); } }
function is_admin(): bool { return has_role('ADMIN'); }
function can_manage_club(int $clubId): bool {
    if (is_admin()) return true;
    $u=current_user(); if (!$u) return false;
    $q=db()->prepare("SELECT 1 FROM club_staff WHERE club_id=? AND user_id=? AND status='ACTIVE' AND role IN ('EXECUTIVE','ADVISOR')"); $q->execute([$clubId,$u['id']]); return (bool)$q->fetchColumn();
}
function notify_user(int $userId, string $title, string $message, ?string $link=null): void {
    $q=db()->prepare('INSERT INTO notifications(user_id,title,message,link) VALUES(?,?,?,?)'); $q->execute([$userId,$title,$message,$link]);
}
function audit(?int $userId, string $action, string $entity, ?int $entityId=null): void {
    try { $q=db()->prepare('INSERT INTO audit_logs(user_id,action,entity,entity_id,ip_address) VALUES(?,?,?,?,?)'); $q->execute([$userId,$action,$entity,$entityId,$_SERVER['REMOTE_ADDR']??null]); } catch(Throwable $e) {}
}
function app_url(string $path=''): string { return rtrim(BASE_URL,'/').'/'.ltrim($path,'/'); }
function safe_return(string $fallback='index.php'): string {
    $to=(string)($_POST['return_to']??$fallback);
    if (str_contains($to, '://') || str_starts_with($to, '//')) return $fallback;
    return $to ?: $fallback;
}
