<?php

namespace models;

use core\Model;

class ItemModel extends Model
{
    protected $table            = 'items';
    protected string $prefix    = 'ITMID';
    protected int $randomLength = 11;
    
    public function generateReportNumber(): string
    {
        $date   = date('Ymd');
        $random = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        return "RPT-{$date}-{$random}";
    }
    
    public function findByReportNumber(string $reportNumber): array|false
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "SELECT i.*,
                    c.name       AS category_name,
                    l.name       AS location_name,
                    l.line       AS location_line,
                    u.username   AS reporter_name,
                    img.file_path AS photo
             FROM items i
             JOIN categories c   ON c.id  = i.category_id
             LEFT JOIN locations l   ON l.id  = i.location_id
             LEFT JOIN users u       ON u.id  = i.user_id
             LEFT JOIN item_images img ON img.item_id = i.id AND img.is_primary = 1
             WHERE i.report_number = :report_number
               AND i.deleted_at IS NULL"
        );
        $stmt->execute([':report_number' => $reportNumber]);
        return $stmt->fetch();
    }
    
    public function findByUserId(string $userId): array
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "SELECT i.*,
                    c.name AS category_name,
                    l.name AS location_name,
                    l.line AS location_line
             FROM items i
             JOIN categories c   ON c.id = i.category_id
             LEFT JOIN locations l ON l.id = i.location_id
             WHERE i.user_id = :user_id
               AND i.deleted_at IS NULL
             ORDER BY i.created_at DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    public function findByIdAndUser(string $itemId, string $userId): array|false
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "SELECT i.*,
                    c.name AS category_name,
                    l.name AS location_name,
                    l.line AS location_line
             FROM items i
             JOIN categories c   ON c.id = i.category_id
             LEFT JOIN locations l ON l.id = i.location_id
             WHERE i.id = :id AND i.user_id = :user_id
               AND i.deleted_at IS NULL"
        );
        $stmt->execute([':id' => $itemId, ':user_id' => $userId]);
        return $stmt->fetch();
    }
    
    public function getRecent(int $limit = 6): array
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "SELECT i.id, i.report_number, i.type, i.title, i.status, i.incident_date, i.user_id,
                    c.name AS category_name,
                    l.name AS location_name,
                    l.line AS location_line,
                    img.file_path AS photo
             FROM items i
             JOIN categories c   ON c.id = i.category_id
             LEFT JOIN locations l   ON l.id = i.location_id
             LEFT JOIN item_images img ON img.item_id = i.id AND img.is_primary = 1
             WHERE i.deleted_at IS NULL
             ORDER BY i.created_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}