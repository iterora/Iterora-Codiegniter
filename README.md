## Security

security dibuat menggunakan library Symfony security core. Istilah yang harus dipahami:
1. UserProvider : darimana data user dapat diambil (database, LDAP, memory).
2. UserInterface : representasi user agar bisa symfony gunakan, kita akan sering menggunakan ini.
3. PasswordHasher : class management password encrypt dan decrypt (default bcrypt)
4. SecurityConfigurationResolver : bertugas menyediakan bahan baku (object) dari security config.
5. TokenStorage : tempat penyimpanan token, pada Symfony mereka gunakan serializer dan di hash, tetapi kita tidak untuk mempermudah.
6. Token : representasi data user yang akan disimpan (session/jwt).
7. Voter : symfony memiliki berbagai voter yang digunakan menyimpan data authorization yang kita gunakan.
8. AccessDecisionManager : yang bertindak menganalisa apakah user memiliki authorization sesuai voter yang ada.

mendapatkan current user :
`currentUser()`
Jangan lupa gunakan helper=['auth'] agar dapat dikenali.

Routes filter bisa anda tambahkan dengan konfigurasi path dari Filters.php pada config
public array $filters = [
    "nama_filter"=>"before"=>['api/*']
];
