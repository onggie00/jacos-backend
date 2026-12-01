<?php
// Self-check bank_get_aktif() tanpa bootstrap CI:
// stub get_instance() + fake db (PDO ke jacos_db), lalu include helper asli.
// Jalankan: php tests/test_bank_get_aktif.php
define('BASEPATH', true);
define('APPPATH', dirname(__DIR__) . '/application/');

class FakeResult
{
    public $rows;
    public function __construct($rows) { $this->rows = $rows; }
    public function result() { return $this->rows; }
    public function row() { return isset($this->rows[0]) ? $this->rows[0] : null; }
}

class FakeDb
{
    public $pdo;
    public function __construct() {
        $this->pdo = new PDO('mysql:host=127.0.0.1;dbname=jacos_db;charset=utf8mb4', 'root', '', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    }
    public function query($sql) {
        return new FakeResult($this->pdo->query($sql)->fetchAll(PDO::FETCH_OBJ));
    }
    public function escape_str($s) { return addslashes($s); }
}

class FakeCI { public $db; public function __construct() { $this->db = new FakeDb(); } }

function &get_instance() {
    static $ci;
    if ($ci === null) $ci = new FakeCI();
    return $ci;
}
function base_url($path = '') { return 'http://localhost/jacos/' . $path; }
// escape_str stub: FakeDb pakai prepared PDO utk query data uji; di helper asli escape_str CI.

require __DIR__ . '/../application/helpers/app_helper.php';

$fail = 0;
function check($label, $cond) {
    global $fail;
    echo ($cond ? "PASS" : "FAIL") . ": $label\n";
    if (!$cond) $fail = 1;
}

$aktif = bank_get_aktif();
$nama = array_map(function ($b) { return $b->nama_bank; }, $aktif);

// kondisi nyata DB: BNI terisi -> tampil; BRI & BSI kosong -> disembunyikan
check("BNI tampil (config terisi)", in_array('BNI', $nama));
check("BRI disembunyikan (config kosong)", !in_array('BRI', $nama));
check("BSI disembunyikan (config kosong)", !in_array('BSI', $nama));

// simulasi: isi setting BSI -> BSI harus tampil
$pdo = (get_instance()->db->pdo);
$pdo->exec("update pengaturan_akun set value = 'x' where name_setting in ('bsi_client_id','bsi_secret_key','bsi_api_prod_url','bsi_prefix')");
$aktif2 = array_map(function ($b) { return $b->nama_bank; }, bank_get_aktif());
check("BSI tampil setelah config diisi", in_array('BSI', $aktif2));
$pdo->exec("update pengaturan_akun set value = '' where name_setting in ('bsi_client_id','bsi_secret_key','bsi_api_prod_url','bsi_prefix')");
$aktif3 = array_map(function ($b) { return $b->nama_bank; }, bank_get_aktif());
check("BSI disembunyikan lagi setelah config dikosongkan", !in_array('BSI', $aktif3));

// urutan & field
check("urutan BNI pertama", $aktif[0]->nama_bank === 'BNI');
check("img BNI dari tabel", $aktif[0]->img_bank === 'logo_bni.png');

// logo url fallback
check("bank_logo_url BNI", bank_logo_url('BNI') === 'http://localhost/jacos/uploads/logo_bni.png');
check("bank_logo_url BSI", bank_logo_url('BSI') === 'http://localhost/jacos/uploads/BSI.png');

// get by nama
check("bank_get_by_nama('bni') case-insensitive trim", bank_get_by_nama(' bni ')->nama_bank === 'BNI');

exit($fail);
