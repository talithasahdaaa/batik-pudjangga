<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Shipping Zones Table
        Schema::create('shipping_zones', function (Blueprint $table) {
            $table->id();
            $table->string('province', 100);
            $table->integer('zone');
            $table->integer('cost_regular');
            $table->integer('cost_express');
            $table->timestamps();
            
            $table->index('province');
            $table->index('zone');
        });

        // Contacts Table
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email');
            $table->text('message');
            $table->enum('status', ['unread', 'read', 'replied'])->default('unread');
            $table->timestamps();
            
            $table->index('status');
        });

        // Report Messages Table
        Schema::create('report_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->text('message');
            $table->enum('status', ['pending', 'resolved'])->default('pending');
            $table->timestamps();
            
            $table->index('status');
        });

        // Subscribers Table
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('email');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
        Schema::dropIfExists('report_messages');
        Schema::dropIfExists('contacts');
        Schema::dropIfExists('shipping_zones');
    }
};