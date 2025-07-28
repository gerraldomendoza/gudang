SELECT
    A.kode_barang,
    A.nama_barang,
    A.satuan,
    A.no_batch,
    A.stok_batch AS stok_awal,
    COALESCE(B.jumlah_pengeluaran, 0) AS jumlah_pengeluaran,
    A.stok_batch - COALESCE(B.jumlah_pengeluaran, 0) AS stok_akhir
FROM
    (SELECT
        tb.kode_barang,
        tb.nama_barang,
        tb.satuan,
        tdp.no_batch,
        tdp.stok_batch
    FROM
        `gudang-rsmdj`.`tbl_barang` tb
    INNER JOIN
        `gudang-rsmdj`.`tbl_detail_pengadaan` tdp ON tb.kode_barang = tdp.kode_barang) A
LEFT JOIN
    (SELECT
        tb.kode_barang,
        tdp.no_batch,
        SUM(tdp.jumlah_pengeluaran) AS jumlah_pengeluaran
    FROM
        `gudang-rsmdj`.`tbl_barang` tb
    INNER JOIN
        `gudang-rsmdj`.`tbl_detail_pengeluaran` tdp ON tb.kode_barang = tdp.kode_barang
    GROUP BY
        tb.kode_barang,
        tdp.no_batch) B ON A.kode_barang = B.kode_barang AND A.no_batch = B.no_batch;
