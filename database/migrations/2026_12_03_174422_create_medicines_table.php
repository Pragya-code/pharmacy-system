
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();

            $table->string('brand_name');
            $table->string('generic_name');
            $table->string('strength');
            $table->string('form');
            $table->unsignedSmallInteger('tablets_per_strip')->nullable();
            $table->decimal('selling_price', 10, 2);
            $table->enum('prescription_type', ['Rx', 'OTC']);
            $table->string('shelf_location')->nullable();

            $table->timestamps();

            $table->index('brand_name');
            $table->index('generic_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
