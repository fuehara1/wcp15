<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminCuitController extends Controller
{
    public function obtenerCUIT()
    {
        $userController = new \App\Http\Controllers\UserController();    

        if (!$userController->loginCheck()) {
            return redirect('/logout');
        }

        $qsql = "exec dbo.[WEB_ADMIN_CUIT]";
        $results = DB::select($qsql);
        return view('mcr/admin_cuit', [
            'CUITS' => $results,
        ]);
    }

    public function AgregarCUIT(request $request){
        $usu_id = Auth::user()->id;
        $objCom = new comunesController();		
        $cuit = $request->input('cuit');

        if (!preg_match('/^\d{11}$/', $cuit)) {
            return redirect()->route('admin.cuit')->with('error', 'El CUIT debe tener 11 d&iacute;gitos.');
        }
    
        try {
            DB::statement('EXEC dbo.[WEB_ADMIN_CUIT_INSERT] ?', [$cuit]);
            // $objCom->auditar($request, $usu_id, "AgregarCUIT", "AdminCuitController\\AgregarCUIT",
            // '{"user_id":"'.$usu_id.'","msg":"CUIT agregado con éxito."}');

            return redirect()->route('admin.cuit')->with('success', 'CUIT agregado con &eacute;xito.');
        } catch (\Exception $e) {
            // $objCom->auditar($request, $usu_id, "AgregarCUIT", "AdminCuitController\\AgregarCUIT",
            // '{"user_id":"'.$usu_id.'","msg":"Error al agregar CUIT: ' . $e->getMessage().'"}');

            return redirect()->route('admin.cuit')->with('error', 'Error al agregar CUIT: ' . $e->getMessage());
        }
    }

    public function borrarCUIT(request $request){
        $usu_id = Auth::user()->id;
        $objCom = new comunesController();
        $cuit = $request->input('cuit');

        try {
            DB::statement('EXEC dbo.[WEB_ADMIN_CUIT_DELETE] ?', [$cuit]);
            // $objCom->auditar($request, $usu_id, "borrarCUIT", "AdminCuitController\\borrarCUIT",
            // '{"user_id":"'.$usu_id.'","msg":"CUIT borrado con éxito."}');

            return redirect()->route('admin.cuit')->with('success', 'CUIT eliminado con &eacute;xito.');
        } catch (\Exception $e) {
            // $objCom->auditar($request, $usu_id, "borrarCUIT", "AdminCuitController\\borrarCUIT",
            // '{"user_id":"'.$usu_id.'","msg":"Error al borrar CUIT: ' . $e->getMessage().'"}');

            return redirect()->route('admin.cuit')->with('error', 'Error al eliminar CUIT: ' . $e->getMessage());
        }
    }
}
