<?php
namespace App;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CustomLogger
{


    public static function logError($id, $message)
    {
        $time = Carbon::now()->toDateTimeString();
        
        $trace = debug_backtrace();
        $fileName = isset($trace[0]['file']) ? $trace[0]['file'] : 'unknown file';
        $lineNumber = isset($trace[0]['line']) ? $trace[0]['line'] : 'unknown line';
        $functionName = isset($trace[1]['function']) ? $trace[1]['function'] : 'unknown function';

        $details = "$functionName|$lineNumber";

        $user = Auth::user();
        $userInfo = $user ? "{$user->email} {$user->id}" : 'usuario no autenticado';
        
        $logMessage = "$time|$id|$fileName|$message|$details|$userInfo";
        
        Storage::disk('local')->append('archivoLogs.txt', $logMessage);
    }

    public static function logErrorWs($id, $message){
        $time = Carbon::now()->toDateTimeString();
        
        $trace = debug_backtrace();
        $fileName = isset($trace[0]['file']) ? $trace[0]['file'] : 'unknown file';
        $lineNumber = isset($trace[0]['line']) ? $trace[0]['line'] : 'unknown line';
        $functionName = isset($trace[1]['function']) ? $trace[1]['function'] : 'unknown function';

        $details = "$functionName|$lineNumber";

        $user = Auth::user();
        $userInfo = $user ? "{$user->email} {$user->id}" : 'usuario no autenticado';
        
        $logMessage = "$time|$id|$fileName|$message|$details|$userInfo";
        
        Storage::disk('local')->append('archivoLogsWS.txt', $logMessage);
    }
}