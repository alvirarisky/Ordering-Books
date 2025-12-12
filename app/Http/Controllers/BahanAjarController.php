<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BahanAjarController extends Controller
{
    public function index()
    {
        $totalBuku = 120;
        $totalOrder = 45;
        $sedangDikirim = 8;

        return view('dashboard', compact('totalBuku', 'totalOrder', 'sedangDikirim'));
    }

    public function orderForm()
    {
        return view('order.order_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'nama_pemesan' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
        ]);

        return redirect()->route('order.form')->with('success', 'Pesanan berhasil dibuat! Data telah diterima.');
    }

    public function stockList()
    {
        $books = [
            [
                'kode' => 'BK-001',
                'judul' => 'Belajar Laravel 11 untuk Pemula',
                'kategori' => 'Pemrograman',
                'stok' => 15,
                'status' => 'Available'
            ],
            [
                'kode' => 'BK-002',
                'judul' => 'Panduan Lengkap Bootstrap 5',
                'kategori' => 'Desain Web',
                'stok' => 23,
                'status' => 'Available'
            ],
            [
                'kode' => 'BK-003',
                'judul' => 'Algoritma dan Struktur Data',
                'kategori' => 'Ilmu Komputer',
                'stok' => 5,
                'status' => 'Available'
            ],
            [
                'kode' => 'BK-004',
                'judul' => 'Mastering React JS',
                'kategori' => 'Pemrograman',
                'stok' => 0,
                'status' => 'Out of Stock'
            ],
            [
                'kode' => 'BK-005',
                'judul' => 'UI/UX Design Fundamentals',
                'kategori' => 'Desain',
                'stok' => 12,
                'status' => 'Available'
            ],
        ];

        return view('stock.stok_list', compact('books'));
    }

    public function trackingDo(Request $request)
    {
        $nomorResi = $request->input('nomor_resi');
        $trackingHistory = [];

        if ($nomorResi) {
            switch (strtoupper($nomorResi)) {
                case 'INV-SUKSES':
                    $trackingHistory = [
                        [
                            'tanggal' => '10 Okt 2023, 08:00 WIB',
                            'status' => 'Pesanan Dibuat',
                            'deskripsi' => 'Pesanan telah berhasil dibuat oleh sistem.'
                        ],
                        [
                            'tanggal' => '10 Okt 2023, 10:30 WIB',
                            'status' => 'Diproses Gudang',
                            'deskripsi' => 'Barang sedang disiapkan dan dikemas.'
                        ],
                        [
                            'tanggal' => '11 Okt 2023, 09:00 WIB',
                            'status' => 'Dalam Pengiriman',
                            'deskripsi' => 'Paket sedang dibawa oleh kurir menuju lokasi tujuan.'
                        ],
                        [
                            'tanggal' => '12 Okt 2023, 14:20 WIB',
                            'status' => 'Diterima',
                            'deskripsi' => 'Paket telah diterima oleh Yuli (YBS).'
                        ]
                    ];
                    break;

                case 'INV-OTW':
                    $trackingHistory = [
                        [
                            'tanggal' => '12 Okt 2023, 08:00 WIB',
                            'status' => 'Pesanan Dibuat',
                            'deskripsi' => 'Pesanan telah berhasil dibuat oleh sistem.'
                        ],
                        [
                            'tanggal' => '12 Okt 2023, 10:30 WIB',
                            'status' => 'Diproses Gudang',
                            'deskripsi' => 'Barang sedang disiapkan dan dikemas.'
                        ],
                        [
                            'tanggal' => '13 Okt 2023, 09:00 WIB',
                            'status' => 'Dalam Pengiriman',
                            'deskripsi' => 'Paket sedang dibawa kurir menuju lokasi.'
                        ]
                    ];
                    break;

                case 'INV-BARU':
                    $trackingHistory = [
                        [
                            'tanggal' => '14 Okt 2023, 08:00 WIB',
                            'status' => 'Pesanan Dibuat',
                            'deskripsi' => 'Menunggu diproses oleh penjual.'
                        ]
                    ];
                    break;
            }
        }

        return view('tracking.tracking_do', compact('trackingHistory', 'nomorResi'));
    }

    public function shippingHistory()
    {
        $shipments = [
            [
                'resi' => 'INV-SUKSES',
                'penerima' => 'Yulianti',
                'tujuan' => 'Jakarta Selatan',
                'tanggal' => '12 Okt 2023',
                'status_text' => 'Diterima',
                'status_class' => 'success',
            ],
            [
                'resi' => 'INV-OTW',
                'penerima' => 'Budi Santoso',
                'tujuan' => 'Bandung',
                'tanggal' => '13 Okt 2023',
                'status_text' => 'Dikirim',
                'status_class' => 'primary',
            ],
            [
                'resi' => 'INV-BARU',
                'penerima' => 'Citra Lestari',
                'tujuan' => 'Surabaya',
                'tanggal' => '14 Okt 2023',
                'status_text' => 'Baru',
                'status_class' => 'warning',
            ],
        ];

        return view('tracking.history', compact('shipments'));
    }

    public function edit($id)
    {
        $book = [
            'id' => $id,
            'kode' => 'BK-001',
            'judul' => 'Belajar Laravel 11 untuk Pemula',
            'kategori' => 'Pemrograman',
            'stok' => 15,
        ];

        return view('stock.edit_stock', compact('book'));
    }
}
