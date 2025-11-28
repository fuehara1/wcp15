<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminFranquiciasController extends Controller
{
    public function index()
    {
    }

    public function obtenerFranquicias(Request $request)
    {

        $userController = new \App\Http\Controllers\UserController();    

        if (!$userController->loginCheck()) {
            return redirect('/logout');
        }

        $qsql = "exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS]";
        $results = DB::select($qsql);

        $chatbot = ParametroController::getParametro('CHATBOT_VISIBLE');

        return view('mcr/admin_franquicias', [
            'chatbot' => $chatbot,
            'request' => $request,
            'franquicias' => $results,
        ]);
    }

    public function guardarFranquicia(Request $request)
{
    $usu_id = Auth::user()->id;	
    $objCom = new comunesController();	
    $idUser = $request->input('usuario');
    $franquiciasSeleccionadas = $request->input('franquicias', []);
    
    $franquiciasDisponibles = $this->obtenerFranquicia();

    $franquiciasValidas = array_intersect($franquiciasSeleccionadas, $franquiciasDisponibles);

    $franquiciasRegistradas = DB::select('EXEC dbo.[WEB_FRANQUICIAS_USER_REGISTRADOS] ?', [$idUser]);
    $franquiciasRegistradasIds = array_column($franquiciasRegistradas, 'id_franquicia');

    try {
        $franquiciasADesmarcar = array_diff($franquiciasRegistradasIds, $franquiciasValidas);
        $franquiciasAMarcar = array_diff($franquiciasValidas, $franquiciasRegistradasIds);

        $msg = '';
        if (!empty($franquiciasADesmarcar)) {
            $franquiciasADesmarcarStr = implode(',', $franquiciasADesmarcar);
            DB::statement('EXEC dbo.[WEB_FRANQUICIAS_USER_DELETE] ?, ?', [$idUser, $franquiciasADesmarcarStr]);
            $msg .= 'Se admitieron las siguientes franquicias: ' . $franquiciasADesmarcarStr . '. ';
        }
        
        if (!empty($franquiciasAMarcar)) {
            foreach ($franquiciasAMarcar as $idFranquicia) {
                DB::statement('EXEC dbo.[WEB_FRANQUICIAS_USER_INSERT] ?, ?', [$idUser, $idFranquicia]);
            }
            $franquiciasAMarcarStr = implode(',', $franquiciasAMarcar);
            $msg .= 'Se excluyeron las siguientes franquicias: ' . $franquiciasAMarcarStr . '. ';
        }

        $objCom->auditar($request, $usu_id, "guardarFranquicia", "AdminFranquiciasController\\guardarFranquicia",
            '{"user_id":"'.$idUser.'","msg":"'.$msg.'"}');

            return redirect()->route('admin.franquicias')->with('success', 'Guardado con éxito.');
    } catch (\Exception $e) {
        $objCom->auditar($request, $usu_id, "guardarFranquicia", "AdminFranquiciasController\\guardarFranquicia",
            '{"user_id":"'.$idUser.'","accion":"Error","msg":"Error al guardar los datos: '.$e->getMessage().'"}');
            return redirect()->route('admin.franquicias')->with('error', 'Error al guardar los datos.');

    }
}

    public function obtenerFranquicia()
    {
        $resultados = DB::select('exec dbo.[WEB_FRANQUICIAS_RECUPERAR_SERVICIOS]');

        $franquicias = [];
        foreach ($resultados as $resultado) {
            $franquicias[] = $resultado->id;
        }

        return $franquicias;
    }

    public function buscarUsuarios(Request $request)
{
    $query = $request->input('query', '');

    if ($query) {
        $usuarios = DB::select('EXEC dbo.[WEB_GET_USERS_FRANQUICIADOS] ?', [$query]);

        if (!empty($usuarios)) {
            $usuario = $usuarios[0];

            // Obtener las franquicias registradas para el usuario
            $franquiciasRegistradas = DB::select('EXEC dbo.[WEB_FRANQUICIAS_USER_REGISTRADOS] ?', [$usuario->id]);
            $franquiciasRegistradasIds = array_column($franquiciasRegistradas, 'id_franquicia');
            
            return response()->json([
                'status' => 'success',
                'usuario' => $usuario,
                'franquicias' => $franquiciasRegistradasIds
            ]);
        }
    }

    return response()->json([
        'status' => 'error',
        'message' => 'No se encontró ningún usuario con ese número de cliente.'
    ]);
}

}
