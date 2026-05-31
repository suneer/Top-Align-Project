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
        if (!Schema::hasTable('cberp_customers')) {
            Schema::create('cberp_customers', function (Blueprint $table) {
                $table->integer('customer_id')->unsigned()->primary();
                $table->string('company',100)->nullable();
                $table->string('name',100);
                $table->string('phone',20)->nullable();
                $table->text('address')->nullable();
                $table->string('city',100)->nullable();
                $table->string('region',100)->nullable();
                $table->integer('country')->nullable();
                $table->string('postbox',20)->nullable();
                $table->string('email',100)->nullable();
                $table->string('contact_person',500)->nullable();
                $table->string('contact_email1',150)->nullable();
                $table->string('status',15)->default('Approved');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cberp_customers');
    }
};
