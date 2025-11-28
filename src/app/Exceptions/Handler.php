<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

use App\User;
use Illuminate\Support\Facades\DB;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that should not be reported.
     *
     * @var array
     */
    protected $dontReport = [
        \Illuminate\Auth\AuthenticationException::class,
        \Illuminate\Auth\Access\AuthorizationException::class,
        \Symfony\Component\HttpKernel\Exception\HttpException::class,
        \Illuminate\Database\Eloquent\ModelNotFoundException::class,
        \Illuminate\Session\TokenMismatchException::class,
        \Illuminate\Validation\ValidationException::class,
    ];

    /**
     * Report or log an exception.
     *
     * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function report(Exception $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Exception  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Exception $exception)
    {
				
	
				
		if ($exception instanceof TokenMismatchException) {
		
			$uid = \Cookie::get('_uid');

			if(isset($uid)){

				DB::table('users')
					->where('id', $uid )
					->update(['last_login' => false]);	
			}
		
			///expired
            // return redirect(route('session-expirada'));
			//return redirect()->guest(route('/sesion-expirada'));
			return redirect('/sesion-expirada');

    	
		}
		
		//Si esta en modo debug, muestra el error sino muestra un mensaje customizado
		if(env('APP_DEBUG')){
            return parent::render($request, $exception);
        }else{
            return redirect('/error');
        }   
		
    	
    }

    /**
     * Convert an authentication exception into an unauthenticated response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Auth\AuthenticationException  $exception
     * @return \Illuminate\Http\Response
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }
			
		$uid = \Cookie::get('_uid');

		if(isset($uid)){	
			DB::table('users')
					->where('id', $uid )
					->update(['last_login' => false]);
		}

		//return redirect()->guest(route('/sesion-expirada'));
		return redirect('/sesion-expirada');
        //return redirect()->guest(route('login'));
    }
	
	
	
	
}
