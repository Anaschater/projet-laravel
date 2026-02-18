<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'title')) {
                $table->string('title');
            }

            if (!Schema::hasColumn('posts', 'content')) {
                $table->text('content');
            }

            if (!Schema::hasColumn('posts', 'typePartage')) {
                $table->string('typePartage')->default('public');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $columnsToDrop = [];

            if (Schema::hasColumn('posts', 'title')) {
                $columnsToDrop[] = 'title';
            }

            if (Schema::hasColumn('posts', 'content')) {
                $columnsToDrop[] = 'content';
            }

            if (Schema::hasColumn('posts', 'typePartage')) {
                $columnsToDrop[] = 'typePartage';
            }

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
