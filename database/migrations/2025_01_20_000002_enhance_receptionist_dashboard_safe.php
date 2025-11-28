<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Enhance checkins table
        Schema::table('checkins', function (Blueprint $table) {
            if (!Schema::hasColumn('checkins', 'checkin_type')) {
                $table->enum('checkin_type', ['manual', 'auto', 'walk_in'])->default('manual')->after('status');
            }
            if (!Schema::hasColumn('checkins', 'guest_documents')) {
                $table->json('guest_documents')->nullable()->after('catatan');
            }
            if (!Schema::hasColumn('checkins', 'additional_charges')) {
                $table->decimal('additional_charges', 10, 2)->default(0)->after('guest_documents');
            }
        });

        // 2. Enhance checkouts table
        Schema::table('checkouts', function (Blueprint $table) {
            if (!Schema::hasColumn('checkouts', 'id_reservasi')) {
                $table->integer('id_reservasi')->unsigned()->after('id');
            }
            if (!Schema::hasColumn('checkouts', 'id_resepsionis')) {
                $table->integer('id_resepsionis')->unsigned()->after('id_reservasi');
            }
            if (!Schema::hasColumn('checkouts', 'tgl_checkout')) {
                $table->date('tgl_checkout')->after('id_resepsionis');
            }
            if (!Schema::hasColumn('checkouts', 'jam_checkout')) {
                $table->time('jam_checkout')->after('tgl_checkout');
            }
            if (!Schema::hasColumn('checkouts', 'total_bill')) {
                $table->decimal('total_bill', 12, 2)->default(0)->after('jam_checkout');
            }
            if (!Schema::hasColumn('checkouts', 'additional_charges')) {
                $table->decimal('additional_charges', 10, 2)->default(0)->after('total_bill');
            }
            if (!Schema::hasColumn('checkouts', 'damage_notes')) {
                $table->text('damage_notes')->nullable()->after('additional_charges');
            }
            if (!Schema::hasColumn('checkouts', 'status')) {
                $table->enum('status', ['completed', 'pending_payment', 'disputed'])->default('completed')->after('damage_notes');
            }
        });

        // Add foreign keys for checkouts (skip if already exists)
        try {
            Schema::table('checkouts', function (Blueprint $table) {
                $table->foreign('id_reservasi')->references('id')->on('reservasis')->onDelete('cascade');
            });
        } catch (Exception $e) {
            // Foreign key already exists, skip
        }
        
        try {
            Schema::table('checkouts', function (Blueprint $table) {
                $table->foreign('id_resepsionis')->references('id')->on('users')->onDelete('cascade');
            });
        } catch (Exception $e) {
            // Foreign key already exists, skip
        }

        // 3. Create guest_communications table
        if (!Schema::hasTable('guest_communications')) {
            Schema::create('guest_communications', function (Blueprint $table) {
                $table->id();
                $table->integer('id_reservasi')->unsigned();
                $table->enum('type', ['phone', 'fax', 'email', 'whatsapp', 'internal'])->default('internal');
                $table->enum('direction', ['incoming', 'outgoing'])->default('incoming');
                $table->text('message');
                $table->enum('status', ['pending', 'responded', 'resolved'])->default('pending');
                $table->integer('handled_by')->unsigned()->nullable();
                $table->timestamp('handled_at')->nullable();
                $table->timestamps();
                
                $table->foreign('id_reservasi')->references('id')->on('reservasis')->onDelete('cascade');
                $table->foreign('handled_by')->references('id')->on('users')->onDelete('set null');
            });
        }

        // 4. Create daily_operations table
        if (!Schema::hasTable('daily_operations')) {
            Schema::create('daily_operations', function (Blueprint $table) {
                $table->id();
                $table->date('operation_date');
                $table->integer('total_checkins')->default(0);
                $table->integer('total_checkouts')->default(0);
                $table->integer('walk_in_guests')->default(0);
                $table->decimal('daily_revenue', 12, 2)->default(0);
                $table->integer('occupancy_rate')->default(0);
                $table->json('room_status_summary')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                
                $table->unique('operation_date');
            });
        }
    }

    public function down()
    {
        // Drop new tables
        Schema::dropIfExists('daily_operations');
        Schema::dropIfExists('guest_communications');
        
        // Remove foreign keys from checkouts
        try {
            Schema::table('checkouts', function (Blueprint $table) {
                $table->dropForeign(['id_reservasi']);
            });
        } catch (Exception $e) {
            // Foreign key doesn't exist, skip
        }
        
        try {
            Schema::table('checkouts', function (Blueprint $table) {
                $table->dropForeign(['id_resepsionis']);
            });
        } catch (Exception $e) {
            // Foreign key doesn't exist, skip
        }
        
        // Remove columns from checkouts
        Schema::table('checkouts', function (Blueprint $table) {
            $columnsToRemove = ['id_reservasi', 'id_resepsionis', 'tgl_checkout', 'jam_checkout', 'total_bill', 'additional_charges', 'damage_notes', 'status'];
            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('checkouts', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
        
        // Remove columns from checkins
        Schema::table('checkins', function (Blueprint $table) {
            $columnsToRemove = ['checkin_type', 'guest_documents', 'additional_charges'];
            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('checkins', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }


};