<?php
$statusTransaksi = "";
$hasilOutput = "";

class user {
    public $nama;
    public $noHp;

    public function __construct($nama, $noHp) {
        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    public function getNama() {
        return empty($this->nama) ? "Nama anda kosong" : $this->nama;
    }

    public function getNoHp() {
        return $this->noHp;
    }

    public function getStatus() {
        return "Member";
    }
}

class pelanggan extends user {
    public static $poin = 0;

    public function getStatus() {
        return "Pelanggan";
    }

    public function tambahPoin($totalBayar) {
        $tambahan = floor($totalBayar / 10000);
        self::$poin += $tambahan;
        return $tambahan;
    }
    
    public function getPoin() {
        return self::$poin;
    }
} 

class layanan {
    public $jenisLayanan;
    public $tarif;

    public function __construct($jenisLayanan) {
        $this->jenisLayanan = $jenisLayanan;
        
        if ($jenisLayanan == "Goride Reguler"){
            $this->tarif = 2500;
        } elseif ($jenisLayanan == "Goride Prioritas"){
            $this->tarif = 3000;
        } elseif ($jenisLayanan == "Gocar"){
            $this->tarif = 4500;
        } elseif ($jenisLayanan == "Gocar XL"){
            $this->tarif = 6000;
        } elseif ($jenisLayanan == "Go Food"){
            $this->tarif = 2000;
        } else {
            $this->tarif = 0;
        }
    }

    public function getNamaLayanan() {
        return $this->jenisLayanan;
    }

    public function getTarif() {
        return $this->tarif;
    }
}

class voucher {
    public $kodeVoucher;
    public $diskonPersen;

    public function __construct($kodeVoucher) {
        $this->kodeVoucher = $kodeVoucher;
        
        if($this->kodeVoucher == "HEMAT10%"){
            $this->diskonPersen = 0.10;
        } elseif ($this->kodeVoucher == "HEMAT20%"){
            $this->diskonPersen = 0.20;
        } elseif ($this->kodeVoucher == "HEMAT30%"){
            $this->diskonPersen = 0.30;
        } else {
            $this->diskonPersen = 0;
        }
    }

    public function getKodeVoucher() {
        return empty($this->kodeVoucher) ? "Tanpa Voucher" : $this->kodeVoucher;
    }

    public function hitungDiskon($subTotal) {
        return $this->diskonPersen * $subTotal;
    }
}

class pembayaran {
    protected $metode;
    protected $biayaAdmin;

    public function __construct($metode) {
        $this->metode = $metode;

        if ($metode == "EWALLET"){
            $this->biayaAdmin = 1000;
        } elseif ($metode == "TRANSFER BANK"){
            $this->biayaAdmin = 2500;
        } else {
            $this->biayaAdmin = 0;
        }
    }

    public function getMetode() {
        return $this->metode;
    }

    public function getBiayaAdmin() {
        return $this->biayaAdmin;
    }
}

class transaksi {
    private $pelanggan;
    private $layanan;
    private $pembayaran;
    private $voucher;
    private $jarakTempuh;

    public static $totalTransaksi = 0;

    public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh) {
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;

        self::$totalTransaksi++;
    }

    public function hitungSubtotal() {
        return $this->jarakTempuh * $this->layanan->getTarif();
    }

    public function hitungDiskon() {
        if ($this->voucher != null) {
            return $this->voucher->hitungDiskon($this->hitungSubtotal());
        }
        return 0;
    }

    public function hitungDiskonMember() {
        if($this->hitungSubtotal() > 50000){
            return $this->hitungSubtotal() * 0.05;
        }
        return 0;
    }

    public function hitungBiayaAdmin() {
        return $this->pembayaran->getBiayaAdmin();
    }

    public function hitungTotal() {
        return $this->hitungSubtotal() - $this->hitungDiskon() - $this->hitungDiskonMember() + $this->hitungBiayaAdmin();
    }

