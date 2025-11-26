<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cetak Dokumen')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS khusus untuk print */
        @page {
            /* Mengatur ukuran kertas F4/Folio
              width: 21.59cm, height: 33.02cm 
            */
            size: 21.59cm 33.02cm;
            
            /* Atur margin halaman (sesuaikan jika perlu) */
            margin: 1.5cm; 
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact; /* Memaksa print warna */
                print-color-adjust: exact;
            }
            .no-print {
                display: none; /* Sembunyikan elemen yang tidak perlu */
            }
        }
    </style>
</head>
<body class="bg-white">
    <div class="no-print p-4 text-center bg-gray-100">
        <button onclick="window.print()" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            Cetak Dokumen
        </button>
    </div>

    <div class="max-w-4xl mx-auto">
        @yield('content')
    </div>
</body>
</html>