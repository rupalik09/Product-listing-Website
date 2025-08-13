<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
       
     public function up()
       {
            Schema::create('companies', function (Blueprint $table) { 
                $table->id();
                $table->string('number') ;
                $table->string('name');
                $table->string('telephone');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('location');
                $table->string('owner');
                $table->integer('establish_d');
                $table->timestamps();
            });
        }
    
        /**
         * Reverse the migrations.
         *
         * @return void
         */
        public function down()
        {
            Schema::dropIfExists('companies');
        }
    
    };
    