    public function cetakStruk() {
        $total = $this->hitungTotal();
        $this->pelanggan->tambahPoin($total);

        return "
        <h3 style='text-align:center; border-bottom:1px solid #ccc; padding-bottom:10px;'>STRUK TRANSAKSI</h3>
        <p><b>Nama :</b> {$this->pelanggan->getNama()}</p>
        <p><b>No HP :</b> {$this->pelanggan->getNoHp()}</p>
        <p><b>Status :</b> {$this->pelanggan->getStatus()}</p>
        <hr>
        <p><b>Layanan :</b> {$this->layanan->getNamaLayanan()}</p>
        <p><b>Tarif/Km :</b> Rp " . number_format($this->layanan->getTarif(), 0, ",", ".") . "</p>
        <p><b>Jarak :</b> {$this->jarakTempuh} Km</p>
        <p><b>Voucher :</b> " . ($this->voucher ? $this->voucher->getKodeVoucher() : 'Tanpa Voucher') . "</p>
        <p><b>Metode Bayar :</b> {$this->pembayaran->getMetode()}</p>
        <hr>
        <p><b>Subtotal :</b> Rp " . number_format($this->hitungSubtotal(), 0, ",", ".") . "</p>
        <p><b>Diskon Voucher :</b> -Rp " . number_format($this->hitungDiskon(), 0, ",", ".") . "</p>
        <p><b>Diskon Member :</b> -Rp " . number_format($this->hitungDiskonMember(), 0, ",", ".") . "</p>
        <p><b>Biaya Admin :</b> Rp " . number_format($this->hitungBiayaAdmin(), 0, ",", ".") . "</p>
        <hr>
        <h4 style='color:green;'>Total Bayar : Rp " . number_format($total, 0, ",", ".") . "</h4>
        <p><b>Poin Reward Anda:</b> " . $this->pelanggan->getPoin() . "</p>
        ";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $noHp = isset($_POST['noHp']) ? trim($_POST['noHp']) : '';
    $jarakInput = isset($_POST['jarakTempuh']) ? $_POST['jarakTempuh'] : '';
    $layananInput = $_POST['layanan'] ?? '';
    $voucherInput = $_POST['voucher'] ?? '';
    $metodeInput = $_POST['metode'] ?? '';

    $daftarVoucher = ["", "HEMAT10%", "HEMAT20%", "HEMAT30%"];

    if (empty($nama)) {
        $statusTransaksi = "error";
        $hasilOutput = "Gagal memproses! Nama tidak boleh kosong.";
    } elseif (strlen($noHp) < 10) {
        $statusTransaksi = "error";
        $hasilOutput = "Gagal memproses! Nomor HP minimal 10 digit.";
    } elseif ($jarakInput === "" || floatval($jarakInput) <= 0) {
        $statusTransaksi = "error";
        $hasilOutput = "Gagal memproses! Jarak harus lebih dari 0.";
    } elseif (!in_array($voucherInput, $daftarVoucher)) {
        $statusTransaksi = "error";
        $hasilOutput = "Gagal memproses! Voucher harus sesuai daftar Voucher.";
    } elseif (empty($layananInput) || empty($metodeInput)) {
        $statusTransaksi = "error";
        $hasilOutput = "Gagal memproses! Pilihan layanan dan metode pembayaran wajib diisi.";
    } else {
        $jarak = floatval($jarakInput);
        $pelanggan = new pelanggan($nama, $noHp);
        $layanan = new layanan($layananInput);
        $pembayaran = new pembayaran($metodeInput);
        $voucher = !empty($voucherInput) ? new voucher($voucherInput) : null;

        $transaksi = new transaksi($pelanggan, $layanan, $pembayaran, $voucher, $jarak);

        $statusTransaksi = "sukses";
        $hasilOutput = $transaksi->cetakStruk();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Ojek Online</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form, .box-hasil {
            background: #fff;
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .box-hasil.sukses {
            border-left: 5px solid green;
        }

        .box-hasil.error {
            border-left: 5px solid red;
            color: red;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Sistem Ojek Online</h2>
    
    <form method="post" action="">
        <label>Nama:</label>
        <input type="text" name="nama">
        
        <label>No HP:</label>
        <input type="number" name="noHp">
        
        <label>Jarak Tempuh (Km):</label> 
        <input type="number" step="0.1" name="jarakTempuh">
        
        <label>Jenis Layanan:</label>
        <select name="layanan">
            <option value="" selected disabled>Pilihan Layanan</option>
            <option value="Goride Reguler">Goride Reguler</option>
            <option value="Goride Prioritas">Goride Prioritas</option>
            <option value="Gocar">Gocar</option>
            <option value="Gocar XL">Gocar XL</option>
            <option value="Go Food">Go Food</option>
        </select>
        
        <label>Voucher:</label>
        <select name="voucher">
            <option value="">Tanpa Voucher</option>
            <option value="HEMAT10%">HEMAT 10%</option>
            <option value="HEMAT20%">HEMAT 20%</option>
            <option value="HEMAT30%">HEMAT 30%</option>
        </select>
        
        <label>Metode Pembayaran:</label>
        <select name="metode">
            <option value="" selected disabled>Pilih Pembayaran</option>
            <option value="EWALLET">E-WALLET</option>
            <option value="TRANSFER BANK">TRANSFER BANK</option>
            <option value="CASH">CASH</option>
        </select>
        
        <button type="submit">Proses Pesanan</button>
    </form>

    <?php if ($statusTransaksi == "sukses"): ?>
        <div class="box-hasil sukses">
            <?php echo $hasilOutput; ?>
        </div>
    <?php elseif ($statusTransaksi == "error"): ?>
        <div class="box-hasil error">
            <?php echo $hasilOutput; ?>
        </div>
    <?php endif; ?>
    
</body>
</html>