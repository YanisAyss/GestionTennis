<?php
// Centralise les helpers d'authentification et de rôles
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login(): void {
    if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
        header('Location: login.php');
        exit();
    }
}

function current_roles(): array {
    return $_SESSION['roles'] ?? [];
}

function has_role(string $role): bool {
    return in_array($role, current_roles(), true);
}

function has_any_role(array $roles): bool {
    foreach ($roles as $role) {
        if (has_role($role)) {
            return true;
        }
    }
    return false;
}

function require_role(array $roles): void {
    require_login();
    if (!has_any_role($roles)) {
        http_response_code(403);
        echo 'Accès refusé.';
        exit();
    }
}

function is_admin(): bool {
    return has_role('Administrateur');
}

function is_dpo(): bool {
    return has_role('DPO');
}

function is_lecteur(): bool {
    return has_role('Lecteur');
}

function is_lecteur_only(): bool {
    return is_lecteur() && !is_admin();
}
?>
