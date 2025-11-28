<?php

namespace App\Http\Controllers;

use App\Http\Requests\PromocionRequest;
use App\Promocion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class PromocionesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware('permission:settings',[
            'only' => ['index', 'store', 'destroy']
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $flagF5 = rand();
        Session::put('flagF5', $flagF5);

        $objCom = new comunesController();
        $modals = $objCom->getModals("0",["size"=>"LARGE"]);

        $promociones = Promocion::all();
        $cantidad_promociones = count($promociones);

        return view('configuraciones.promociones.index', [
                'flagF5' => $flagF5,
                'modals' => $modals,
                'promociones' => $promociones,
                'cant_promociones' => $cantidad_promociones,
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PromocionRequest $request)
    {
        Promocion::create($request->all());

        Session::flash('message','Promoción creada.');

        return redirect()->route('promociones.index');
    }

    public function destroy(int $id)
    {
        Promocion::findOrFail($id)->delete();
        
        Session::flash('message','Promoción eliminada.');

        return redirect()->route('promociones.index');
    }
}

      