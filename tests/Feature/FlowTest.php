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
}
