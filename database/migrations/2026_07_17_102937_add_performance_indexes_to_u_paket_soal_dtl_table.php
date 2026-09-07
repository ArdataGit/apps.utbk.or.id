<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddPerformanceIndexesToUPaketSoalDtlTable extends Migration
{
    private function indexExists($indexName)
    {
        $indexes = DB::select("SHOW INDEX FROM u_paket_soal_dtl WHERE Key_name = ?", [$indexName]);
        return count($indexes) > 0;
    }

    public function up()
    {
        if (! $this->indexExists('idx_u_paket_soal_dtl_user')) {
            DB::statement('ALTER TABLE u_paket_soal_dtl ADD INDEX idx_u_paket_soal_dtl_user (fk_user_id)');
        }

        if (! $this->indexExists('idx_u_paket_soal_dtl_mst')) {
            DB::statement('ALTER TABLE u_paket_soal_dtl ADD INDEX idx_u_paket_soal_dtl_mst (fk_u_paket_soal_mst)');
        }

        if (! $this->indexExists('idx_u_paket_soal_dtl_ktg')) {
            DB::statement('ALTER TABLE u_paket_soal_dtl ADD INDEX idx_u_paket_soal_dtl_ktg (fk_u_paket_soal_ktg)');
        }

        if (! $this->indexExists('idx_u_paket_soal_dtl_mst_no')) {
            DB::statement('ALTER TABLE u_paket_soal_dtl ADD INDEX idx_u_paket_soal_dtl_mst_no (fk_u_paket_soal_mst, no_soal)');
        }
    }

    public function down()
    {
        if ($this->indexExists('idx_u_paket_soal_dtl_user')) {
            DB::statement('ALTER TABLE u_paket_soal_dtl DROP INDEX idx_u_paket_soal_dtl_user');
        }

        if ($this->indexExists('idx_u_paket_soal_dtl_mst')) {
            DB::statement('ALTER TABLE u_paket_soal_dtl DROP INDEX idx_u_paket_soal_dtl_mst');
        }

        if ($this->indexExists('idx_u_paket_soal_dtl_ktg')) {
            DB::statement('ALTER TABLE u_paket_soal_dtl DROP INDEX idx_u_paket_soal_dtl_ktg');
        }

        if ($this->indexExists('idx_u_paket_soal_dtl_mst_no')) {
            DB::statement('ALTER TABLE u_paket_soal_dtl DROP INDEX idx_u_paket_soal_dtl_mst_no');
        }
    }
}
