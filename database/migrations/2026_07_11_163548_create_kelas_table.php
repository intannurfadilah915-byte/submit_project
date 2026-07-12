public function up(): void {
    Schema::create('kelas', function (Blueprint $table) {
        $table->id();
        $table->string('nama_kelas');
        $table->string('kode_kelas')->unique();
        $table->foreignId('user_id')->constrained('users'); // ID Guru
        $table->timestamps();
    });
}