<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        DB::unprepared("
            DROP TRIGGER IF EXISTS audit_logs_no_update;
            CREATE TRIGGER audit_logs_no_update
            BEFORE UPDATE ON audit_logs
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'audit_logs es inmutable (append-only)';
            END;
        ");

        DB::unprepared("
            DROP TRIGGER IF EXISTS audit_logs_no_delete;
            CREATE TRIGGER audit_logs_no_delete
            BEFORE DELETE ON audit_logs
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Prohibido eliminar en audit_logs';
            END;
        ");
    }

    public function down(): void {
        DB::unprepared("DROP TRIGGER IF EXISTS audit_logs_no_update;");
        DB::unprepared("DROP TRIGGER IF EXISTS audit_logs_no_delete;");
    }
};
