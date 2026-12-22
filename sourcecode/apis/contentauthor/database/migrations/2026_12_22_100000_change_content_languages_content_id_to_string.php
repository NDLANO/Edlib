<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // The column also holds integer H5P ids, which Postgres rejects in a uuid column
        Schema::table('content_languages', function (Blueprint $table) {
            $table->string('content_id', 36)->change();
        });
    }

    public function down(): void
    {
        // Nothing to revert: integer H5P ids cannot be converted to uuid on Postgres
    }
};
