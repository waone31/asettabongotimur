<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The keys to be moved between tables.
     *
     * @var array
     */
    protected $keysToMove = [
        'heroSectionConfig',
        'identitas_desa',
        'logo_desa',
        'publicPageSettings',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get the records to move from app_config
        $recordsToMove = DB::table('app_config')->whereIn('key_name', $this->keysToMove)->get();

        foreach ($recordsToMove as $record) {
            // Insert or update into homepage_content
            DB::table('homepage_content')->updateOrInsert(
                ['key_name' => $record->key_name],
                [
                    'content_value' => $record->value,
                    'updated_at' => $record->updated_at,
                ]
            );
        }

        // Delete the records from app_config
        DB::table('app_config')->whereIn('key_name', $this->keysToMove)->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Get the records to move back from homepage_content
        $recordsToMoveBack = DB::table('homepage_content')->whereIn('key_name', $this->keysToMove)->get();

        foreach ($recordsToMoveBack as $record) {
            // Insert or update back into app_config
            DB::table('app_config')->updateOrInsert(
                ['key_name' => $record->key_name],
                [
                    'value' => $record->content_value,
                    'created_at' => $record->updated_at, // Map updated_at back to created_at
                    'updated_at' => $record->updated_at,
                ]
            );
        }

        // Delete the records from homepage_content
        DB::table('homepage_content')->whereIn('key_name', $this->keysToMove)->delete();
    }
};