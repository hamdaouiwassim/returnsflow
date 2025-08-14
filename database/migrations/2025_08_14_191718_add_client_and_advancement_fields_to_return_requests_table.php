<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('return_requests', function (Blueprint $table) {
            // Client details
            $table->string('client_name')->nullable()->after('order_number');
            $table->string('client_email')->nullable()->after('client_name');
            $table->string('client_phone')->nullable()->after('client_email');
            
            // Advancement status for SAV process
            $table->enum('advancement_status', [
                'Nouveau',
                'En attente client',
                'En attente fournisseur',
                'En réparation',
                'Test en cours',
                'Résolu',
                'En attente validation'
            ])->default('Nouveau')->after('status');
            
            // SAV agent responsible
            $table->foreignId('sav_agent_id')->nullable()->constrained('users')->nullOnDelete()->after('assigned_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('return_requests', function (Blueprint $table) {
            $table->dropForeign(['sav_agent_id']);
            $table->dropColumn([
                'client_name',
                'client_email', 
                'client_phone',
                'advancement_status',
                'sav_agent_id'
            ]);
        });
    }
};
