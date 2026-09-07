<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddNavigationAndExamPerformanceIndexes extends Migration
{
    private function addIndexIfMissing(string $table, string $index, string $columns): void
    {
        $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$index]);
        if (!$exists) {
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$index}` ({$columns})");
        }
    }

    public function up(): void
    {
        $this->addIndexIfMissing(transaksi, idx_transaksi_user_status_exp, fk_user_id,status,aktif_sampai);
        $this->addIndexIfMissing(transaksi, idx_transaksi_user_status_kategori, fk_user_id,status,fk_paket_kategori);
        $this->addIndexIfMissing(transaksi, idx_transaksi_status_created, status,created_at);
        $this->addIndexIfMissing(keranjang, idx_keranjang_user_status, fk_user_id,status);
        $this->addIndexIfMissing(u_mapel_mst, idx_u_mapel_user_status_created, fk_user_id,is_mengerjakan,created_at);
        $this->addIndexIfMissing(u_mapel_mst, idx_u_mapel_user_mapel_status, fk_user_id,fk_mapel_mst,is_mengerjakan);
        $this->addIndexIfMissing(paket_mst, idx_paket_status_gratis_created, status,is_gratis,created_at);
        $this->addIndexIfMissing(paket_mst, idx_paket_status_subkategori, status,fk_paket_subkategori);
        $this->addIndexIfMissing(u_paket_soal_kecermatan_soal_dtl, idx_kec_dtl_mst_benar, fk_u_paket_soal_kecermatan_mst,benar_salah);
        $this->addIndexIfMissing(u_paket_soal_kecermatan_mst, idx_kec_mst_user_status_created, fk_user_id,is_mengerjakan,created_at);
        $this->addIndexIfMissing(u_paket_soal_ktg, idx_u_paket_soal_ktg_mst_status, fk_u_paket_soal_mst,is_mengerjakan);
        $this->addIndexIfMissing(u_paket_soal_ktg, idx_u_paket_soal_ktg_mst, fk_u_paket_soal_mst);
    }

    public function down(): void
    {
        // Intentionally left blank. Dropping production performance indexes can regress live traffic.
    }
}
