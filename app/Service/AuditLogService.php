<?php

namespace App\Service;

use flight\database\SimplePdo;

class AuditLogService
{
    private SimplePdo $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * Enregistre une action dans le journal.
     */
    public function log(
        ?int $userId,
        string $action,
        ?string $entityType,
        ?int $entityId,
        string $description
    ): void {
        $sql = "
            INSERT INTO audit_logs (
                user_id,
                action,
                entity_type,
                entity_id,
                description,
                ip_address,
                user_agent
            ) VALUES (
                :user_id,
                :action,
                :entity_type,
                :entity_id,
                :description,
                :ip_address,
                :user_agent
            )
        ";

        $this->db->run($sql, [
            ':user_id' => $userId,
            ':action' => $action,
            ':entity_type' => $entityType,
            ':entity_id' => $entityId,
            ':description' => $description,
            ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);
    }

    /**
     * Retourne les journaux avec filtres et pagination.
     */
    public function getLogs(
        int $page = 1,
        int $perPage = 20,
        string $action = '',
        string $search = ''
    ): array {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $conditions = [];
        $params = [];

        if ($action !== '') {
            $conditions[] = 'audit_logs.action = :action';
            $params[':action'] = $action;
        }

        if ($search !== '') {
            $conditions[] = '(
                audit_logs.description LIKE :search
                OR users.name LIKE :search
                OR users.email LIKE :search
            )';
            $params[':search'] = '%' . $search . '%';
        }

        $where = $conditions
            ? 'WHERE ' . implode(' AND ', $conditions)
            : '';

        $countSql = "
            SELECT COUNT(*) AS total
            FROM audit_logs
            LEFT JOIN users ON users.id = audit_logs.user_id
            $where
        ";

        $countResult = $this->db->fetchRow($countSql, $params);
        $total = (int) ($countResult['total'] ?? 0);

        $sql = "
            SELECT
                audit_logs.*,
                users.name AS user_name,
                users.email AS user_email
            FROM audit_logs
            LEFT JOIN users ON users.id = audit_logs.user_id
            $where
            ORDER BY audit_logs.created_at DESC, audit_logs.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $params[':limit'] = $perPage;
        $params[':offset'] = $offset;

        $logs = $this->db->fetchAll($sql, $params);

        return [
            'logs' => $logs,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    /**
     * Retourne les actions disponibles pour le filtre.
     */
    public function getAvailableActions(): array
    {
        return $this->db->fetchAll("
            SELECT DISTINCT action
            FROM audit_logs
            ORDER BY action ASC
        ");
    }
}
