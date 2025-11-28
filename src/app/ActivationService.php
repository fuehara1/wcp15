<?php

namespace App;


use Illuminate\Mail\Mailer;
use Illuminate\Mail\Message;

use App\ActivationRepository;

class ActivationService
{

    protected $mailer;

    protected $activationRepo;

    protected $resendAfter = 24;

    public function __construct(Mailer $mailer, ActivationRepository $activationRepo)
    {
        $this->mailer = $mailer;
        $this->activationRepo = $activationRepo;
    }

    public function sendActivationMail($user)
    {

        if ($user->activated || !$this->shouldSend($user)) {
            return;
        }

        $token = $this->activationRepo->createActivation($user);

       // $link = route('user.activate', $token);
        //$message = sprintf('Activate account <a href="%s">%s</a>', $link, $link);
	
		\Mail::to($user->email)->send(new EmailVerification($user));
		
    }


    public function activateUser($token)
    {
        $activation = $this->activationRepo->getActivationByToken($token);

		if(!isset($activation [0])){
			  return null;
		}
		
        if ($activation === null) {
            return null;
        }

		$user = User::find($activation[0]->user_id);
        $user->activated = true;
        $user->save();
        $this->activationRepo->deleteActivation($token);

        return $user;

    }

    public function shouldSend($user)
    {
        $activation = $this->activationRepo->getActivation($user);
        
		if($activation === null){	
			return false;
		}		
		
		if ( isset( $activation->created_at ) && (strtotime($activation->created_at) + 60 * 60 * $this->resendAfter < time())){
				return false;
		}
    }
	
	
	public function authenticated(Request $request, $user)
	{
		if (!$user->activated) {
			$this->activationService->sendActivationMail($user);
			auth()->logout();
			return back()->with('warning', 'You need to confirm your account. We have sent you an activation code, please check your email.');
		}
		return redirect()->intended($this->redirectPath());
	}
	


}