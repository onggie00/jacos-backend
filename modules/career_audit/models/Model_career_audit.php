<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model_career_audit — BACA SAJA career_audit_logs (Fase 6A).
 * Keputusan Lead: histori hanya di career_audit_logs (tanpa tabel stage history).
 */
class Model_career_audit extends MY_Model {

    public function __construct()
    {
        parent::__construct(array(
            'primary_key' => 'id_audit_log',
            'table_name'  => 'career_audit_logs',
        ));
    }

    /** Daftar audit dengan filter + paging server-side.
     * 6C: detail_json aksi 'simpan_nilai_tahap' berisi nilai/rubrik internal
     * (D13) — disamarkan server-side bila pemanggil TIDAK punya izin
     * career_pelamar_score_view. Metadata non-sensitif (aksi/objek/aktor/ip/
     * waktu) tetap tampil. Tidak mengandalkan CSS.
     */
    /** Peta kolom sort (whitelist) → ekspresi SQL. */
    private $_order_map = array(
        'waktu'  => 'created_at',
        'aktor'  => 'actor_type',
        'aksi'   => 'action',
        'objek'  => 'object_type',
        'ip'     => 'ip_address',
    );

    public function daftar($filter = array(), $limit = 20, $offset = 0, $lihat_skor = FALSE, $sort_col = NULL, $sort_dir = 'desc')
    {
        $this->_where_filter($filter);
        $this->db->from('career_audit_logs');
        // Sort whitelist; fallback: terbaru dulu (created_at + id DESC).
        if ($sort_col !== NULL && isset($this->_order_map[$sort_col])) {
            $this->db->order_by($this->_order_map[$sort_col], $sort_dir === 'asc' ? 'ASC' : 'DESC');
            $this->db->order_by('id_audit_log', 'DESC');
        } else {
            $this->db->order_by('created_at', 'DESC')
                ->order_by('id_audit_log', 'DESC');
        }
        $this->db->limit((int) $limit, (int) $offset);
        $baris = $this->db->get()->result();
        return $lihat_skor ? $baris : $this->_mask_skor($baris);
    }

    /** Samarkan detail_json baris nilai internal (D13) di sisi server. */
    private function _mask_skor(array $baris)
    {
        foreach ($baris as $r) {
            if (isset($r->action) AND $r->action === 'simpan_nilai_tahap') {
                $r->detail_json = NULL;
            }
        }
        return $baris;
    }

    public function daftar_count($filter = array())
    {
        $this->_where_filter($filter);
        $this->db->from('career_audit_logs');
        return (int) $this->db->count_all_results();
    }

    private function _where_filter($filter)
    {
        if (isset($filter['action']) && $filter['action'] !== '') {
            $this->db->where('action', $filter['action']);
        }
        if (isset($filter['object_type']) && $filter['object_type'] !== '') {
            $this->db->where('object_type', $filter['object_type']);
        }
        if (isset($filter['object_id']) && (int) $filter['object_id'] > 0) {
            $this->db->where('object_id', (int) $filter['object_id']);
        }
        if (isset($filter['actor_type']) && in_array($filter['actor_type'], array('candidate','admin','system'), TRUE)) {
            $this->db->where('actor_type', $filter['actor_type']);
        }
        if (isset($filter['object_type']) && $filter['object_type'] === 'admin' && isset($filter['actor_id']) && (int) $filter['actor_id'] > 0) {
            $this->db->where('actor_id', (int) $filter['actor_id']);
        }
        if (isset($filter['tgl_dari']) && $filter['tgl_dari']) {
            $this->db->where('created_at >=', $filter['tgl_dari'] . ' 00:00:00');
        }
        if (isset($filter['tgl_sampai']) && $filter['tgl_sampai']) {
            $this->db->where('created_at <=', $filter['tgl_sampai'] . ' 23:59:59');
        }
    }

    /** Distinct action utk dropdown filter. */
    public function aksi_unik()
    {
        return $this->db->select('DISTINCT action', FALSE)
            ->order_by('action', 'ASC')
            ->get('career_audit_logs')->result_array();
    }

    /** Distinct object_type utk dropdown. */
    public function tipe_objek_unik()
    {
        return $this->db->select('DISTINCT object_type', FALSE)
            ->order_by('object_type', 'ASC')
            ->get('career_audit_logs')->result_array();
    }
}
