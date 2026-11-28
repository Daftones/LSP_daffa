<?php
namespace App\Http\Controllers;
use App\Models\{User,Sport,Registration,Payment,Announcement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Hash,Storage};
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class SportfestController {
 public function home(){ return view('home',['sports'=>Sport::orderBy('event_date')->get(),'announcements'=>Announcement::latest()->get()]); }
 public function register(Request $r){
  $data=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|max:190|unique:users,email','password'=>'required|string|min:8|max:72|confirmed']);
  User::create($data+['role'=>'peserta','status'=>'pending']);
  return redirect('/status')->with('success','Akun dibuat. Silakan cek status akun.');
 }
 public function status(Request $r){
  $data=$r->validate(['email'=>'required|email','password'=>'required|string']);
  $user=User::where('email',$data['email'])->where('role','peserta')->first();
  if(!$user || !Hash::check($data['password'],$user->password)) throw ValidationException::withMessages(['email'=>'Email atau kata sandi tidak sesuai.']);
  return back()->with('account_status',$user->status);
 }
 public function login(Request $r){
  $data=$r->validate(['email'=>'required|email','password'=>'required|string']);
  $user=User::where('email',$data['email'])->first();
  if(!$user || !Hash::check($data['password'],$user->password)) return back()->withInput(['email'=>$data['email']])->with('login_modal_message','Email atau password yang Anda masukkan salah.');
  if($user->status==='pending') return back()->withInput(['email'=>$data['email']])->with('login_modal_message','Akun Anda belum diterima oleh panitia.');
  if($user->status==='rejected') return back()->withInput(['email'=>$data['email']])->with('login_modal_message','Akun Anda ditolak. Hubungi panitia untuk informasi lebih lanjut.');
  Auth::login($user);
  $r->session()->regenerate(); return redirect('/dashboard');
 }
 public function logout(Request $r){ Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect('/'); }
 private function admin(){ abort_unless(Auth::user()?->role==='admin' && Auth::user()?->status==='accepted',403); }
 private function peserta(){ abort_unless(Auth::user()?->role==='peserta' && Auth::user()?->status==='accepted',403); }
 public function dashboard(){
  abort_unless(Auth::user()->status==='accepted',403);
  if(Auth::user()->role==='admin') return view('admin',['users'=>User::where('role','peserta')->latest()->get(),'registrations'=>Registration::with(['user','sport','payment'])->latest()->get(),'payments'=>Payment::with(['registration.user','registration.sport'])->latest()->get(),'announcements'=>Announcement::latest()->get()]);
  return view('participant',['sports'=>Sport::orderBy('event_date')->get(),'registrations'=>Registration::with(['sport','payment'])->where('user_id',Auth::id())->latest()->get(),'announcements'=>Announcement::latest()->get()]);
 }
 public function enroll(Sport $sport){
  $this->peserta();
  DB::transaction(function() use($sport){
   $s=Sport::lockForUpdate()->findOrFail($sport->id);
   if($s->event_date->lt(today())) throw ValidationException::withMessages(['sport'=>'Lomba sudah berlalu.']);
   if(Registration::where('user_id',Auth::id())->where('sport_id',$s->id)->exists()) throw ValidationException::withMessages(['sport'=>'Anda sudah mendaftar lomba ini.']);
   if($s->registrations()->whereIn('status',['pending','accepted'])->count()>=$s->quota) throw ValidationException::withMessages(['sport'=>'Kuota lomba penuh.']);
   Registration::create(['user_id'=>Auth::id(),'sport_id'=>$s->id,'status'=>'pending','fee'=>$s->fee]);
  },3); return back()->with('success','Pendaftaran lomba dikirim.');
 }
 public function pay(Request $r, Registration $registration){
  $this->peserta(); abort_unless($registration->user_id===Auth::id(),403);
  $r->validate(['proof'=>'required|file|mimes:jpg,jpeg,png,pdf|max:2048','amount'=>'required|integer|min:0']);
  DB::transaction(function() use($r,$registration){
   $reg=Registration::lockForUpdate()->findOrFail($registration->id);
   $old=$reg->payment()->first();
   if($reg->status!=='accepted' || ($old && $old->status!=='rejected')) throw ValidationException::withMessages(['proof'=>'Pembayaran belum dapat dikirim atau sudah diproses.']);
   if((int)$r->amount!==(int)$reg->fee) throw ValidationException::withMessages(['amount'=>'Nominal harus sama dengan biaya lomba.']);
   $path=$r->file('proof')->store('proofs','local');
   if(!$path) throw new \RuntimeException('Gagal menyimpan bukti pembayaran.');
   try { $reg->payment()->updateOrCreate([],['amount'=>$reg->fee,'proof'=>$path,'status'=>'pending']); }
   catch(\Throwable $e){ Storage::disk('local')->delete($path); throw $e; }
  },1); return back()->with('success','Bukti pembayaran dikirim.');
 }
 public function verifyUser(Request $r,User $user){
  $this->admin(); abort_unless($user->role==='peserta',403); $data=$r->validate(['status'=>['required',Rule::in(['accepted','rejected'])]]);
  $changed=User::whereKey($user->id)->where('status','pending')->update($data); if(!$changed) abort(409,'Akun telah diverifikasi.'); return back()->with('success','Status akun diperbarui.');
 }
 public function verifyRegistration(Request $r,Registration $registration){
  $this->admin(); $data=$r->validate(['status'=>['required',Rule::in(['accepted','rejected'])]]);
  $changed=Registration::whereKey($registration->id)->where('status','pending')->update($data); if(!$changed) abort(409,'Pendaftaran telah diverifikasi.'); return back()->with('success','Status lomba diperbarui.');
 }
 public function verifyPayment(Request $r,Payment $payment){
  $this->admin(); $data=$r->validate(['status'=>['required',Rule::in(['accepted','rejected'])]]);
  $changed=Payment::whereKey($payment->id)->where('status','pending')->update($data); if(!$changed) abort(409,'Pembayaran telah diverifikasi.'); return back()->with('success','Status pembayaran diperbarui.');
 }
 public function proof(Payment $payment){ $this->admin(); abort_unless(Storage::disk('local')->exists($payment->proof),404); return Storage::disk('local')->download($payment->proof); }
 public function announcement(Request $r,?Announcement $announcement=null){
  $this->admin(); $data=$r->validate(['title'=>'required|string|max:190','body'=>'required|string|max:10000']);
  if($announcement && $announcement->exists) $announcement->update($data); else Announcement::create($data);
  return back()->with('success','Pengumuman disimpan.');
 }
 public function deleteAnnouncement(Announcement $announcement){ $this->admin(); $announcement->delete(); return back()->with('success','Pengumuman dihapus.'); }
 public function health(){
  $this->admin(); try{ DB::select('SELECT 1'); $ok=is_writable(storage_path('app/private')); $free=disk_free_space(storage_path()); $ok=$ok && $free!==false && $free>104857600; return response()->json(['ok'=>$ok,'free_mb'=>$free===false?null:round($free/1048576),'memory_mb'=>round(memory_get_usage(true)/1048576,2)],$ok?200:503); }
  catch(\Throwable $e){ report($e); return response()->json(['ok'=>false],503); }
 }
}
