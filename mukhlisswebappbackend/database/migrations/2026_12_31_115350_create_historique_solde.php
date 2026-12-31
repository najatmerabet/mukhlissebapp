<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       DB::unprepared(<<<'SQL'
            CREATE TABLE historique_solde AS
                SELECT client_id, magasin_id, cumulpoint, solde FROM clientmagasin WITH NO DATA;
            ALTER TABLE historique_solde
                ADD COLUMN id bigserial PRIMARY KEY,
                ADD COLUMN created_at timestamptz NOT NULL DEFAULT now();

            CREATE FUNCTION log_solde() RETURNS trigger AS $$
            BEGIN
                IF TG_OP = 'INSERT' OR OLD.solde IS DISTINCT FROM NEW.solde
                   OR OLD.cumulpoint IS DISTINCT FROM NEW.cumulpoint THEN
                    INSERT INTO historique_solde (client_id, magasin_id, cumulpoint, solde)
                    VALUES (NEW.client_id, NEW.magasin_id, NEW.cumulpoint, NEW.solde);
                END IF;
                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;

            CREATE TRIGGER trg_log_solde AFTER INSERT OR UPDATE ON clientmagasin
                FOR EACH ROW EXECUTE FUNCTION log_solde();
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       DB::unprepared(<<<'SQL'
            DROP TRIGGER IF EXISTS trg_log_solde ON clientmagasin;
            DROP FUNCTION IF EXISTS log_solde();
            DROP TABLE IF EXISTS historique_solde;
        SQL);
    }
};
