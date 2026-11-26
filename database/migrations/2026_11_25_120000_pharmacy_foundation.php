<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'is_medicine')) {
                    $table->boolean('is_medicine')->default(false)->after('type');
                }
                if (!Schema::hasColumn('products', 'medicine_generic_id')) {
                    $table->unsignedBigInteger('medicine_generic_id')->nullable()->after('brand_id');
                }
                if (!Schema::hasColumn('products', 'pharmaceutical_manufacturer_id')) {
                    $table->unsignedBigInteger('pharmaceutical_manufacturer_id')->nullable()->after('medicine_generic_id');
                }
                if (!Schema::hasColumn('products', 'subcategory_id')) {
                    $table->unsignedInteger('subcategory_id')->nullable()->after('category_id');
                }
                if (!Schema::hasColumn('products', 'strength')) {
                    $table->string('strength', 100)->nullable();
                }
                if (!Schema::hasColumn('products', 'dosage_form')) {
                    $table->string('dosage_form', 50)->nullable();
                }
                if (!Schema::hasColumn('products', 'registration_number')) {
                    $table->string('registration_number', 100)->nullable();
                }
                if (!Schema::hasColumn('products', 'pack_size')) {
                    $table->string('pack_size', 100)->nullable();
                }
                if (!Schema::hasColumn('products', 'sku')) {
                    $table->string('sku', 100)->nullable();
                }
                if (!Schema::hasColumn('products', 'mrp')) {
                    $table->double('mrp')->nullable();
                }
                if (!Schema::hasColumn('products', 'max_stock_level')) {
                    $table->double('max_stock_level')->nullable();
                }
                if (!Schema::hasColumn('products', 'storage_requirements')) {
                    $table->text('storage_requirements')->nullable();
                }
                if (!Schema::hasColumn('products', 'prescription_required')) {
                    $table->boolean('prescription_required')->default(false);
                }
                if (!Schema::hasColumn('products', 'controlled_medicine')) {
                    $table->boolean('controlled_medicine')->default(false);
                }
                if (!Schema::hasColumn('products', 'rack_location')) {
                    $table->string('rack_location', 50)->nullable();
                }
                if (!Schema::hasColumn('products', 'shelf_location')) {
                    $table->string('shelf_location', 50)->nullable();
                }
            });
        }

        if (Schema::hasTable('product_batches')) {
            Schema::table('product_batches', function (Blueprint $table) {
                if (!Schema::hasColumn('product_batches', 'supplier_id')) {
                    $table->unsignedInteger('supplier_id')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'purchase_id')) {
                    $table->unsignedInteger('purchase_id')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'manufactured_date')) {
                    $table->date('manufactured_date')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'purchase_cost')) {
                    $table->double('purchase_cost')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'retail_price')) {
                    $table->double('retail_price')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'wholesale_price')) {
                    $table->double('wholesale_price')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'mrp')) {
                    $table->double('mrp')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'bonus_qty')) {
                    $table->double('bonus_qty')->default(0);
                }
                if (!Schema::hasColumn('product_batches', 'damaged_qty')) {
                    $table->double('damaged_qty')->default(0);
                }
                if (!Schema::hasColumn('product_batches', 'returned_qty')) {
                    $table->double('returned_qty')->default(0);
                }
                if (!Schema::hasColumn('product_batches', 'warehouse_id')) {
                    $table->unsignedInteger('warehouse_id')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'status')) {
                    $table->string('status', 30)->default('active');
                }
                if (!Schema::hasColumn('product_batches', 'recalled_at')) {
                    $table->timestamp('recalled_at')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'quarantined_at')) {
                    $table->timestamp('quarantined_at')->nullable();
                }
                if (!Schema::hasColumn('product_batches', 'notes')) {
                    $table->text('notes')->nullable();
                }
            });

            DB::table('product_batches')->whereNull('status')->orWhere('status', '')->update(['status' => 'active']);
        }

        if (Schema::hasTable('suppliers')) {
            Schema::table('suppliers', function (Blueprint $table) {
                if (!Schema::hasColumn('suppliers', 'license_number')) {
                    $table->string('license_number', 100)->nullable();
                }
                if (!Schema::hasColumn('suppliers', 'contact_person')) {
                    $table->string('contact_person', 100)->nullable();
                }
                if (!Schema::hasColumn('suppliers', 'supplier_type')) {
                    $table->string('supplier_type', 50)->nullable();
                }
            });
        }

        if (Schema::hasTable('customers') && !Schema::hasColumn('customers', 'patient_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->unsignedBigInteger('patient_id')->nullable();
            });
        }

        if (!Schema::hasTable('medicine_generics')) {
            Schema::create('medicine_generics', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('salt_name')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pharmaceutical_manufacturers')) {
            Schema::create('pharmaceutical_manufacturers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('country', 100)->nullable();
                $table->string('license_number', 100)->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('email')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('patients')) {
            Schema::create('patients', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone', 50)->nullable();
                $table->string('email')->nullable();
                $table->string('cnic', 20)->nullable();
                $table->text('address')->nullable();
                $table->date('date_of_birth')->nullable();
                $table->string('gender', 20)->nullable();
                $table->text('allergies')->nullable();
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('doctors')) {
            Schema::create('doctors', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('specialization', 150)->nullable();
                $table->string('registration_number', 100)->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('hospital')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('prescriptions')) {
            Schema::create('prescriptions', function (Blueprint $table) {
                $table->id();
                $table->string('prescription_number')->unique();
                $table->unsignedBigInteger('patient_id');
                $table->unsignedBigInteger('doctor_id')->nullable();
                $table->date('prescription_date');
                $table->string('file_path')->nullable();
                $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
                $table->unsignedInteger('verified_by')->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->unsignedInteger('sale_id')->nullable();
                $table->text('notes')->nullable();
                $table->unsignedInteger('created_by')->nullable();
                $table->timestamps();
                $table->foreign('patient_id')->references('id')->on('patients')->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('prescription_items')) {
            Schema::create('prescription_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('prescription_id');
                $table->unsignedInteger('product_id');
                $table->string('dosage_instructions')->nullable();
                $table->double('prescribed_qty')->nullable();
                $table->timestamps();
                $table->foreign('prescription_id')->references('id')->on('prescriptions')->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('pharmacy_settings')) {
            Schema::create('pharmacy_settings', function (Blueprint $table) {
                $table->id();
                $table->string('pharmacy_name')->nullable();
                $table->string('pharmacy_license')->nullable();
                $table->string('pharmacist_registration')->nullable();
                $table->string('timezone')->default('Asia/Karachi');
                $table->unsignedInteger('expiry_alert_days_1')->default(30);
                $table->unsignedInteger('expiry_alert_days_2')->default(60);
                $table->unsignedInteger('expiry_alert_days_3')->default(90);
                $table->boolean('enforce_fefo')->default(true);
                $table->boolean('block_expired_sales')->default(true);
                $table->boolean('legacy_stock_requires_expiry')->default(true);
                $table->text('regulatory_notes')->nullable();
                $table->timestamps();
            });

            DB::table('pharmacy_settings')->insert([
                'pharmacy_name' => 'Pharmacy',
                'timezone' => 'Asia/Karachi',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (!Schema::hasTable('medicine_recalls')) {
            Schema::create('medicine_recalls', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_batch_id');
                $table->string('reason');
                $table->unsignedInteger('initiated_by')->nullable();
                $table->timestamp('recalled_at');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('medicine_disposals')) {
            Schema::create('medicine_disposals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_batch_id');
                $table->double('quantity');
                $table->double('financial_value')->nullable();
                $table->string('method')->nullable();
                $table->unsignedInteger('approved_by')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('batch_stock_movements')) {
            Schema::create('batch_stock_movements', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('product_batch_id');
                $table->unsignedInteger('product_id');
                $table->unsignedInteger('warehouse_id')->nullable();
                $table->string('movement_type', 40);
                $table->double('quantity');
                $table->double('quantity_after')->nullable();
                $table->string('reference_type', 50)->nullable();
                $table->unsignedInteger('reference_id')->nullable();
                $table->unsignedInteger('user_id')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->index(['product_batch_id', 'created_at']);
            });
        }

        if (!Schema::hasTable('sale_batch_allocations')) {
            Schema::create('sale_batch_allocations', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('sale_id');
                $table->unsignedInteger('product_id');
                $table->unsignedBigInteger('product_batch_id');
                $table->double('quantity');
                $table->double('unit_price')->nullable();
                $table->double('batch_cost')->nullable();
                $table->timestamps();
                $table->index(['sale_id', 'product_id']);
            });
        }

        // $this->seedPharmacyPermissions();

        if (Schema::hasTable('general_settings')) {
            DB::table('general_settings')->update([
                'site_title' => 'Pharmacy Management',
                'theme' => 'pharmacy.css',
            ]);
            Cache::forget('general_setting');
        }
    }

    protected function seedPharmacyPermissions(): void
    {
        if (!Schema::hasTable('permissions')) {
            return;
        }

        $names = [
            'medicine-generics-index', 'medicine-generics-add', 'medicine-generics-edit', 'medicine-generics-delete',
            'pharma-manufacturers-index', 'pharma-manufacturers-add', 'pharma-manufacturers-edit',
            'medicine-batches-index', 'medicine-batches-edit',
            'expiry-management-index',
            'patients-index', 'patients-add', 'patients-edit',
            'doctors-index', 'doctors-add', 'doctors-edit',
            'prescriptions-index', 'prescriptions-add', 'prescriptions-edit', 'prescriptions-verify',
            'pharmacy-settings',
            'legacy-stock-reconcile',
        ];

        foreach ($names as $name) {
            $exists = DB::table('permissions')->where('name', $name)->exists();
            if (!$exists) {
                $permissionId = DB::table('permissions')->insertGetId([
                    'name' => $name,
                    'guard_name' => 'web',
                ]);
            } else {
                $permissionId = DB::table('permissions')->where('name', $name)->value('id');
            }

            foreach ([1, 2] as $roleId) {
                if (!DB::table('roles')->where('id', $roleId)->exists()) {
                    continue;
                }
                $linked = DB::table('role_has_permissions')
                    ->where('role_id', $roleId)
                    ->where('permission_id', $permissionId)
                    ->exists();
                if (!$linked) {
                    DB::table('role_has_permissions')->insert([
                        'permission_id' => $permissionId,
                        'role_id' => $roleId,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_batch_allocations');
        Schema::dropIfExists('batch_stock_movements');
        Schema::dropIfExists('medicine_disposals');
        Schema::dropIfExists('medicine_recalls');
        Schema::dropIfExists('prescription_items');
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('patients');
        Schema::dropIfExists('pharmacy_settings');
        Schema::dropIfExists('pharmaceutical_manufacturers');
        Schema::dropIfExists('medicine_generics');

        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'patient_id')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn('patient_id');
            });
        }

        $productColumns = [
            'is_medicine', 'medicine_generic_id', 'pharmaceutical_manufacturer_id', 'subcategory_id',
            'strength', 'dosage_form', 'registration_number', 'pack_size', 'sku', 'mrp', 'max_stock_level',
            'storage_requirements', 'prescription_required', 'controlled_medicine', 'rack_location', 'shelf_location',
        ];
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) use ($productColumns) {
                foreach ($productColumns as $col) {
                    if (Schema::hasColumn('products', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        $batchColumns = [
            'supplier_id', 'purchase_id', 'manufactured_date', 'purchase_cost', 'retail_price', 'wholesale_price',
            'mrp', 'bonus_qty', 'damaged_qty', 'returned_qty', 'warehouse_id', 'status', 'recalled_at', 'quarantined_at', 'notes',
        ];
        if (Schema::hasTable('product_batches')) {
            Schema::table('product_batches', function (Blueprint $table) use ($batchColumns) {
                foreach ($batchColumns as $col) {
                    if (Schema::hasColumn('product_batches', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};