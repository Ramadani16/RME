<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';

use Dompdf\Dompdf;

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$id) {
    die("ID tidak valid.");
}

// Ambil data rekam medis dari database
$stmt = $conn->prepare("
    SELECT rm.*, 
        p.nama AS nama_pasien, 
        d.nama AS nama_dokter, 
        o.nama_obat, 
        r.nama_ruang
    FROM rekam_medis rm
    LEFT JOIN pasien p ON rm.pasien_id = p.id
    LEFT JOIN dokter d ON rm.dokter_id = d.id
    LEFT JOIN obat o ON rm.obat_id = o.id
    LEFT JOIN ruang r ON rm.ruang_id = r.id
    WHERE rm.id = ?
");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) {
    die("Data tidak ditemukan.");
}

// Siapkan data umum
$tanggalSurat = date('d F Y');
$nomorSurat = "RM-KSS/" . str_pad($id, 3, '0', STR_PAD_LEFT) . "/2025";

// Siapkan logo (base64)
$logoPathKanan = realpath(__DIR__ . '/../../assets/logo.png');
$logoPathKiri = realpath(__DIR__ . '/../../assets/kabupaten.png');
$logoKanan = base64_encode(file_get_contents($logoPathKanan));
$logoKiri = base64_encode(file_get_contents($logoPathKiri));

// HTML isi dokumen
$html = '
<style>
 @page {
        margin: 1cm 3cm 1cm 3cm; /* top right bottom left */
    }
    body { font-family: "Times New Roman", Times, serif; font-size: 15px; line-height: 1.5;}
    .header-table { width: 100%; border-collapse: collapse; }
    .header-table td { vertical-align: middle; }
    .logo { height: 90px; }
    .clinic-title {
        text-align: center;
        font-family: "Times New Roman", Times, serif;
    }
    .clinic-title strong {
        font-size: 15.5px;
    }
    .clinic-title small {
        font-size: 10px;
    }
    .divider {
        border-top: 3px double black;
        margin: 10px 0 16px;
    }
    h3.title {
        text-align: center;
        text-decoration: underline;
        margin: 15px 0 5px;
    }
    .subtitle {
        text-align: center;
        margin-bottom: 20px;
        font-size: 13px;
    }
    table.data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    .data-table td {
    padding: 2px 4px;
    vertical-align: top;
    line-height: 1.2;
}

    
    .label {
        width: 160px;
        font-weight: bold;
    }
    .signature-block {
        width: 100%;
        margin-top: 40px;
    }
    .signature-block td {
        text-align: center;
        vertical-align: bottom;
        height: 80px;
    }
    .desc-text {
        text-align: justify;
        margin-top: 10px;
        line-height: 1.5;
    }
        .signature-block {
    width: 250px;
    margin-left: auto;
    text-align: center;
    margin-top: 40px;
}
.signature-block td {
    vertical-align: bottom;
    height: 80px;
}

</style>

<table class="header-table">
    <tr>
        <td width="20%" align="left" style="padding-left: 31px;">
            <img src="data:image/png;base64,' . $logoKiri . '" class="logo">
        </td>
        <td width="40%" class="clinic-title">
            <strong>PEMERINTAH KABUPATEN SERANG</strong><br>
            <strong>DINAS KESEHATAN</strong><br>
            <strong>UPT PUSKESMAS TANARA</strong><br>
            <small>Jl. Syech Nawawi No.04 Kec. Tanara Kab. Serang 42194, E-mail: pkmtanara@gmail.com</small>
        </td>
        <td width="20%" align="right" style="padding-right: 11px;">
            <img src="data:image/png;base64,' . $logoKanan . '" class="logo">
        </td>
    </tr>
</table>

<div class="divider"></div>

<h3 class="title">SURAT REKAM MEDIS</h3>
<div class="subtitle">No: ' . $nomorSurat . '</div>
<table class="data-table">
 <tr>
        <td colspan="2" style="text-align: right;"><strong>Serang, </strong>' . date('d M Y', strtotime($data['tanggal_kunjungan'])) . '</td>
    </tr>
    </table>
<p style="text-indent: 30px; text-align: justify; ">
    Dengan ini kami menyatakan bahwa pasien dengan data berikut telah menjalani pemeriksaan di UPT Puskesmas Tanara. Data ini merupakan catatan resmi dari hasil kunjungan pasien dan pemeriksaan oleh tenaga medis.
</p>


<table class="data-table">
   
    <tr><td class="label">Nama Pasien</td><td>: ' . htmlspecialchars($data['nama_pasien']) . '</td></tr>
    <tr><td class="label">Keluhan</td><td>: ' . nl2br(htmlspecialchars($data['keluhan'])) . '</td></tr>
    <tr><td class="label">Diagnosa</td><td>: ' . nl2br(htmlspecialchars($data['diagnosa'])) . '</td></tr>
    <tr><td class="label">Tindakan</td><td>: ' . nl2br(htmlspecialchars($data['tindakan'])) . '</td></tr>
    <tr><td class="label">Obat</td><td>: ' . ($data['nama_obat'] ?? '-') . '</td></tr>
    <tr><td class="label">Ruang</td><td>: ' . ($data['nama_ruang'] ?? '-') . '</td></tr>
</table>
<br>
<p class="desc-text">
    Demikian surat rekam medis ini dibuat dengan sebenar-benarnya sebagai dokumentasi yang sah. Harap digunakan sebagaimana mestinya.
</p>
<br><br>
<table class="signature-block">
    <tr>
        <td>
            Serang, ' . $tanggalSurat . '<br>
            Dokter Pemeriksa<br><br><br>
            <strong>' . htmlspecialchars($data['nama_dokter']) . '</strong>
        </td>
    </tr>
</table>

';

// Cetak PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$filename = "rekam_medis_" . preg_replace('/\s+/', '_', $data['nama_pasien']) . ".pdf";
$dompdf->stream($filename, ["Attachment" => false]);
exit;
