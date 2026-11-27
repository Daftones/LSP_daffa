<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{User,Sport,Announcement};
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $password=env('ADMIN_PASSWORD');
  if (!is_string($password) || strlen($password)<12) throw new \RuntimeException('Isi ADMIN_PASSWORD minimal 12 karakter di .env');
  User::firstOrCreate(['email'=>env('ADMIN_EMAIL','admin@sportfest.test')],['name'=>'Administrator','password'=>$password,'role'=>'admin','status'=>'accepted']);
  foreach([['Futsal',150000,16],['Badminton',50000,32],['Basket 3x3',100000,12]] as [$name,$fee,$quota]) Sport::firstOrCreate(['name'=>$name],['description'=>'Kategori lomba '.$name.' SportFest.','fee'=>$fee,'quota'=>$quota,'event_date'=>now()->addDays(30)->toDateString()]);
  Announcement::firstOrCreate(['title'=>'Selamat datang di SportFest'],['body'=>'Daftarkan akun, tunggu verifikasi panitia, lalu pilih lomba. Informasi rekening pembayaran resmi akan diumumkan panitia.']);
 }
}
