<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table            = 'audit_log';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_aktor',
        'aksi',
        'entitas',
        'id_entitas',
        'ringkasan',
        'ip_address',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Mencatat aktivitas penting sistem secara aman (tidak mematahkan transaksi bila tabel belum tersedia).
     */
    public function catat(
        ?int $idAktor,
        string $aksi,
        string $entitas,
        ?int $idEntitas,
        string $ringkasan,
        ?string $ipAddress = null
    ): void {
        try {
            if (!$this->db->tableExists($this->table)) {
                return;
            }
            $this->insert([
                'id_aktor'   => $idAktor,
                'aksi'       => substr($aksi, 0, 60),
                'entitas'    => substr($entitas, 0, 60),
                'id_entitas' => $idEntitas,
                'ringkasan'  => mb_substr($ringkasan, 0, 255),
                'ip_address' => $ipAddress ? substr($ipAddress, 0, 45) : null,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal menulis audit_log: {message}', ['message' => $e->getMessage()]);
        }
    }

    /**
     * Mengambil log aktivitas terbaru beserta identitas aktor.
     */
    public function getRecentLogs(int $limit = 100): array
    {
        if (!$this->db->tableExists($this->table)) {
            return [];
        }

        return $this->select('audit_log.*, p.nama AS nama_aktor, p.nip AS nip_aktor, p.role AS role_aktor')
            ->join('pegawai AS p', 'p.id = audit_log.id_aktor', 'left')
            ->orderBy('audit_log.id', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
