<?php
namespace Tests\Feature;
use App\Models\{User,Sport,Registration,Payment,Announcement};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class FlowTest extends TestCase {
 use RefreshDatabase;
 public function test_login_reports_credentials_and_account_status(): void {
  $this->get('/login')->assertDontSee('role="alertdialog"',false);
  $this->from('/login')->followingRedirects()->post('/login',['email'=>'unknown@example.test','password'=>'incorrect'])
   ->assertOk()->assertSee('Email atau password yang Anda masukkan salah.')->assertSee('role="alertdialog"',false)
   ->assertDontSee('Periksa kembali informasi berikut:');
  $this->assertGuest();

  $pending=User::create(['name'=>'Pending','email'=>'pending@example.test','password'=>'password123','role'=>'peserta','status'=>'pending']);
  $this->post('/login',['email'=>$pending->email,'password'=>'password123'])->assertSessionHas('login_modal_message','Akun Anda belum diterima oleh panitia.');
  $this->assertGuest();

  $rejected=User::create(['name'=>'Rejected','email'=>'rejected@example.test','password'=>'password123','role'=>'peserta','status'=>'rejected']);
  $this->post('/login',['email'=>$rejected->email,'password'=>'password123'])->assertSessionHas('login_modal_message','Akun Anda ditolak. Hubungi panitia untuk informasi lebih lanjut.');
  $this->assertGuest();

  $accepted=User::create(['name'=>'Accepted','email'=>'accepted@example.test','password'=>'password123','role'=>'peserta','status'=>'accepted']);
  $this->post('/login',['email'=>$accepted->email,'password'=>'password123'])->assertRedirect('/dashboard');
  $this->assertAuthenticatedAs($accepted);
 }
 public function test_registration_verification_and_payment(): void {
  $admin=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'password123','role'=>'admin','status'=>'accepted']);
  $sport=Sport::create(['name'=>'Futsal','description'=>'Demo','fee'=>50000,'quota'=>1,'event_date'=>now()->addDay()->toDateString()]);
  $this->post('/register',['name'=>'Peserta','email'=>'peserta@example.test','password'=>'password123','password_confirmation'=>'password123'])->assertRedirect('/status');
  $user=User::where('email','peserta@example.test')->firstOrFail();
  $this->post('/login',['email'=>$user->email,'password'=>'password123'])->assertSessionHas('login_modal_message','Akun Anda belum diterima oleh panitia.');
  $this->actingAs($admin)->post('/admin/users/'.$user->id,['status'=>'accepted'])->assertSessionHas('success');
  $this->actingAs($user->fresh())->post('/sports/'.$sport->id.'/register')->assertSessionHas('success');
  $reg=Registration::firstOrFail();
  $this->post('/sports/'.$sport->id.'/register')->assertSessionHasErrors('sport');
  $this->post('/admin/registrations/'.$reg->id,['status'=>'accepted'])->assertForbidden();
  $this->actingAs($admin)->post('/admin/registrations/'.$reg->id,['status'=>'accepted'])->assertSessionHas('success');
  Storage::fake('local');
  $file=UploadedFile::fake()->create('bukti.pdf',20,'application/pdf');
  $this->actingAs($user->fresh())->post('/registrations/'.$reg->id.'/pay',['amount'=>50000,'proof'=>$file])->assertSessionHas('success');
  $payment=Payment::firstOrFail();
  Storage::disk('local')->assertExists($payment->proof);
  $this->actingAs($admin)->post('/admin/payments/'.$payment->id,['status'=>'accepted'])->assertSessionHas('success');
  $this->assertDatabaseHas('payments',['id'=>$payment->id,'status'=>'accepted']);
 }
 public function test_announcement_crud(): void {
  $admin=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'password123','role'=>'admin','status'=>'accepted']);
  $this->actingAs($admin)->post('/admin/announcements',['title'=>'Info','body'=>'Isi'])->assertSessionHas('success');
  $a=Announcement::firstOrFail();
  $this->put('/admin/announcements/'.$a->id,['title'=>'Info baru','body'=>'Isi'])->assertSessionHas('success');
  $this->assertDatabaseHas('announcements',['id'=>$a->id,'title'=>'Info baru']);
  $this->delete('/admin/announcements/'.$a->id)->assertSessionHas('success');
  $this->assertDatabaseMissing('announcements',['id'=>$a->id]);
 }

 public function test_announcement_posters_are_uploaded_replaced_and_deleted(): void {
  $admin=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'password123','role'=>'admin','status'=>'accepted']);
  Storage::fake('public');
  $poster=$this->uploadedPng('poster.png');
  $response=$this->actingAs($admin)->post('/admin/announcements',[
   'title'=>'Turnamen dimulai',
   'content'=>'Informasi jadwal pertandingan.',
   'poster'=>$poster,
  ],['Accept'=>'application/json'])->assertCreated();
  $response->assertJsonPath('title','Turnamen dimulai')
   ->assertJsonPath('content','Informasi jadwal pertandingan.')
   ->assertJsonPath('poster_path',Announcement::firstOrFail()->poster_path)
   ->assertJsonPath('poster_url',Storage::disk('public')->url(Announcement::firstOrFail()->poster_path));

  $announcement=Announcement::firstOrFail();
  $originalPath=$announcement->poster_path;
  $posterUrl=Storage::disk('public')->url($originalPath);
  Storage::disk('public')->assertExists($originalPath);
  $this->assertSame($posterUrl,$announcement->poster_url);
  $this->assertDatabaseHas('announcements',['id'=>$announcement->id,'poster_path'=>$originalPath]);
  $this->get('/dashboard')->assertOk()->assertSee('data-announcement-edit',false)
   ->assertSee('data-announcement-delete-open',false)->assertSee('data-announcement-delete-dialog',false)
   ->assertSee('data-announcement-count',false)->assertSee($posterUrl,false);
  $this->get('/')->assertOk()->assertSee($posterUrl,false);
  $this->get('/')->assertOk()->assertSee($posterUrl,false);

  $this->put('/admin/announcements/'.$announcement->id,['title'=>'Jadwal diperbarui','body'=>'Isi tetap.'])
   ->assertSessionHas('success');
  $this->assertSame($originalPath,$announcement->fresh()->poster_path);
  Storage::disk('public')->assertExists($originalPath);

  $this->put('/admin/announcements/'.$announcement->id,[
   'title'=>'Jadwal diperbarui',
   'body'=>'Isi tetap.',
   'poster'=>$this->uploadedPng('poster-baru.png'),
  ])->assertSessionHas('success');
  $replacementPath=$announcement->fresh()->poster_path;
  $this->assertNotSame($originalPath,$replacementPath);
  Storage::disk('public')->assertMissing($originalPath);
  Storage::disk('public')->assertExists($replacementPath);

  $this->delete('/admin/announcements/'.$announcement->id)->assertSessionHas('success');
  Storage::disk('public')->assertMissing($replacementPath);
  $this->assertDatabaseMissing('announcements',['id'=>$announcement->id]);
 }

 public function test_announcement_poster_rejects_unsupported_and_oversized_files(): void {
  $admin=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'password123','role'=>'admin','status'=>'accepted']);
  $participant=User::create(['name'=>'Participant','email'=>'participant@example.test','password'=>'password123','role'=>'peserta','status'=>'accepted']);
  Storage::fake('public');
  $this->actingAs($participant)->post('/admin/announcements',[
   'title'=>'Unauthorized poster',
   'body'=>'This should be forbidden.',
   'poster'=>$this->uploadedPng('poster.png'),
  ])->assertForbidden();
  Storage::disk('public')->assertDirectoryEmpty('announcements');

  $this->actingAs($admin)->post('/admin/announcements',[
   'title'=>'Invalid poster',
   'body'=>'This should be rejected.',
   'poster'=>UploadedFile::fake()->create('poster.txt',10,'text/plain'),
  ])->assertSessionHasErrors('poster');
  $this->assertDatabaseCount('announcements',0);
  Storage::disk('public')->assertDirectoryEmpty('announcements');

  $this->post('/admin/announcements',[
   'title'=>'Oversized poster',
   'body'=>'This should be rejected.',
   'poster'=>$this->uploadedPng('poster.png',5*1024*1024+1),
  ])->assertSessionHasErrors('poster');
  $this->assertDatabaseCount('announcements',0);
  Storage::disk('public')->assertDirectoryEmpty('announcements');
 }

 public function test_failed_announcement_save_cleans_the_uploaded_poster(): void {
  $admin=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'password123','role'=>'admin','status'=>'accepted']);
  Storage::fake('public');
  Announcement::creating(function(){ throw new \RuntimeException('Simulated database save failure.'); });

  $this->actingAs($admin)->from('/dashboard')->post('/admin/announcements',[
   'title'=>'Tidak tersimpan',
   'body'=>'Simpan gagal.',
   'poster'=>$this->uploadedPng('poster.png'),
  ])->assertRedirect('/dashboard')->assertSessionHasErrors('announcement')->assertSessionMissing('success');
  Storage::disk('public')->assertDirectoryEmpty('announcements');
  $this->assertDatabaseCount('announcements',0);
 }

 public function test_announcement_delete_json_response_confirms_removal(): void {
  $admin=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'password123','role'=>'admin','status'=>'accepted']);
  Storage::fake('public');
  $posterPath=$this->uploadedPng('poster.png')->store('announcements','public');
  $announcement=Announcement::create(['title'=>'Remove me','body'=>'Delete test.','poster_path'=>$posterPath]);

  $this->actingAs($admin)->deleteJson('/admin/announcements/'.$announcement->id)
   ->assertOk()->assertJson(['deleted'=>true,'id'=>$announcement->id,'message'=>'Announcement deleted successfully.']);
  $this->assertDatabaseMissing('announcements',['id'=>$announcement->id]);
  Storage::disk('public')->assertMissing($posterPath);
 }

 public function test_failed_announcement_delete_returns_error_and_keeps_record(): void {
  $admin=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'password123','role'=>'admin','status'=>'accepted']);
  $announcement=Announcement::create(['title'=>'Keep me','body'=>'Delete should fail.']);
  Announcement::deleting(function(){ return false; });

  $this->actingAs($admin)->deleteJson('/admin/announcements/'.$announcement->id)->assertServerError();
  $this->assertDatabaseHas('announcements',['id'=>$announcement->id,'title'=>'Keep me']);
 }

 private function uploadedPng(string $name,int $padding=0): UploadedFile {
  $image=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZcAAAAASUVORK5CYII=',true);
  $this->assertNotFalse($image);
  return UploadedFile::fake()->createWithContent($name,$image.str_repeat('0',$padding));
 }
}
