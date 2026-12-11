<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_biaya_cicilan_admission extends MY_Model {

    private $primary_key    = 'id_cicilan';
    private $table_name     = 'biaya_cicilan_admission';
    private $field_search   = ['jenjang', 'tipe'];

    public function __construct()
    {
        $config = array(
            'primary_key'   => $this->primary_key,
            'table_name'    => $this->table_name,
            'field_search'  => $this->field_search,
         );

        parent::__construct($config);
    }

    /** Label jenjang utk dropdown form — konsisten dgn kode cicilan dokumen */
    public function jenjang_labels()
    {
        return [
            'SD' => 'SD',
            'P1' => 'P1 (KB Kelompok 1)',
            'P2' => 'P2 (KB Kelompok 2)',
            'K1' => 'K1 (TK Kelompok 1)',
            'K2' => 'K2 (TK Kelompok 2)',
        ];
    }

    /**
     * Total admission utk pembanding validasi SUM(term).
     * basis_diskon 'sebelum_diskon'  → total = kolom daftar_ulang apa adanya
     * basis_diskon 'sesudah_diskon'  → total = raw x (1 - diskon_pelunasan_persen/100)
     * (SD ext 44jt x 0.9 = 39.6jt — konsisten dgn seed; diskon = diskon_pelunasan_persen,
     *  konfigurasi 10% yang sudah ada; diskon_pendaftaran_persen = diskon REG FEE, beda hal)
     * Kolom internal dipakai utk tipe internal (nominal_daftar_ulang_internal).
     * P/K internal belum dikonfigurasi (menunggu sekolah #12) → total_raw = 0,
     * validasi ditolak di controller dgn pesan khusus.
     */
    public function total_admission($jenjang, $tipe)
    {
        $row = $this->db->query("select * from biaya_pendaftaran where jenjang = '" . str_replace("'", '', $jenjang) . "'")->row();
        if (!$row) {
            return null;
        }

        $is_int = ($tipe === 'internal');
        $total  = $is_int ? (int) $row->nominal_daftar_ulang_internal : (int) $row->nominal_daftar_ulang;
        if ($is_int && $total === 0) {
            $total = (int) $row->nominal_daftar_ulang;
        }
        $diskon = $is_int && (float) $row->diskon_pelunasan_persen_internal > 0
            ? (float) $row->diskon_pelunasan_persen_internal
            : (float) $row->diskon_pelunasan_persen;

        return [
            'total_raw'            => $total,
            'diskon_pelunasan_persen' => $diskon,
            'total_sesudah_diskon' => (int) round($total * (1 - ($diskon / 100))),
        ];
    }

    /** Baris cicilan satu jenjang+tipe, urut term */
    public function terms($jenjang, $tipe)
    {
        $q = $this->db->query("select * from biaya_cicilan_admission where jenjang = '" . str_replace("'", '', $jenjang) . "' and tipe = '" . str_replace("'", '', $tipe) . "' order by term asc");

        return $q->result();
    }

    public function count_all($q = null, $field = null)
    {
        $iterasi = 1;
        $num = count($this->field_search);
        $where = NULL;
        $q = $this->scurity($q);
        $field = $this->scurity($field);

        if (empty($field)) {
            foreach ($this->field_search as $field) {
                if ($iterasi == 1) {
                    $where .= "biaya_cicilan_admission.".$field . " LIKE '%" . $q . "%' ";
                } else {
                    $where .= "OR " . "biaya_cicilan_admission.".$field . " LIKE '%" . $q . "%' ";
                }
                $iterasi++;
            }

            $where = '('.$where.')';
        } else {
            $where .= "(" . "biaya_cicilan_admission.".$field . " LIKE '%" . $q . "%' )";
        }

        $this->filter_avaiable();
        $this->db->where($where);
        $query = $this->db->get($this->table_name);

        return $query->num_rows();
    }

    public function get($q = null, $field = null, $limit = 0, $offset = 0, $select_field = [])
    {
        $iterasi = 1;
        $num = count($this->field_search);
        $where = NULL;
        $q = $this->scurity($q);
        $field = $this->scurity($field);

        if (empty($field)) {
            foreach ($this->field_search as $field) {
                if ($iterasi == 1) {
                    $where .= "biaya_cicilan_admission.".$field . " LIKE '%" . $q . "%' ";
                } else {
                    $where .= "OR " . "biaya_cicilan_admission.".$field . " LIKE '%" . $q . "%' ";
                }
                $iterasi++;
            }

            $where = '('.$where.')';
        } else {
            $where .= "(" . "biaya_cicilan_admission.".$field . " LIKE '%" . $q . "%' )";
        }

        if (is_array($select_field) AND count($select_field)) {
            $this->db->select($select_field);
        }

        $this->join_avaiable()->filter_avaiable();
        $this->db->where($where);
        $this->db->limit($limit, $offset ? $offset : 0);
        $this->db->order_by('biaya_cicilan_admission.jenjang', 'ASC');
        $this->db->order_by('biaya_cicilan_admission.tipe', 'ASC');
        $this->db->order_by('biaya_cicilan_admission.term', 'ASC');
        $query = $this->db->get($this->table_name);

        return $query->result();
    }

    public function join_avaiable()
    {
        $this->db->select('biaya_cicilan_admission.*');

        return $this;
    }

    public function filter_avaiable()
    {
        return $this;
    }

}

/* End of file Model_biaya_cicilan_admission.php */
/* Location: ./modules/biaya_cicilan_admission/models/Model_biaya_cicilan_admission.php */
