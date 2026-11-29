<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengelolaan Dokumen PDF</title>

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

        .document-table {
            width: 100%;
            border-collapse: collapse;
        }

        .document-table th,
        .document-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .document-table th {
            background: #f8f9fa;
        }

        .document-table a {
            margin-right: 10px;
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

            .document-table {
                font-size: 13px;
            }

            .document-table th,
            .document-table td {
                padding: 8px;
            }
        }
    </style>
</head>

<body>

    <div class="page-container">
        <h2 class="text-center">Aplikasi Pengelolaan Dokumen PDF dan Excel</h2>

        <p class="text-center">
            Upload, tampilkan, dan download dokumen PDF.
        </p>

        <div class="navigation d-flex gap-2">
            <a href="{{ route('dokumen.index') }}"
                class="btn btn-success flex-fill text-center">
                PDF
            </a>

            <a href="{{ route('xlsheet.index') }}"
                class="btn btn-outline-secondary flex-fill text-center">
                Excel
            </a>
        </div>

        <div class="panel-card">

            <div class="upload-layout">

                <div class="upload-info">

                    <h3>Upload<br>Dokumen</h3>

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

                    <form action="{{ route('dokumen.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="upload-form">

                        @csrf

                        <label for="file_docs">
                            Pilih file PDF (maksimal 2 MB).
                        </label>

                        <input type="file"
                            name="file_docs"
                            id="file_docs"
                            accept="application/pdf,.pdf"
                            class="file-input"
                            required>

                        <label for="file_docs" class="file-label">
                            Pilih File
                        </label>

                        <span id="file-name" class="file-name">
                            Belum ada file dipilih
                        </span>

                        <button type="submit" class="upload-button">
                            Upload dokumen
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <div class="panel-card">

            <h3>Daftar Dokumen</h3>

            <table class="document-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Dokumen</th>
                        <th>Ukuran (KB)</th>
                        <th>Tanggal Unggah</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($dokumens as $dokumen)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $dokumen->nama_asli }}</td>

                            <td>
                                {{ number_format($dokumen->ukuran / 1024, 2) }}
                            </td>

                            <td>
                                {{ (new DateTime(
                                    $dokumen->created_at,
                                    new DateTimeZone('UTC')
                                ))->setTimezone(
                                    new DateTimeZone('Asia/Jakarta')
                                )->format('d-m-Y H:i:s') }}
                            </td>

                            <td>
                                <a href="{{ route('dokumen.show', $dokumen) }}"
                                    target="_blank">
                                    Lihat
                                </a>

                                <a href="{{ route('dokumen.download', $dokumen) }}">
                                    Download
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada dokumen.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <script>
        const fileInput = document.getElementById('file_docs');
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
