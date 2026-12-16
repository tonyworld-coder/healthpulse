<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
class CreateAdmin extends Command {
 protected $signature='healthpulse:admin';
 protected $description='Interactively create a secure admin or reset an existing admin password';
 public function handle():int {
  $email=strtolower(trim($this->ask('Admin email')));$name=$this->ask('Display name','HealthPulse Admin');$password=$this->secret('Password (at least 12 characters)');
  $validator=Validator::make(compact('email','name','password'),['email'=>'required|email|max:254','name'=>'required|string|max:100','password'=>'required|string|min:12']);
  if($validator->fails()){foreach($validator->errors()->all() as $error)$this->error($error);return self::FAILURE;}
  if(User::where('email',$email)->exists()&&!$this->confirm('Account exists. Reset password and grant Admin?',false))return self::FAILURE;
  $user=User::updateOrCreate(['email'=>$email],['name'=>$name,'password'=>Hash::make($password),'email_verified_at'=>now()]);Role::findOrCreate('Admin','web');$user->assignRole('Admin');$this->info('Admin saved. Password has not been printed.');return self::SUCCESS;
 }
}
