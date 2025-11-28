<?php
namespace App;

use Illuminate\Database\Eloquent\Model;

use App\UserActivations;


class ActivationRepository  extends Model
{

   // protected $db;

    protected $table = 'user_activations';

    public function __construct()
    {
       // $this->db = $db;
    }

    protected function getToken()
    {
        return hash_hmac('sha256', str_random(40), config('app.key'));
    }

    public function createActivation($user)
    {

        $activation = $this->getActivation($user);
		
        if (!isset($activation->token)) {
            return $this->createToken($user);
        }
        
		return $this->regenerateToken($user);
	
    }

    private function regenerateToken($user)
    {

        $token = $this->getToken();

		$activation = \App\UserActivations::with('user_id')->get()->find($user->id);
		$activation->token = $token;
		$activation->save();
		
        return $token;
    }

    private function createToken($user)
    {
        $token = $this->getToken();
		
		$activation = new \App\UserActivations;
		$activation->user_id = $user->id;	
		$activation->token = $token;
		$activation->created_at = new \DateTime();		
		$activation->save();
		
        return $token;
    }

    public function getActivation($user)
    {
		
		return  UserActivations::where([['user_id','=', $user->id]] )->get();

    }


    public function getActivationByToken($token)
    {
		return UserActivations::where([['token','=', $token]] )->get();

    }

    public function deleteActivation($token)
    {	
		 UserActivations::where([['token','=', $token]] )->delete();
    }

}