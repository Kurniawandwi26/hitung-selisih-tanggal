<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Selisih Tanggal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        input[type="date"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #666666;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        
        input[type="date"]:focus {
            outline: none;
            border-color: #002df4;
        }
        
        /* Style untuk calendar icon */
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            font-size: 18px;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1b479f 0%, #5a90e1 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .hasil {
            margin-top: 30px;
            padding: 20px;
            background: #f0f7ff;
            border-left: 4px solid #667eea;
            border-radius: 6px;
        }
        
        .hasil h2 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .hasil p {
            margin: 8px 0;
            color: #333;
        }
        
        .error {
            background: #ffe0e0;
            border-left-color: #dc3545;
            color: #dc3545;
        }
        
        .info {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📅 Hitung Selisih Tanggal</h1>
        
        <form method="POST">
            <div class="form-group">
                <label for="tanggal1">Tanggal Pertama:</label>
                <input type="date" id="tanggal1" name="tanggal1" 
                       value="<?php echo isset($_POST['tanggal1']) ? htmlspecialchars($_POST['tanggal1']) : ''; ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label for="tanggal2">Tanggal Kedua:</label>
                <input type="date" id="tanggal2" name="tanggal2" 
                       value="<?php echo isset($_POST['tanggal2']) ? htmlspecialchars($_POST['tanggal2']) : ''; ?>"
                       required>
            </div>
            
            <button type="submit">Hitung Selisih</button>
            
            <p class="info">Klik field untuk memilih tanggal dari kalender</p>
        </form>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tanggal1 = $_POST['tanggal1'];
            $tanggal2 = $_POST['tanggal2'];
            
            function hitungSelisihTanggal($tgl1, $tgl2) {
                // Input dari date picker format: yyyy-mm-dd
                $date1 = DateTime::createFromFormat('Y-m-d', $tgl1);
                $date2 = DateTime::createFromFormat('Y-m-d', $tgl2);
                
                if (!$date1 || !$date2) {
                    return false;
                }
                
                $diff = $date1->diff($date2);
                
                return array(
                    'hari' => $diff->days,
                    'tahun' => $diff->y,
                    'bulan' => $diff->m,
                    'hari_sisa' => $diff->d,
                    'format_lengkap' => $diff->y . " tahun, " . $diff->m . " bulan, " . $diff->d . " hari",
                    'date1_formatted' => $date1->format('d F Y'),
                    'date2_formatted' => $date2->format('d F Y')
                );
            }
            
            $hasil = hitungSelisihTanggal($tanggal1, $tanggal2);
            
            if ($hasil === false) {
                echo '<div class="hasil error">';
                echo '<h2>❌ Error</h2>';
                echo '<p>Format tanggal salah!</p>';
                echo '</div>';
            } else {
                echo '<div class="hasil">';
                echo '<h2>✅ Hasil Perhitungan</h2>';
                echo '<p><strong>Tanggal 1:</strong> ' . htmlspecialchars($hasil['date1_formatted']) . '</p>';
                echo '<p><strong>Tanggal 2:</strong> ' . htmlspecialchars($hasil['date2_formatted']) . '</p>';
                echo '<hr style="margin: 15px 0; border: none; border-top: 1px solid #ddd;">';
                echo '<p><strong>Selisih:</strong></p>';
                echo '<p>🔸 <strong>' . $hasil['hari'] . ' hari</strong></p>';
                echo '<p>🔸 ' . htmlspecialchars($hasil['format_lengkap']) . '</p>';
                echo '</div>';
            }
        }
        ?>
    </div>
</body>
</html>