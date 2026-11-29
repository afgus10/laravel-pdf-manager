
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengelolaan Data Excel</title>

    <link rel="stylesheet" href="{{ asset('a/css/bootstrap.css') }}">

    <style>

        @font-face {
            font-family: 'Google Sans';
            src: url('{{ asset('a/font/GoogleSans/GoogleSans-V.ttf') }}')
            format('truetype');
            font-weight: 100 900;
            font-style: normal;
            font-display: swap;
        }
        html, body, button, input, select, textarea, table {
            font-family: 'Google Sans', Arial, sans-serif;
        }
        body {
            font-weight: 400;
            background: #f3f4f6;
            margin: 0;
            padding: 30px;
        }
        .page-container {
            max-width: 900px;
            margin: auto;
        }
        .panel-card {
            background: white;
            padding: 24px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
        }
        .navigation {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .upload-layout {
            display: flex;
            align-items: stretch;
            gap: 20px;
            flex-wrap: wrap;
        }
        .upload-info {
            flex: 1;
            min-width: 180px;
        }
        .upload-area {
            flex: 2;
            min-width: 250px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
        }
        .upload-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 12px;
            width: 100%;
        }
        .file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        .file-label {
            display: inline-block;
            background-color: #0d6efd;
            color: white;
            border-radius: 6px;
            padding: 10px 15px;
            cursor: pointer;
            transition: 0.2s;
        }
        .file-label:hover {
            background-color: #0b5ed7;
        }
        .file-input:focus + .file-label {
            outline: 2px solid #212529;
            outline-offset: 3px;
        }
        .file-name {
            display: block;
            color: #666;
            font-size: 14px;
            overflow-wrap: anywhere;
        }
        .upload-button {
            background: #1f4e79;
            color: white;
            border: 0;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            transition: 0.2s;
        }
        .upload-button:hover {
            background: #163a5b;
        }
        .file-information {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .excel-table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }
        .excel-table th,
        .excel-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        .excel-table th {
            background: #f8f9fa;
        }
        .excel-table tbody tr:hover {
            background: #f5f5f5;
        }
        .table-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
        }
        .export-button {
            background: #198754;
            color: white;
            border: 0;
            border-radius: 5px;
            padding: 10px 16px;
            text-decoration: none;
            cursor: pointer;
        }
        .export-button:hover {
            background: #146c43;
            color: white;
        }
        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .panel-card {
                padding: 16px;
            }

            .upload-info,
            .upload-area {
                flex: 1 1 100%;
            }

            .excel-table {
                font-size: 13px;
            }

            .excel-table th,
            .excel-table td {
                padding: 8px;
            }
        }
    </style>
</head>

<body>
    <div class="page-container">
        <h2 class="text-center">
            Aplikasi Pengelolaan Data Excel
        </h2>
        <p class="text-center">
            Upload, import, tampilkan, dan ekspor data Excel.
        </p>
        <div class="navigation d-flex gap-2">
            <a href="{{ route('dokumen.index') }}"
                class="btn btn-outline-secondary flex-fill text-center">
                PDF
            </a>
            <a href="{{ route('xlsheet.index') }}"
                class="btn btn-success flex-fill text-center">
                Excel
            </a>
        </div>
        <div class="panel-card">
            <div class="upload-layout">
                <div class="upload-info">
                    <h3>Upload<br>Excel</h3>
                    @if (session('success'))
                        <p class="success">
                            {{ session('success') }}
                        </p>
                    @endif
                    @if ($errors->any())
                        <div class="error">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="upload-area d-flex justify-content-center align-items-center">
                    <form action="{{ route('xlsheet.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="upload-form">
                        @csrf
                        <label for="file_excel">
                            Pilih file Excel (.xlsx atau .xls).
                        </label>
                        <input type="file"
                            name="file_excel"
                            id="file_excel"
                            accept=".xlsx,.xls"
                            class="file-input"
                            required>
                        <label for="file_excel" class="file-label">
                            Pilih File
                        </label>
                        <span id="file-name" class="file-name">
                            Belum ada file dipilih
                        </span>
                        <button type="submit" class="upload-button">
                            Import Data Excel
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="panel-card">
            <h3>Informasi File</h3>
            <div class="file-information">
                <p>
                    <strong>Nama File:</strong>
                    {{ $filename ?? 'Belum ada file diimpor' }}
                </p>
                <p>
                    <strong>Jumlah Data:</strong>
                    {{ isset($excelData) ? $excelData->count() : 0 }} baris
                </p>
            </div>
            @if ($filename)
            <div class="table-actions">
                <a href="{{ route('xlsheet.export') }}"
                class="export-button">
                    Export Excel
                </a>
            </div>
            @endif
            <h3>Data Hasil Import</h3>
            <div class="table-responsive">
                <table class="excel-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            @foreach ($headers ?? [] as $header)
                                <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($excelData ?? [] as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                @foreach ($data as $value)
                                    <td>{{ $value }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($headers ?? []) + 1 }}"
                                    class="text-center">
                                    Belum ada data Excel yang diimpor.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        const fileInput = document.getElementById('file_excel');
        const fileName = document.getElementById('file-name');

        fileInput.addEventListener('change', function () {
            if (this.files.length > 0) {
                fileName.textContent = this.files[0].name;
            } else {
                fileName.textContent = 'Belum ada file dipilih';
            }
        });
    </script>
</body>
</html>