<?php

namespace models;

use core\Model;

class ClaimModel extends Model
{
    protected $table            = 'claims';
    protected string $prefix    = 'CLMID';
    protected int $randomLength = 11;
    
    /**
     * Ambil semua klaim untuk satu item
     */
    public function findByItemId(string $itemId): array
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "SELECT c.*,
                    u.username AS claimer_username
             FROM claims c
             LEFT JOIN users u ON u.id = c.claimer_id
             WHERE c.item_id = :item_id
               AND c.deleted_at IS NULL
             ORDER BY c.created_at DESC"
        );
        $stmt->execute([':item_id' => $itemId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Ambil satu klaim by ID
     */
    public function findByIdWithItem(string $claimId): array|false
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "SELECT c.*,
                    i.title        AS item_title,
                    i.report_number,
                    i.user_id      AS item_owner_id,
                    u.username     AS claimer_username
             FROM claims c
             JOIN items i ON i.id = c.item_id
             LEFT JOIN users u ON u.id = c.claimer_id
             WHERE c.id = :id
               AND c.deleted_at IS NULL"
        );
        $stmt->execute([':id' => $claimId]);
        return $stmt->fetch();
    }
    
    /**
     * Update status klaim
     */
    public function updateStatus(string $claimId, string $status, string $adminNote = ''): bool
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "UPDATE claims
             SET status = :status, admin_note = :note
             WHERE id = :id"
        );
        $stmt->execute([
            ':status' => $status,
            ':note'   => $adminNote,
            ':id'     => $claimId,
        ]);
        return $stmt->rowCount() > 0;
    }
}