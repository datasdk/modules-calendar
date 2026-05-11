<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Calendar extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('calendars')) {
            Schema::create('calendars', function (Blueprint $table) {
                $table->id();
                $table->string('type');
                $table->unsignedBigInteger('user_id'); // Add user_id column
                $table->string('uid', 150);
                $table->string('title');
                $table->string('slug')->unique(); 
                $table->text('description')->nullable();
                $table->boolean('active')->default(true);
                $table->string('link')->nullable();
                $table->string('color', 7)->default('#ffffff');
                $table->json('data')->nullable();
                $table->integer('sorting');
                $table->softDeletes();
                $table->timestamps();

                // Add foreign key constraint for user_id, assuming a users table exists
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

                // If MySQL version is 8.0+ and supports CHECK constraints, you can validate JSON
                // $table->check('json_valid(data)');
            });

        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

        if (Schema::hasTable('calendars')) {

            Schema::dropIfExists('calendars');

        }

    }
}
