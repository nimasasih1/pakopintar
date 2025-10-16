<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Work Passport Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: auto;
        }

        .header {
            margin-bottom: 30px;
        }

        .header .pako-logo {
            max-height: 80px;
            /* title: "Logo Pako Group";
            description: "Ini adalah logo resmi Pako Group."; */
        }

        .header-address {
            font-size: 8px;
            font-style: italic;
            text-align: left;
        }

        .header-info {
            font-size: 12px;
            /* font-style: italic; */
            text-align: left;
            /* atau biarkan kosong */
            line-height: 0.4;
            /* Jarak antar baris yang rapat, sesuaikan kebutuhan */
        }

        .report-title {
            font-size: 2.5rem;
            /* Adjusted for smaller font size in body */
            /* margin-bottom: 10rem; */
            display: flex;
            align-items: flex-end;
        }

        .photo-section {
            text-align: left;
            margin: 20px 0;
        }

        .photo-section .employee-photo {
            max-width: 110px;
            max-height: 400px;
            border-radius: 5px;
            margin-top: 5px;
            /* title: "Foto Karyawan";
            description: "Ini adalah foto karyawan yang bersangkutan."; */
        }

        .table {
            margin-top: 12px;
        }

        .table th,
        .table td {
            padding: 3px;
        }

        .table-bordered,
        .table-bordered th,
        .table-bordered td {
            border: 0.5px solid #000;
        }

        .circle {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 1px solid black;
            margin: auto;
        }

        .circle-half-left {
            background: linear-gradient(to right, black 50%, transparent 50%);
        }

        .circle-half-right {
            background: linear-gradient(to left, black 50%, transparent 50%);
        }

        .circle-full {
            background-color: black;
        }

        .circle-slash {
            position: relative;
            background-color: transparent;
        }

        .circle-slash::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            width: 1px;
            height: 80%;
            background-color: black;
        }

        .table-matrix th,
        .table-matrix td {
            width: 12.5%;
            text-align: center;
        }

        .personal-data td {
            font-family: 'Times New Roman', Times, serif;
            font-size: 18px;
            line-height: 0.8;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row header">
            <div class="col-md-3 text-center">
                <img src="<?= base_url(); ?>assets/logo_pako/PAKOGROUP3.png" alt="PAKO Logo" class="img-fluid pako-logo">
                <p class="mt-3 header-address">Jl. Surya Madya III Kav. I-35 Kawasan Industri Suryacipta, Karawang Timur
                    - Indonesia Telp. (0267) 440740 Fax. (0267) 440665</p>
            </div>
            <div class="col-md-6 d-flex align-items-end justify-content-center text-left">
                <h1 class="report-title"><strong>WORK PASSPORT (WP)</strong></h1>
            </div>
            <div class="col-md-3 d-flex flex-column align-items-start justify-content-end">
                <p class="header-info">Kode : </p>
                <p class="header-info">Revisi : </p>
                <p class="header-info">Tanggal : <?= date('d F Y'); ?></p>
                <?php if (!empty($list_workPassport)) : ?>
                    <p class="header-info">Pemilik : <?= htmlspecialchars($list_workPassport[0]['nama_dept'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php else: ?>
                    <p class="header-info">Pemilik : Data tidak ditemukan.</p>
                <?php endif; ?>

            </div>
        </div>

        <div class="row">
            <div class="col-md-9">
                <h4>DATA PRIBADI KARYAWAN</h4>
                <hr>
                <table class="table table-borderless personal-data">
                    <tbody>
                        <tr>
                            <td class="label">NAMA</td>
                            <td>: <?= !empty($sess_userdata_pakopintar['display_name']) ? htmlspecialchars($sess_userdata_pakopintar['display_name']) : '-'; ?></td>
                        </tr>
                        <tr>
                            <td class="label">NPK</td>
                            <td>: <?= !empty($list_workPassport[0]['NPK']) ? htmlspecialchars($list_workPassport[0]['NPK']) : '-'; ?></td>
                        </tr>
                        <tr>
                            <td class="label">DEPARTEMEN</td>
                            <td>: <?= !empty($list_workPassport[0]['nama_dept']) ? htmlspecialchars($list_workPassport[0]['nama_dept']) : '-'; ?></td>
                        </tr>
                        <tr>
                            <td class="label">GOL</td>
                            <td>: <?= !empty($list_workPassport[0]['GRADE']) ? htmlspecialchars($list_workPassport[0]['GRADE']) : '-'; ?></td>
                        </tr>
                        <tr>
                            <td class="label">MASA KERJA</td>
                            <td>: <?= !empty($list_workPassport[0]['masa_kerja']) ? htmlspecialchars($list_workPassport[0]['masa_kerja']) : '-'; ?></td>
                        </tr>
                        <tr>
                            <td class="label">PERIODE TAHUN</td>
                            <td>: <?= date('Y'); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-3 photo-section text-center">
                <!-- <img src="assets/pakonews/9.jpg" alt="Employee Photo" class="img-fluid employee-photo"> -->
                <img onerror="this.onerror=null; this.src='<?= base_url('uploads/avatar/account.png') ?>';"
                    src="http://<?= htmlspecialchars($_SERVER['HTTP_HOST']) ?>/foto_karyawan/<?= htmlspecialchars($sess_userdata_pakopintar['npk']) ?>.png"
                    class="avatar-img img-fluid employee-photo"
                    alt="Employee Photo <?= htmlspecialchars($sess_userdata_pakopintar['display_name']) ?>">
            </div>
        </div>
        <!-- style="width: 400; height: 100; object-position: center;;" -->

        <div class="row mb-6">
            <div class="col-md-12">
                <h4>MATRIX SKILL TRAINING</h4>
                <table class="table table-bordered table-matrix">
                    <thead>
                        <tr>
                            <th rowspan="2">SUB GOL</th>
                            <th colspan="5">HISTORY TRAINING MATRIX</th>
                            <th rowspan="2">KETERANGAN</th>
                        </tr>
                        <tr>
                            <th>TRAINING 1</th>
                            <th>TRAINING 2</th>
                            <th>TRAINING 3</th>
                            <th>TRAINING 4</th>
                            <th>TRAINING 5</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>4</td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>Belum Training</td>
                        </tr>
                        <tr>
                            <td>4A</td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>Belum Bisa Bekerja</td>
                        </tr>
                        <tr>
                            <td>4B</td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>Bekerja Perlu Pengawasan</td>
                        </tr>
                        <tr>
                            <td>4C</td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>Bekerja Tanpa Pengawasan</td>
                        </tr>
                        <tr>
                            <td>4D</td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>4T</td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>4F</td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>
                                <div class="circle"></div>
                            </td>
                            <td>Trainer</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h4>LIST HISTORY TRAINING (WLP)</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="4" class="text-center">TRAINING MANDATORY</th>
                            <th colspan="3" class="text-center">NILAI</th>
                            <th rowspan="2" class="text-center align-middle-center">Level Skill</th>
                            <th rowspan="2" class="text-center align-middle-center">Keterangan</th>
                        </tr>
                        <tr>
                            <th>Kurikulum</th>
                            <th>Jenis Training</th>
                            <th>Sub Training</th>
                            <th>Nama Training</th>
                            <th>Knowladge</th>
                            <th>Skill</th>
                            <th>Attitude</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($list_workPassport as $row): ?>
                            <tr>
                                <td><?= $row['kurikulum']; ?></td>
                                <td><?= $row['jenis_training']; ?></td>
                                <td><?= $row['sub_training']; ?></td>
                                <td><?= $row['class_name']; ?></td>
                                <td><?= $row['nilai_posttest']; ?></td>
                                <td><?= $row['nilai_assignment']; ?></td>
                                <td>#</td>
                                <td>#</td>
                                <td>#</td>
                            </tr>
                        <?php endforeach; ?>
                        <!-- <tr>
                            <td>Leadership</td>
                            <td>Eksternal</td>
                            <td>Pako Pintar</td>
                            <td>Time Management</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Basic Mentality</td>
                            <td>Internal</td>
                            <td>Dojo</td>
                            <td>Sikap Hebat</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr> -->
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h4>LIST HISTORY TRAINING (NON WLP)</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="4">TRAINING ADDITIONAL</th>
                            <th colspan="3">NILAI</th>
                            <th rowspan="2">Level Skill</th>
                            <th rowspan="2">Keterangan</th>
                        </tr>
                        <tr>
                            <th>Kurikulum</th>
                            <th>Jenis Training</th>
                            <th>Sub Training</th>
                            <th>Nama Training</th>
                            <th>Knowledge</th>
                            <th>Skill</th>
                            <th>Attitude</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Leadership</td>
                            <td>Eksternal</td>
                            <td>Non Program</td>
                            <td>Interpersonal Skill</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Technical Skill</td>
                            <td>Internal</td>
                            <td>Skill Up</td>
                            <td>LATE</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <table class="table table-bordered" style="width: 40%;">
                    <tbody>
                        <tr>
                            <td>Jumlah Training</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Total Nilai</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Rerata Nilai</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <p>Note:</p>
                <p>*Raport dibuat oleh sistem sehingga tidak membutuhkan tanda tangan</p>
                <p>*Sertifikat Jenis Training Eksternal bisa di download di Akun masing masing</p>
            </div>
        </div>
        <?php $this->load->view('admin/base/base_js'); ?>
        <script>
            // Fungsi untuk mengisi lingkaran sesuai keterangan
            function isiLingkaran(gol, training, nilai) {
                const cell = document.querySelector(`.table-matrix tr:nth-child(${gol + 2}) td:nth-child(${training + 2}) .circle`);
                cell.classList.remove('circle-half-left', 'circle-half-right', 'circle-full', 'circle-slash');
                switch (nilai) {
                    case 'Belum Training':
                        // Kosong, tidak perlu melakukan apa-apa
                        break;
                    case 'Belum Bisa Bekerja':
                        cell.classList.add('circle-half-left');
                        break;
                    case 'Bekerja Perlu Pengawasan':
                        cell.classList.add('circle-half-right');
                        break;
                    case 'Bekerja Tanpa Pengawasan':
                        cell.classList.add('circle-full');
                        break;
                    case 'Trainer':
                        cell.classList.add('circle-slash');
                        break;
                }
            }

            // Contoh pengisian data (Nanti, data ini akan diambil dari database atau sistem)
            // isiLingkaran(row, training, nilai);
            isiLingkaran(0, 0, 'Belum Training');
            isiLingkaran(1, 0, 'Belum Bisa Bekerja');
            isiLingkaran(2, 0, 'Bekerja Perlu Pengawasan');
            isiLingkaran(3, 0, 'Bekerja Tanpa Pengawasan');
            isiLingkaran(6, 0, 'Trainer');
        </script>
        <!-- <script>
            // Fungsi untuk mengisi lingkaran sesuai keterangan
            // Parameters:
            //   gol: Nomor baris (mulai dari 0)
            //   training: Nomor training (mulai dari 0)
            //   nilai: Nilai/keterangan training (String)
            function isiLingkaran(gol, training, nilai) {
                const cell = document.querySelector(`.table-matrix tbody tr:nth-child(<span class="math-inline">\{gol \+ 1\}\) td\:nth\-child\(</span>{training + 2}) .circle`);
                // Cek apakah element ditemukan
                if (cell) {
                    cell.classList.remove('circle-half-left', 'circle-half-right', 'circle-full', 'circle-slash');
                    switch (nilai) {
                        case 'Belum Bisa Bekerja':
                            cell.classList.add('circle-half-left');
                            break;
                        case 'Bekerja Perlu Pengawasan':
                            cell.classList.add('circle-half-right');
                            break;
                        case 'Bekerja Tanpa Pengawasan':
                            cell.classList.add('circle-full');
                            break;
                        case 'Trainer':
                            cell.classList.add('circle-slash');
                            break;
                            // default: Kosong, tidak perlu melakukan apa-apa
                    }
                }
            }

            // Contoh pengisian data:
            // isiLingkaran(row, training, nilai);
            // isiLingkaran(0, 0, 'Belum Training');
            // isiLingkaran(1, 0, 'Belum Bisa Bekerja');
            // isiLingkaran(2, 0, 'Bekerja Perlu Pengawasan');
            // isiLingkaran(3, 0, 'Bekerja Tanpa Pengawasan');
            // isiLingkaran(6, 0, 'Trainer');

            // Event listener untuk menjalankan script setelah DOM fully loaded
            document.addEventListener('DOMContentLoaded', function() {
                // Pindahkan kode yang bergantung pada DOM di sini
                isiLingkaran(0, 0, 'Belum Training');
                isiLingkaran(1, 0, 'Belum Bisa Bekerja');
                isiLingkaran(2, 0, 'Bekerja Perlu Pengawasan');
                isiLingkaran(3, 0, 'Bekerja Tanpa Pengawasan');
                isiLingkaran(6, 0, 'Trainer');
            });
        </script> -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
            crossorigin="anonymous">
        </script>
    </div>
</body>

</html>