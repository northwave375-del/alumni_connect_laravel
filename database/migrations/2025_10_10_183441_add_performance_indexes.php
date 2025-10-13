<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Check if an index exists on a table
     */
    private function indexExists(string $table, string $indexName): bool
    {
        try {
            $indexes = \DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
            return count($indexes) > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes for better query performance
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'role') && !$this->indexExists('users', 'users_role_index')) {
                    $table->index(['role']);
                }
                if (Schema::hasColumn('users', 'name') && !$this->indexExists('users', 'users_name_index')) {
                    $table->index(['name']);
                }
                if (Schema::hasColumn('users', 'email') && !$this->indexExists('users', 'users_email_index')) {
                    $table->index(['email']);
                }
                if (Schema::hasColumn('users', 'nim') && !$this->indexExists('users', 'users_nim_index')) {
                    $table->index(['nim']);
                }
                if (Schema::hasColumn('users', 'created_at') && !$this->indexExists('users', 'users_created_at_index')) {
                    $table->index(['created_at']);
                }
            });
        }

        if (Schema::hasTable('alumni_payments')) {
            Schema::table('alumni_payments', function (Blueprint $table) {
                if (Schema::hasColumn('alumni_payments', 'status') && !$this->indexExists('alumni_payments', 'alumni_payments_status_index')) {
                    $table->index(['status']);
                }
                if (Schema::hasColumn('alumni_payments', 'payment_type') && !$this->indexExists('alumni_payments', 'alumni_payments_payment_type_index')) {
                    $table->index(['payment_type']);
                }
                if (Schema::hasColumn('alumni_payments', 'alumni_id') && !$this->indexExists('alumni_payments', 'alumni_payments_alumni_id_index')) {
                    $table->index(['alumni_id']);
                }
                if (Schema::hasColumn('alumni_payments', 'payment_date') && !$this->indexExists('alumni_payments', 'alumni_payments_payment_date_index')) {
                    $table->index(['payment_date']);
                }
                if (Schema::hasColumn('alumni_payments', 'due_date') && !$this->indexExists('alumni_payments', 'alumni_payments_due_date_index')) {
                    $table->index(['due_date']);
                }
                if (Schema::hasColumn('alumni_payments', 'created_at') && !$this->indexExists('alumni_payments', 'alumni_payments_created_at_index')) {
                    $table->index(['created_at']);
                }
                if (Schema::hasColumn('alumni_payments', 'status') && Schema::hasColumn('alumni_payments', 'payment_date') && !$this->indexExists('alumni_payments', 'alumni_payments_status_payment_date_index')) {
                    $table->index(['status', 'payment_date']);
                }
                if (Schema::hasColumn('alumni_payments', 'alumni_id') && Schema::hasColumn('alumni_payments', 'status') && !$this->indexExists('alumni_payments', 'alumni_payments_alumni_id_status_index')) {
                    $table->index(['alumni_id', 'status']);
                }
            });
        }

        if (Schema::hasTable('alumni_profiles')) {
            Schema::table('alumni_profiles', function (Blueprint $table) {
                if (Schema::hasColumn('alumni_profiles', 'status_alumni') && !$this->indexExists('alumni_profiles', 'alumni_profiles_status_alumni_index')) {
                    $table->index(['status_alumni']);
                }
                if (Schema::hasColumn('alumni_profiles', 'status_verifikasi') && !$this->indexExists('alumni_profiles', 'alumni_profiles_status_verifikasi_index')) {
                    $table->index(['status_verifikasi']);
                }
                if (Schema::hasColumn('alumni_profiles', 'user_id') && !$this->indexExists('alumni_profiles', 'alumni_profiles_user_id_index')) {
                    $table->index(['user_id']);
                }
            });
        }

        // Skip tables that might not exist
        if (Schema::hasTable('lowongan_kerjas')) {
            Schema::table('lowongan_kerjas', function (Blueprint $table) {
                if (Schema::hasColumn('lowongan_kerjas', 'status') && !$this->indexExists('lowongan_kerjas', 'lowongan_kerjas_status_index')) {
                    $table->index(['status']);
                }
                if (Schema::hasColumn('lowongan_kerjas', 'created_at') && !$this->indexExists('lowongan_kerjas', 'lowongan_kerjas_created_at_index')) {
                    $table->index(['created_at']);
                }
            });
        }

        if (Schema::hasTable('forum_topics')) {
            Schema::table('forum_topics', function (Blueprint $table) {
                if (Schema::hasColumn('forum_topics', 'status') && !$this->indexExists('forum_topics', 'forum_topics_status_index')) {
                    $table->index(['status']);
                }
                if (Schema::hasColumn('forum_topics', 'created_at') && !$this->indexExists('forum_topics', 'forum_topics_created_at_index')) {
                    $table->index(['created_at']);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if ($this->indexExists('users', 'users_role_index')) {
                    $table->dropIndex(['role']);
                }
                if ($this->indexExists('users', 'users_name_index')) {
                    $table->dropIndex(['name']);
                }
                if ($this->indexExists('users', 'users_email_index')) {
                    $table->dropIndex(['email']);
                }
                if ($this->indexExists('users', 'users_nim_index')) {
                    $table->dropIndex(['nim']);
                }
                if ($this->indexExists('users', 'users_created_at_index')) {
                    $table->dropIndex(['created_at']);
                }
            });
        }

        if (Schema::hasTable('alumni_payments')) {
            Schema::table('alumni_payments', function (Blueprint $table) {
                if ($this->indexExists('alumni_payments', 'alumni_payments_status_index')) {
                    $table->dropIndex(['status']);
                }
                if ($this->indexExists('alumni_payments', 'alumni_payments_payment_type_index')) {
                    $table->dropIndex(['payment_type']);
                }
                if ($this->indexExists('alumni_payments', 'alumni_payments_alumni_id_index')) {
                    $table->dropIndex(['alumni_id']);
                }
                if ($this->indexExists('alumni_payments', 'alumni_payments_payment_date_index')) {
                    $table->dropIndex(['payment_date']);
                }
                if ($this->indexExists('alumni_payments', 'alumni_payments_due_date_index')) {
                    $table->dropIndex(['due_date']);
                }
                if ($this->indexExists('alumni_payments', 'alumni_payments_created_at_index')) {
                    $table->dropIndex(['created_at']);
                }
                if ($this->indexExists('alumni_payments', 'alumni_payments_status_payment_date_index')) {
                    $table->dropIndex(['status', 'payment_date']);
                }
                if ($this->indexExists('alumni_payments', 'alumni_payments_alumni_id_status_index')) {
                    $table->dropIndex(['alumni_id', 'status']);
                }
            });
        }

        if (Schema::hasTable('alumni_profiles')) {
            Schema::table('alumni_profiles', function (Blueprint $table) {
                if ($this->indexExists('alumni_profiles', 'alumni_profiles_status_alumni_index')) {
                    $table->dropIndex(['status_alumni']);
                }
                if ($this->indexExists('alumni_profiles', 'alumni_profiles_status_verifikasi_index')) {
                    $table->dropIndex(['status_verifikasi']);
                }
                if ($this->indexExists('alumni_profiles', 'alumni_profiles_user_id_index')) {
                    $table->dropIndex(['user_id']);
                }
            });
        }

        if (Schema::hasTable('lowongan_kerjas')) {
            Schema::table('lowongan_kerjas', function (Blueprint $table) {
                if ($this->indexExists('lowongan_kerjas', 'lowongan_kerjas_status_index')) {
                    $table->dropIndex(['status']);
                }
                if ($this->indexExists('lowongan_kerjas', 'lowongan_kerjas_created_at_index')) {
                    $table->dropIndex(['created_at']);
                }
            });
        }

        if (Schema::hasTable('forum_topics')) {
            Schema::table('forum_topics', function (Blueprint $table) {
                if ($this->indexExists('forum_topics', 'forum_topics_status_index')) {
                    $table->dropIndex(['status']);
                }
                if ($this->indexExists('forum_topics', 'forum_topics_created_at_index')) {
                    $table->dropIndex(['created_at']);
                }
            });
        }
    }
};
