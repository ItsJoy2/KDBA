
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('bar_transfer_info')->nullable()->after('bar_join_date');
            $table->text('death_info')->nullable()->after('bar_transfer_info');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'bar_transfer_info',
                'death_info',
            ]);
        });
    }
};
