public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        if (!Schema::hasColumn('users', 'username')) {
            $table->string('username')->unique()->after('id');
        }
        if (!Schema::hasColumn('users', 'role')) {
            $table->enum('role', ['admin', 'user'])->default('user')->after('password');
        }
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['username', 'role']);
    });
}
