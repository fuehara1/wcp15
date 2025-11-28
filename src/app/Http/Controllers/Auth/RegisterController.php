<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\UserActivations;
use App\RoleUser;
use App\Http\Controllers\comunesController;
use App\Http\Controllers\SuiteApiController;
use mysql_xdevapi\Exception;
use Zizaco\Entrust\EntrustFacade as Entrust;
use App\Models\Role;
use App\Mail\ActivateUserEmailVerification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WSController;
use App\ActivationService;
use App\ActivationRepository;
use Illuminate\Http\Request;
use Session;
use App\EncuestaRegistro;
use App\Http\Controllers\ParametroController; // add line kb-142
use App\DatosAdicionales;
use DateTime;
use Illuminate\Support\Facades\Cache;
use App\CustomLogger;
use Illuminate\Validation\Rule;

//added sucursales
use App\Http\Controllers\SucursalesController;
/*
* @fechamod 					2018-05-24-1628
* @modifications
* GCar - 1.0.2 - 2018-05-24-1628 - Se agrego el cod area minimo 2 max 4, telefono celular min 6 max 10.
* SPantaleo - 1.0.3 - 2019-02-19 - Se agrego re-captcha
* SPantaleo - 1.0.4 - 2019-03-28 - Se agrego encuesta
* GCar		- 1.0.5 - 2019-07-26 - Se agrega un redirect registerwelcome
* SPantaleo	- 1.0.6 - 2019-08-06 - Se valida donde_nos_conociste error en Producción
*
*/


class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    protected $activationService;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct( ActivationService $activationService )
    {
        $this->middleware('guest');

        //$this->middleware($this->guestMiddleware(), ['except' => 'logout']);
        $this->activationService = $activationService;
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {

        $rules =  [ 'name' => 'required|string|min:3|max:30',
            'lastname' => 'required|string|min:3|max:30',
            'email' => 'required|string|email|max:190|unique:users',
            'codigo_area_celular' => 'required|string|min:2|max:4',
            'celular' => 'required|string||min:6|max:10',
            'password' => 'required|string|min:6|max:20|same:password', //antes con confirmed hacia lo mismo que same
            'password_confirmation' => 'required|string|min:6|max:20|same:password',
            'donde_nos_conociste' => 'required|string|min:1|max:3',
            'g-recaptcha-response' => 'required|recaptcha'
        ];

        if(isset($data['donde_nos_conociste']) && ($data['donde_nos_conociste'] == "6")){
            $rules["numero_ejecutivo"] = 'string|min:2|max:10';
        }else{
            $rules["numero_ejecutivo"] = '';
        }

        return Validator::make($data, $rules,
            [
                'name.required' => 'Debe ingresar un nombre. ',
                'lastname.required' => 'Debe ingresar un apellido. ',
                'email.required' => 'Debe ingresar un email y debe ser valido. ',
                'codigo_area_celular.required' => 'Debe ingresar un Cod. Area. ',
                'celular.required' => 'Debe ingresar un celular. ',
                'codigo_area_celular.min' => 'El Cod. Area debe ser minimo de 2 caracteres. ',
                'codigo_area_celular.max' => 'El Cod. Area no debe ser mayor a 4 caracteres. ',
                'celular.min' 			  => 'El celular debe ser minimo de 6 caracteres. ',
                'celular.max'			  => 'El celular no debe ser mayor a 10 caracteres. ',
                'name.min' => 'El nombre debe contener entre 3 y 30 caracteres. ',
                'name.max' => 'El nombre debe contener entre 3 y 30 caracteres. ',
                'lastname.min' => 'El apellido debe contener entre 3 y 30 caracteres. ',
                'lastname.max' => 'El apellido debe contener entre 3 y 30 caracteres. ',
                'password.required' => 'Debe ingresar una contraseña. ',
                'password.same' 	=> 'Las contraseñas deben coincidir. ',
                'password.min' 		=> 'La contraseña debe contener entre 6 y 20 caracteres. ',
                'password.max' 		=> 'La contraseña debe contener entre 6 y 20 caracteres. ',
                'password_confirmation.required'	=> 'Debe ingresar la confirmaci&oacute;n de contrase&ntilde;a. ',
                'password_confirmation.same' 		=> 'Las contraseñas deben coincidir. ',
                'password_confirmation.min' 		=> 'La confirmaci&oacute;n de contraseña debe contener entre 6 y 20 caracteres. ',
                'password_confirmation.max' 		=> 'La confirmaci&oacute;n de contraseña debe contener entre 6 y 20 caracteres. ',
                'numero_ejecutivo.min'	=> 'El número de ejecutivo debe contener entre 2 y 10 caracteres. ',
                'numero_ejecutivo.max'	=> 'EL número de ejecutivo debe contener entre 2 y 10 caracteres. ',
                'donde_nos_conociste'=> 'Ingresar donde nos conociste.',


            ]
        );
    }

    /**
     * new validator for 2 steps form.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validatorStepOne(array $data) {

        $rules =  [
            'name' => 'required|string|min:3|max:30',
            'lastname' => 'required|string|min:3|max:30',
            'doc_type' => 'required',
            'rubro' => 'required',
            //'cuit_number' => 'required|string|min:11|max:12|unique:DATOS_ADICIONALES,documento',
            'doc_number' => 'required|string|min:6|max:10|unique:DATOS_ADICIONALES,documento',
            'celular' => 'required|string|min:8|max:15',
            'email' => 'required|string|email|max:190|unique:users',
            //'email' => 'required|string|email|max:190',
            'password' => 'required|string|min:6|max:20|same:password',
            'password_confirm' => 'required|string|min:6|max:20|same:password'
        ];

        if(isset($data['cuit_number']) && ($data['cuit_number'] != "")){

            $rules["cuit_number"] = [
                'string',
                'min:11',
                'max:12',
                Rule::unique('DATOS_ADICIONALES', 'documento')->where(function ($query) {
                    // Números que deben ser exceptuados de la validación de unicidad
                    $exceptuados = DB::table('CUIT_EXCLUIDO')->pluck('CUIT')->toArray();
            
                    // Si el valor de cuit_number está en los exceptuados, omitir la regla de unicidad
                    return $query->whereNotIn('documento', $exceptuados);
                })
            ];
            $rules["doc_number"] = 'required|string|min:6|max:10';
        }
        else
            $rules["cuit_number"] = '';

        // validate custom inputs
        if(isset($data['rubro']) && ($data['rubro'] === "23"))
            $rules["custom_rubro"] = 'required|string|min:3|max:30';
        else
            $rules["custom_rubro"] = '';

        return Validator::make($data, $rules,
            [
                'name.required' => 'Ingresa tu nombre.',
                'name.min' => 'El nombre debe contener entre 3 y 30 caracteres.',
                'name.max' => 'El nombre debe contener entre 3 y 30 caracteres.',
                'lastname.required' => 'Ingresa tu apellido.',
                'lastname.min' => 'El apellido debe contener entre 3 y 30 caracteres.',
                'lastname.max' => 'El apellido debe contener entre 3 y 30 caracteres.',
                'doc_type.required'=> 'Debe seleccionar un tipo de documento.',
                'doc_number.required' => 'Ingresa tu número de documento.',
                'doc_number.min' => 'El número de documento debe contener entre 6 y 10 caracteres.',
                'doc_number.max' => 'El número de documento debe contener entre 6 y 10 caracteres.',
                'doc_number.unique' => 'El documento ingresado ya se encuentra registrado.',
                //'cuit_number.required' => 'Ingresa tu número de CUIT/CUIL',
                'cuit_number.min' => 'El número de CUIT/CUIL debe contener 11 caracteres.',
                'cuit_number.max' => 'El número de CUIT/CUIL debe contener 11 caracteres.',
                'cuit_number.unique' => 'El CUIT ingresado ya se encuentra registrado.',
                'rubro'=> 'Debe seleccionar un rubro.',
                'custom_rubro.required' => 'Ingresa una descripción para el rubro.',
                'custom_rubro.min' => 'El rubro debe contener entre 3 y 30 caracteres.',
                'custom_rubro.max' => 'El rubro debe contener entre 3 y 30 caracteres.',
                'celular.required' => 'Ingresa tu número de celular.',
                'celular.min' => 'El número de celular debe contener entre 6 y 15 caracteres.',
                'celular.max' => 'El número de celular debe contener entre 6 y 15 caracteres.',
                'email.required' => 'Ingresa tu email (debe ser válido).',
                'email.email' => 'El email ingresado tiene formato inválido.',
                'email.unique' => 'El email ingresado ya se encuentra registrado.',
                'password.required' => 'Ingresa una contraseña.',
                'password.min' => 'La contraseña debe contener entre 6 y 20 caracteres.',
                'password.max' => 'La contraseña debe contener entre 6 y 20 caracteres.',
                //'password.same' => 'Las contraseñas deben coincidir.',
                'password_confirm.required'	=> 'Debe confirmar la contraseña.',
                'password_confirm.min' => 'La confirmación de contraseña debe contener entre 6 y 20 caracteres.',
                'password_confirm.max' => 'La confirmación de contraseña debe contener entre 6 y 20 caracteres.',
                'password_confirm.same' => ' Las contraseñas deben coincidir.'
            ]
        );
    }

    /**
     * new validator for 2 steps form.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validatorStepTwo(array $data) {

        // validate
        if(isset($data['stepType']) && ($data['stepType'] === "fisica")){
            $rules =  [
                'provincia' => 'required|string',
                'localidad' => 'required|string|min:3|max:30',
                'direccion' => 'required|string|min:3|max:30',
                'cp' => 'required|string|min:4|max:4',
                'nameAfip' => '',
                'cuitAfip' => '',
                'localidadAfip' => '',
                'cpAfip' => '',
                'domicilioAfip' => '',
                'condicionAfip' => '',
            ];
        } else {
            $rules =  [
                'provincia' => '',
                'localidad' => '',
                'direccion' => '',
                'cp' => '',
                'nameAfip' => 'required|string|min:3|max:50',
                'cuitAfip' => 'required|string|min:11|max:11',
                'localidadAfip' => '',
                'cpAfip' => 'required|string|min:4|max:4',
                'domicilioAfip' => '',
                'condicionAfip' => 'required|string',
            ];
        }

        return Validator::make($data, $rules,
            [
                'provincia.required' => 'Debe seleccionar una provincia.',
                'localidad.required' => 'Debe seleccionar una localidad.',
                'localidad.min' => 'La localidad debe contener entre 3 y 30 caracteres.',
                'localidad.max' => 'La localidad debe contener entre 3 y 30 caracteres.',
                'direccion.required' => 'Ingresa tu direccion.',
                'direccion.min' => 'La dirección debe contener entre 3 y 30 caracteres.',
                'direccion.max' => 'La dirección debe contener entre 3 y 30 caracteres.',
                'cp.required' => 'Ingresa tu Código Postal.',
                'cp.min' => 'El Código Postal debe contener entre 4 caracteres.',
                'cp.max' => 'El Código Postal debe contener entre 4 caracteres.',
                'nameAfip.required' => 'Ingresa tu nombre.',
                'nameAfip.min' => 'El nombre debe contener entre 3 y 50 caracteres.',
                'nameAfip.max' => 'El nombre debe contener entre 3 y 50 caracteres.',
                'cuitAfip.required' => 'Ingresa tu número de CUIL.',
                'cuitAfip.min' => 'El número de CUIL debe contener 11 caracteres.',
                'cuitAfip.max' => 'El número de CUIL debe contener 11 caracteres.',
                'cpAfip.required' => 'Ingresa tu Código Postal.',
                'cpAfip.min' => 'El Código Postal debe contener entre 4 caracteres.',
                'cpAfip.max' => 'El Código Postal debe contener entre 4 caracteres.',
                'condicionAfip.required' => 'Ingresa tu condición fiscal.'
            ]
        );
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'lastname' => $data['lastname'],
            'email' => $data['email'],
            'codigo_area_celular' => $data['codigo_area_celular'],
            'celular' => $data['celular'],
            'password' => bcrypt($data['password'])
        ]);

        $role = Role::where([['name','=', 'company']] )->get();

        RoleUser::create([
            'user_id' => $user->id,
            'role_id' => $role[0]->id,
        ]);

        EncuestaRegistro::create([
            'id_encuesta' => $data['donde_nos_conociste'],
            'user_id' => $user->id,
            'numero_ejecutivo' => $data['ejecutivo_comercial']
        ]);

        $emarsys_info = ParametroController::getParametro('EMARSYS_INFO');

        if($emarsys_info == 'SI'){
            $emarsys = new SuiteApiController();

            $emarsys->send(
                'PUT',
                'contact/?create_if_not_exists=1',
                '{
					"contact_list_id":"'.ParametroController::getParametro('EMARSYS_NRO_LISTA').'",
					"key_id": "3",
					"contacts":[{
						"3":"'.$user->email.'",
						"1":"'.$user->name.'",
						"2":"'.$user->lastname.'",
						"15":"'.$user->codigo_area_celular.$user->celular.'",
						"31":true
					}]
				}'
            );
        }

        return $user;

    }


    public static function showRegistrationForm() {
        //$objCom = new comunesController();
        //$encuestaDonde = $objCom->getEncuestaDondeNosConociste();
        //$register_disabled = RegisterController::getDisabledFormRegister(); // add line kb-142
        //return view('auth/register',['encuestaDonde' => $encuestaDonde, 'register_disabled' => $register_disabled]);

        $tipoDocumentos = self::getDocs();
        $provincias = self::getProvincias();
        $rubros = self::getRubros();

        return view('mcr/register', ['tipoDocumentos' => $tipoDocumentos, 'provincias' => $provincias, 'rubros' => $rubros]);
    }

    public function registerStepOne(Request $request) 
    {
        $res = new \stdClass();

        $cuitNumber = $request->cuit_number;
        $validator = $this->validatorStepOne($request->all());

        if ($validator->fails()) {
            $res->mensaje = "NO_OK";
            $res->errors = $validator->errors();
        } else {
            $token = null;

            // si es juridica obtengo el token
            if(isset($cuitNumber) && ($cuitNumber != ""))
                $token = self::getUserDefaultToken();

            $res->mensaje = "OK";
            $res->errors = null;
            $res->token = $token;

            $emarsys = new SuiteApiController();
            $emarsys->userRegisterStepOne(
                $request->email, 
                $request->name, 
                $request->lastname, 
                $request->celular,
                $request->rubro,
                $request->rubro_desc
            );
        }

        return json_encode($res);
    }

    public function registerStepTwo(Request $request) {
        $res = new \stdClass();

        $validator = $this->validatorStepTwo($request->all());

        if ($validator->fails()) {
            $res->mensaje = "VALIDATOR_FAILS";
            $res->errors = $validator->errors();
        } else {

            $token = self::getUserDefaultToken();

            // valid all data
            $result = self::validRegisterUser($request);
            $resValid = json_decode($result);

            if ($resValid->mensaje != 'OK')
                return $result;

            // try to register user
            $result = self::registerUser($request);
            $resUser = json_decode($result);

            if ($resUser->mensaje != 'OK')
                return $result;

            $userID = $resUser->userID;
            $reToken = $resUser->reToken;

            // try to register datos adicionales
            $result = self::registerDatosAd($request, $userID);
            $resDad = json_decode($result);

            if ($resDad->mensaje != 'OK')
                return $result;

            // try to send the email
            return self::registerSendEmail($userID, $reToken);
        }

        return json_encode($res);
    }

    public function validRegisterUser(Request $request) {

        $res = new \stdClass();
        $objeto = new \stdClass();

        $docNumber = $request->doc_number;
        $rubro = $request->rubro;
        $celular = $request->celular;
        $email = $request->email;
        $password = $request->password;
        $cuitNumber = $request->cuit_number;
        $customRubro = $request->custom_rubro;

        // Tipo de persona
        $stepType = $request->stepType;

        if(!empty( $stepType )) {
            if($stepType === 'juridica') {
                $docType = '80';
                $name = null;
                $lastname = $request->nameAfip;
                $cuitAfip = $request->cuitAfip;
                $localidadAfip = $request->localidadAfip;
                $provinciaAfip = $request->codProvinciaAfip;
                $cpAfip = $request->cpAfip;
                $domicilioAfip = $request->domicilioAfip;
                $condicionAfip = $request->condicionAfip;
                $catFiscalAfip = $request->catFiscalAfip;
            } else {
                $docType = $request->doc_type;
                $name = $request->name;
                $lastname = $request->lastname;
                $provincia = $request->provincia;
                $localidad = $request->localidad;
                $direccion = $request->direccion;
                $cp = $request->cp;
            }
        }

        $objCom = new comunesController();
        $objeto->localidad_tieneid = "N";

        if ($stepType === 'fisica'){
            // no viene
            $objeto->EXENTOPERCEPCION = null;
            $objeto->NROCERTIFICADOEXENCION = null;
            $objeto->TASAEXENCION = null;
            $objeto->FECHADESDEEXENTO = null;
            $objeto->FECHAHASTAEXENTO = null;
            $objeto->condicion_impositiva = "CONSUMIDORFINAL";
            $objeto->altura = null;
            $objeto->localidadtxt = null;
            $objeto->piso = null;
            $objeto->departamento = null;
            $objeto->obs_agente = null;
            //--

            $objeto->apellido = $lastname;
            $objeto->nombre = $name;
            $objeto->cp = $cp;
            $objeto->tipo_documento = $docType;
            $objeto->provincia = $provincia;
            $objeto->localidad = $localidad;
            $objeto->telefono = $celular;
            $objeto->documento = $docNumber;
            $objeto->calle = $direccion;
            $objeto->email = $email;
            $objeto->email_original = $email;
        } else {
            //CASO EMPRESA-AFIP

            // no viene
            $objeto->EXENTOPERCEPCION = null;
            $objeto->NROCERTIFICADOEXENCION = null;
            $objeto->TASAEXENCION = null;
            $objeto->FECHADESDEEXENTO = null;
            $objeto->FECHAHASTAEXENTO = null;
            $objeto->condicion_impositiva = $catFiscalAfip;
            $objeto->altura = null;
            $objeto->localidadtxt = null;
            $objeto->piso = null;
            $objeto->departamento = null;
            $objeto->obs_agente = null;
            //--

            $objeto->apellido = $lastname;
            $objeto->nombre = $name;
            $objeto->cp = $cpAfip;
            $objeto->tipo_documento = $docType;
            $objeto->provincia = $provinciaAfip;
            $objeto->localidad = $localidadAfip;
            $objeto->telefono = $celular;
            $objeto->documento = $docNumber;
            $objeto->calle = $domicilioAfip;
            $objeto->email = $email;
            $objeto->email_original = $email;
        }

        // rubro
        $objeto->rubro_id = $rubro;

        // si es otro guarda lo que viene en custom
        if(!empty( $rubro ) && ( $rubro === "23")){
            $objeto->rubro_desc = $customRubro;
        } else {
            $sql = "exec dbo.[WEB_RUBROS_MC] ".$rubro;
            $rubDB = DB::select($sql);
            $objeto->rubro_desc = $rubDB[0]->desc_rubro;
        }

        // limpia los valores
        $objeto->EXENTOPERCEPCION = $objCom->treatStr($objeto->EXENTOPERCEPCION);
        $objeto->NROCERTIFICADOEXENCION = $objCom->treatStr($objeto->NROCERTIFICADOEXENCION);
        $objeto->TASAEXENCION = $objCom->treatStr($objeto->TASAEXENCION);
        $objeto->FECHADESDEEXENTO = $objCom->treatStr($objeto->FECHADESDEEXENTO);
        $objeto->FECHAHASTAEXENTO = $objCom->treatStr($objeto->FECHAHASTAEXENTO);
        $objeto->apellido = $objCom->treatStr($objeto->apellido);
        $objeto->nombre = $objCom->treatStr($objeto->nombre);
        $objeto->cp = $objCom->treatStr($objeto->cp);
        $objeto->tipo_documento = $objCom->treatStr($objeto->tipo_documento);
        $objeto->condicion_impositiva = $objCom->treatStr($objeto->condicion_impositiva);
        $objeto->provincia = $objCom->treatStr($objeto->provincia);
        $objeto->localidad = $objCom->treatStr($objeto->localidad);
        $objeto->telefono = $objCom->treatStr($objeto->telefono);
        $objeto->documento = $objCom->treatStr($objeto->documento);
        $objeto->calle = $objCom->treatStr($objeto->calle);
        $objeto->altura = $objCom->treatStr($objeto->altura);
        $objeto->localidadtxt = $objCom->treatStr($objeto->localidadtxt);
        $objeto->email = $objCom->treatStr($objeto->email);
        $objeto->email_original = $objCom->treatStr($objeto->email_original);
        $objeto->piso = $objCom->treatStr($objeto->piso);
        $objeto->departamento = $objCom->treatStr($objeto->departamento);
        $objeto->obs_agente = $objCom->treatStr($objeto->obs_agente);
        $objeto->rubro_id = $objCom->treatStr($objeto->rubro_id);
        $objeto->rubro_desc = $objCom->treatStr($objeto->rubro_desc);

        // init validaciones originales
        if (($objeto->condicion_impositiva == "RI") && ($objeto->EXENTOPERCEPCION == 1)) {
            if ($objeto->NROCERTIFICADOEXENCION == ""){
                $res->mensaje = "NO_OK";
                $res->errors = "Nro. de Certificado de excención faltante";
                return json_encode($res);
            }

            if (($objeto->TASAEXENCION == "") || (($objeto->TASAEXENCION != "0") && (!is_numeric($objeto->TASAEXENCION)))){
                $res->mensaje = "NO_OK";
                $res->errors = "Tasa de Exencióm no válida";
                return json_encode($res);
            }
            else {
                $tasaok = false;
                $elnro = $objeto->TASAEXENCION;
                $tasa = (float)$elnro;

                if (($tasa >= 0) && ($tasa <= 100)){
                    $tasaok = true;
                }

                if (!$tasaok) {
                    $res->mensaje = "NO_OK";
                    $res->errors = "Tasa de Exencióm no válida (Rango 0 a 100)";
                    return json_encode($res);
                }
            }

            if ($objeto->FECHADESDEEXENTO == ""){
                $res->mensaje = "NO_OK";
                $res->errors = "Fecha de Inicio exento faltante";
                return json_encode($res);
            }

            if ($objeto->FECHAHASTAEXENTO == ""){
                $res->mensaje = "NO_OK";
                $res->errors = "Fecha Hasta exento faltante";
                return json_encode($res);
            }
        }

        $objeto->apellido = $objCom->onlyAZ09($objeto->apellido); //LE SACO LOS CARACTERES RAROS
        $objeto->nombre = $objCom->onlyAZ09($objeto->nombre); //LE SACO LOS CARACTERES RAROS
        $objeto->apellido = substr($objeto->apellido,0,30);
        $objeto->nombre = substr($objeto->nombre,0,30);
        $apellido = $objeto->apellido;
        $nombre = $objeto->nombre;

        $objeto->rubro_desc = $objCom->onlyAZ09($objeto->rubro_desc); //LE SACO LOS CARACTERES RAROS

        if (isset($objeto->calle))
            $objeto->calle = substr($objeto->calle,0,30);

        if (comunesController::isValidAZaz09($apellido) == false) {
            $res->mensaje = "NO_OK";
            $res->errors = "Ingrese un apellido válido";
            return json_encode($res);
        }

        if (comunesController::isValidAZaz09($nombre) == false) {
            $res->mensaje = "NO_OK";
            $res->errors = "Ingrese un nombre válido";
            return json_encode($res);
        }

        $elcp = $objeto->cp;

        if ( (!is_numeric($elcp)) || (strlen($elcp) != 4) ) {
            $res->mensaje = "NO_OK";
            $res->errors = "Ingrese un código postal válido";
            return json_encode($res);
        } else {
            if ($stepType === 'fisica'){
                if ( (isset($objeto->provincia)) && ($objeto->provincia != "") && (isset($objeto->cp)) && ($objeto->cp != "") ){
                    $ressucu = self::validaPostalCode($objeto->provincia, $objeto->cp);

                    if ($ressucu["cod"] == "1") {
                        $res->mensaje = "NO_OK";
                        $res->errors = "Cod. postal incorrecto";
                        return json_encode($res);
                    }
                }
            }
        }

        $razonSocial = $apellido . " " . $nombre;
        $razonSocial = substr($razonSocial,0,30);
        $idtipodocumento = "";

        if ($stepType === 'fisica')
            $tipos_docs = DB::table('TIPO_DOCUMENTO')->where('ID', '=', $objeto->tipo_documento)->get();
        else
            $tipos_docs = DB::table('TIPO_DOCUMENTO')->where('CODIGO', '=', $objeto->tipo_documento)->get();

        $tipo_documento_desc = $tipos_docs[0]->DESCRIPCION;
        $tipo_documento_codigo = $tipos_docs[0]->CODIGO;
        $idtipodocumento = $tipos_docs[0]->ID;

        if ($stepType === 'fisica')
            $datoCI = DB::table('CONDICION_IMPOSITIVA')->where('CODIGO', '=', $objeto->condicion_impositiva)->get();
        else
            $datoCI = DB::table('CONDICION_IMPOSITIVA')->where('CATEGORIAFISCAL', '=', $objeto->condicion_impositiva)->get();

        $condicion_impositiva = $datoCI[0]->ID;
        $condicion_impositiva_fiscal = $datoCI[0]->CATEGORIAFISCAL;

        $altaClientePaqueteria = WSController::getWS('altaClientePaqueteria');
        $url = $altaClientePaqueteria;
        $clienteWS = new WSController();

        $procodigo = "";
        $idlocalidad = "";
        $datoPRV = DB::table('TMP_PROVINCIA')->where('PRO_CODIGO', '=', $objeto->provincia)->get();
        $provincia_nombre = "";

        if (COUNT($datoPRV) > 0)
            $provincia_nombre = $datoPRV[0]->PRO_NOMBRE;

        $procodigo = $objeto->provincia;

        if ($stepType === 'fisica'){
            $idlocalidad = $objeto->localidad;
        }
        else {
            if ( (isset($objeto->localidad_tieneid)) && ($objeto->localidad_tieneid == "S") )
                $idlocalidad = $objeto->localidad;
            else
                $idlocalidad = "0";
        }

        if ((!isset($objeto->localidadtxt)) || ($objeto->localidadtxt == ""))
            $objeto->localidadtxt = $provincia_nombre;

        $datosWS = [
            "nombreCliente" => "",
            "apellidoCliente" => "",
            "razonSocial" => strtoupper($razonSocial),
            "telefonoCliente" => $objeto->telefono,
            "tipoDocumento" => $tipo_documento_codigo,
            "nroDocunmento" => $objeto->documento,
            "calle" => $objeto->calle,
            "numero" => '0', //LO PIDE COMO REQ ARQ
            "codigoProvincia" => $procodigo, //Cod Provincia
            "provincia" => substr($provincia_nombre,0,24), //Nombre Provincia
            "codigoLocalidad" => "",
            "localidad" => substr($objeto->localidadtxt,0,35),
            "email" => substr($objeto->email_original,0,190),
            "codigoPostal" => $objeto->cp,
            "piso" => $objeto->piso,
            "dpto" => $objeto->departamento,
            "indicadorCategoriaFiscal" => "",
            "codigoCategoriaFiscal" => $condicion_impositiva_fiscal
        ];

        if (($condicion_impositiva_fiscal == "01") && ($objeto->EXENTOPERCEPCION == "1")){
            $datosWS["nroCertificadoExencion"] = $objeto->NROCERTIFICADOEXENCION;
            $tasaExencion = $objeto->TASAEXENCION;
            $tasaExencion = str_replace(".",",",$tasaExencion);
            $datosWS["tasaExencion"] = $tasaExencion;
            $datosWS["fechaInicioExento"] = $objCom->treatStrDate($objeto->FECHADESDEEXENTO, "DD/MM/AAAA","AAAA-MM-DD");
            $datosWS["fechaHastaExento"] = $objCom->treatStrDate($objeto->FECHAHASTAEXENTO, "DD/MM/AAAA","AAAA-MM-DD");
        }
        else {
            $datosWS["nroCertificadoExencion"] = "";
            $datosWS["tasaExencion"] = "";
            $datosWS["fechaInicioExento"] = "";
            $datosWS["fechaHastaExento"] = "";
        }

        if ((!isset($procodigo)) || (trim($procodigo) == "")){
            $res->mensaje = "NO_OK";
            $res->errors = "Debe seleccionar una provincia";
            return json_encode($res);
        } else if ( ($datosWS["fechaInicioExento"] != "") && ($datosWS["fechaHastaExento"] != "") && ($datosWS["fechaHastaExento"] <= $datosWS["fechaInicioExento"]) ){
            $res->mensaje = "NO_OK";
            $res->errors = "La fecha de fin exento debe ser mayor a la fecha de inicio exento";
            return json_encode($res);
        } else {
            // pasa las validaciones
            $res->mensaje = "OK";
            $res->errors = "";
            return json_encode($res);
        }
    }

    private static function registerUser (Request $request){

        $res = new \stdClass();
        $tempUser = new \stdClass();
        $objCom = new comunesController();

        $name = $request->name;
        $lastname = $request->lastname;
        $email = $request->email;
        $password = $request->password;

        // verificar si el usuario fue dado de alta (en caso de fallos posteriores y reenvio de la info)

        $user = DB::table('users')->where('email', '=', $request->email)->get();

        if (Session::has('registerUserComplete') && $user->isNotEmpty()){
            // login the new user
            $tempUser->uEmail = $email;
            $tempUser->uPass = $password;

            $registerEmailSession = Session::get('registerEmail');
            $registerTokenSession = Session::get('registerToken');
            $registerUserSession = Session::get('registerUserID');

            // return userID for next steps
            $res->mensaje = "OK";
            $res->errors = null;
            $res->userID = $registerUserSession;
            $res->token = Session::get('ws-token');
            $res->reToken = $registerTokenSession;

        } else {
            try {
                $ws = new WSController();
                $datos = array("mail" => $email, "name" => $name, "lastname" => $lastname, "pass" => $password);
                $json_user = $ws->addUser($datos);
                $userWS = json_decode($json_user);

                if (!isset($userWS->cod)){
                    $objCom->auditar($request,"0", "created","RegisterController\\register",'{"email":"' . $email . '","msg":"atributo cod no seteado"}');

                    $res->mensaje = "NO_OK";
                    $res->errors = "Error al procesar la solicitud, intente por favor nuevamente en unos instantes";
                    $res->step = "userWS->cod";

                    DB::table('users')->where('email', '=', $request->email)->delete();

                } else if ($userWS->cod != "0"){
                    $mensaje = (isset($userWS->msg))?$userWS->msg:"Error al registrar el usuario, intente por favor nuevamente en unos instantes.";
                    $mensaje = $objCom->treatStr($mensaje);
                    $objCom->auditar($request,"0", "created","RegisterController\\register",'{"email":"' . $email . '","msg":"'. $mensaje . '"}');

                    $res->mensaje = "NO_OK";
                    $res->errors = $mensaje;
                    $res->step = "userWS->cod != 0";

                    DB::table('users')->where('email', '=', $request->email)->delete();

                } else {
                    if (!isset($userWS->entity)){
                        $mensaje = 'Error al procesar la solicitud de registro, intente por favor nuevamente en unos instantes.';
                        $objCom->auditar($request,"0", "created","RegisterController\\register",'{"email":"' . $email . '","msg":"atributo entity no seteado"}');

                        $res->mensaje = "NO_OK";
                        $res->errors = $mensaje;
                        $res->step = "userWS->entity";

                        DB::table('users')->where('email', '=', $request->email)->delete();
                    } else {
                        // create user
                        $objeto = $userWS->entity;
                        $user = self::createUser($request->all());

                        //update token
                        // $dbRes = DB::table('user_activations')->where('user_id', $user->id)->update(['token'=>$objeto->remember_token]);
                        $objCom->auditar($request,"0", "created","RegisterController\\register",'{"email":"' . $email . '","new_user_id":"'. $user->id .'","msg":"registrado correctamente en WS addUser","token":"'.$objeto->remember_token.'"}');

                        // return userID for next steps
                        $res->mensaje = "OK";
                        $res->errors = null;
                        $res->userID = $user->id;
                        $res->reToken = $objeto->remember_token;

                        // save session data
                        Session::put('registerEmail', $email);
                        Session::put('registerToken', $objeto->remember_token);
                        Session::put('registerUserID', $user->id);
                        Session::put('registerUserComplete', true);
                    }
                }
            } catch (Exception $e){
                $res->mensaje = "NO_OK";
                $res->errors = $e;
                $res->step = "Exception";
            }
        }

        return json_encode($res);
    }

    public function registerDatosAd(Request $request, $userID) {
        //dd($request->all(), $userID);
        $res = new \stdClass();
        $objeto = new \stdClass();
        $parametros = $request->all(); 
// dd($parametros);
        $docNumber = $request->doc_number;
        $rubro = $request->rubro;
        if ($request->has('utm_campaign')) {
            $cli_grupo = $request->utm_campaign;
         } else {
             $cli_grupo = null; 
 
        }

        $celular = $request->celular;
        $email = $request->email;
        $password = $request->password;
        // $passwordConfirm = $request->password_confirm;
        $cuitNumber = $request->cuit_number;
        $customRubro = $request->custom_rubro;

        // Tipo de persona
        $stepType = $request->stepType;

        if(!empty( $stepType )) {
            if($stepType === 'juridica') {
                $docType = '80';
                $name = null;
                $lastname = $request->nameAfip;
                $cuitAfip = $request->cuitAfip;
                $localidadAfip = $request->localidadAfip;
                $provinciaAfip = $request->codProvinciaAfip;
                $cpAfip = $request->cpAfip;
                $domicilioAfip = $request->domicilioAfip;
                $condicionAfip = $request->condicionAfip;
                $catFiscalAfip = $request->catFiscalAfip;
            } else {
                $docType = $request->doc_type;
                $name = $request->name;
                $lastname = $request->lastname;
                $provincia = $request->provincia;
                $localidad = $request->localidad;
                $direccion = $request->direccion;
                $cp = $request->cp;
            }
        }

        $objCom = new comunesController();
        // if ($objCom->esUsuarioPadre()==false){
        //     echo '{"error":"1","msg":"Error, deb&eacute;s tener permisos para poder continuar."}';
        // }
        // else {
        $objeto->localidad_tieneid = "N";

        if ($stepType === 'fisica'){
            // no viene
            $objeto->EXENTOPERCEPCION = null;
            $objeto->NROCERTIFICADOEXENCION = null;
            $objeto->TASAEXENCION = null;
            $objeto->FECHADESDEEXENTO = null;
            $objeto->FECHAHASTAEXENTO = null;
            $objeto->condicion_impositiva = "CONSUMIDORFINAL"; //SACAMOS EL CODIGO DE LA TABLA
            $objeto->altura = null;
            $objeto->localidadtxt = null;
            $objeto->piso = null;
            $objeto->departamento = null;
            $objeto->obs_agente = null;
            //--
            $objeto->cli_grupo = $cli_grupo;

            $objeto->apellido = $lastname;
            $objeto->nombre = $name;
            $objeto->cp = $cp;
            $objeto->tipo_documento = $docType;
            $objeto->provincia = $provincia;
            $objeto->localidad = $localidad;
            $objeto->telefono = $celular;
            $objeto->documento = $docNumber;
            $objeto->calle = $direccion;
            $objeto->email = $email;
            $objeto->email_original = $email;

            // en fisica duplica el doc number
            $objeto->dni_adicional = $docNumber;
        } else {
            //CASO EMPRESA-AFIP

            // no viene
            $objeto->EXENTOPERCEPCION = null;
            $objeto->NROCERTIFICADOEXENCION = null;
            $objeto->TASAEXENCION = null;
            $objeto->FECHADESDEEXENTO = null;
            $objeto->FECHAHASTAEXENTO = null;
            $objeto->condicion_impositiva = $catFiscalAfip; //SACAMOS EL CODIGO DE LA TABLA
            $objeto->altura = null;
            $objeto->localidadtxt = null;
            $objeto->piso = null;
            $objeto->departamento = null;
            $objeto->obs_agente = null;
            //--
            $objeto->cli_grupo = $cli_grupo;
            $objeto->apellido = $lastname;
            $objeto->nombre = $name;
            $objeto->cp = $cpAfip;
            $objeto->tipo_documento = $docType;
            $objeto->provincia = $provinciaAfip;
            $objeto->localidad = $localidadAfip;
            $objeto->telefono = $celular;
            $objeto->documento = $cuitNumber;
            $objeto->calle = $domicilioAfip;
            $objeto->email = $email;
            $objeto->email_original = $email;

            // en juridica guarda el DNI aca
            $objeto->dni_adicional = $docNumber;
        }

        // rubro
        $objeto->rubro_id = $rubro;
        // si es otro guarda lo que viene en custom
        if(!empty( $rubro ) && ( $rubro === "23")){
            $objeto->rubro_desc = $customRubro;
        } else {
            $sql = "exec dbo.[WEB_RUBROS_MC] ".$rubro;
            $rubDB = DB::select($sql);
            $objeto->rubro_desc = $rubDB[0]->desc_rubro;
        }

        // limpia los valores
        $objeto->EXENTOPERCEPCION = $objCom->treatStr($objeto->EXENTOPERCEPCION);
        $objeto->NROCERTIFICADOEXENCION = $objCom->treatStr($objeto->NROCERTIFICADOEXENCION);
        $objeto->TASAEXENCION = $objCom->treatStr($objeto->TASAEXENCION);
        $objeto->FECHADESDEEXENTO = $objCom->treatStr($objeto->FECHADESDEEXENTO);
        $objeto->FECHAHASTAEXENTO = $objCom->treatStr($objeto->FECHAHASTAEXENTO);
        $objeto->apellido = $objCom->treatStr($objeto->apellido);
        $objeto->nombre = $objCom->treatStr($objeto->nombre);
        $objeto->cp = $objCom->treatStr($objeto->cp);
        $objeto->tipo_documento = $objCom->treatStr($objeto->tipo_documento);
        $objeto->condicion_impositiva = $objCom->treatStr($objeto->condicion_impositiva);
        $objeto->provincia = $objCom->treatStr($objeto->provincia);
        $objeto->localidad = $objCom->treatStr($objeto->localidad);
        $objeto->telefono = $objCom->treatStr($objeto->telefono);
        $objeto->documento = $objCom->treatStr($objeto->documento);
        $objeto->calle = $objCom->treatStr($objeto->calle);
        $objeto->altura = $objCom->treatStr($objeto->altura);
        $objeto->localidadtxt = $objCom->treatStr($objeto->localidadtxt);
        $objeto->email = $objCom->treatStr($objeto->email);
        $objeto->email_original = $objCom->treatStr($objeto->email_original);
        $objeto->piso = $objCom->treatStr($objeto->piso);
        $objeto->departamento = $objCom->treatStr($objeto->departamento);
        $objeto->obs_agente = $objCom->treatStr($objeto->obs_agente);
        $objeto->rubro_id = $objCom->treatStr($objeto->rubro_id);
        $objeto->rubro_desc = $objCom->treatStr($objeto->rubro_desc);

        // init validaciones originales

        //controlamos si ya existe los datos de facturacion
        $datos = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $userID)->get();

        //dd($objeto, $userID, $datos);

        if ( count($datos) > 0 ){
            $res->mensaje = "OK";
            $res->errors =  "Ya se agregaron los datos del cliente, en estos momentos no puede editar los datos";
            return json_encode($res);
        }

        $objeto->apellido = $objCom->onlyAZ09($objeto->apellido); //LE SACO LOS CARACTERES RAROS
        $objeto->nombre = $objCom->onlyAZ09($objeto->nombre); //LE SACO LOS CARACTERES RAROS
        $objeto->apellido = substr($objeto->apellido,0,30);
        $objeto->nombre = substr($objeto->nombre,0,30);
        $apellido = $objeto->apellido;
        $nombre = $objeto->nombre;

        $objeto->rubro_desc = $objCom->onlyAZ09($objeto->rubro_desc); //LE SACO LOS CARACTERES RAROS

        if (isset($objeto->calle))
            $objeto->calle = substr($objeto->calle,0,30);

        $elcp = $objeto->cp;

        $razonSocial = $apellido . " " . $nombre;
        $razonSocial = substr($razonSocial,0,30);
        $idtipodocumento = "";

        if ($stepType === 'fisica')
            $tipos_docs = DB::table('TIPO_DOCUMENTO')->where('ID', '=', $objeto->tipo_documento)->get();
        else
            $tipos_docs = DB::table('TIPO_DOCUMENTO')->where('CODIGO', '=', $objeto->tipo_documento)->get();

        $tipo_documento_desc = $tipos_docs[0]->DESCRIPCION;
        $tipo_documento_codigo = $tipos_docs[0]->CODIGO;
        $idtipodocumento = $tipos_docs[0]->ID;

        if ($stepType === 'fisica')
            $datoCI = DB::table('CONDICION_IMPOSITIVA')->where('CODIGO', '=', $objeto->condicion_impositiva)->get();
        else
            $datoCI = DB::table('CONDICION_IMPOSITIVA')->where('CATEGORIAFISCAL', '=', $objeto->condicion_impositiva)->get();

        $condicion_impositiva = $datoCI[0]->ID;
        $condicion_impositiva_fiscal = $datoCI[0]->CATEGORIAFISCAL;

        $altaClientePaqueteria = WSController::getWS('altaClientePaqueteria');
        $url = $altaClientePaqueteria;
        $clienteWS = new WSController();

        $procodigo = "";
        $idlocalidad = "";
        $datoPRV = DB::table('TMP_PROVINCIA')->where('PRO_CODIGO', '=', $objeto->provincia)->get();
        $provincia_nombre = "";

        if (COUNT($datoPRV) > 0)
            $provincia_nombre = $datoPRV[0]->PRO_NOMBRE;

        $procodigo = $objeto->provincia;

        if ($stepType === 'fisica'){
            $idlocalidad = $objeto->localidad;
        }
        else {
            if ( (isset($objeto->localidad_tieneid)) && ($objeto->localidad_tieneid == "S") )
                $idlocalidad = $objeto->localidad;
            else
                $idlocalidad = "0";
        }

        if ((!isset($objeto->localidadtxt)) || ($objeto->localidadtxt == ""))
            $objeto->localidadtxt = $provincia_nombre;

        $datosWS = [
            "nombreCliente" => "",
            "apellidoCliente" => "",
            "razonSocial" => strtoupper($razonSocial),
            "telefonoCliente" => $objeto->telefono,
            "tipoDocumento" => $tipo_documento_codigo,
            "nroDocunmento" => $objeto->documento,
            "calle" => $objeto->calle,
            "numero" => '0', //LO PIDE COMO REQ ARQ
            "codigoProvincia" => $procodigo, //Cod Provincia
            "provincia" => substr($provincia_nombre,0,24), //Nombre Provincia
            "codigoLocalidad" => "",
            "localidad" => substr($objeto->localidadtxt,0,35),
            "email" => substr($objeto->email_original,0,190),
            "codigoPostal" => $objeto->cp,
            "piso" => $objeto->piso,
            "dpto" => $objeto->departamento,
            "indicadorCategoriaFiscal" => "",
            "codigoCategoriaFiscal" => $condicion_impositiva_fiscal
        ];

        if (($condicion_impositiva_fiscal == "01") && ($objeto->EXENTOPERCEPCION == "1")){
            $datosWS["nroCertificadoExencion"] = $objeto->NROCERTIFICADOEXENCION;
            $tasaExencion = $objeto->TASAEXENCION;
            $tasaExencion = str_replace(".",",",$tasaExencion);
            $datosWS["tasaExencion"] = $tasaExencion;
            $datosWS["fechaInicioExento"] = $objCom->treatStrDate($objeto->FECHADESDEEXENTO, "DD/MM/AAAA","AAAA-MM-DD");
            $datosWS["fechaHastaExento"] = $objCom->treatStrDate($objeto->FECHAHASTAEXENTO, "DD/MM/AAAA","AAAA-MM-DD");
        }
        else {
            $datosWS["nroCertificadoExencion"] = "";
            $datosWS["tasaExencion"] = "";
            $datosWS["fechaInicioExento"] = "";
            $datosWS["fechaHastaExento"] = "";
        }

        $json = $clienteWS->clientMetod($url, $datosWS, "POST");
        $resJson = json_decode($json, true);

        $emarsys_info = ParametroController::getParametro('EMARSYS_INFO');
        $emarsys_nro_lista = ParametroController::getParametro('EMARSYS_NRO_LISTA');

        
        if($emarsys_info == 'SI'){
            $emarsys = new SuiteApiController();

            $sap_id = isset($resJson["entity"]) && isset($resJson["entity"]["nroCliente"]) ? $resJson["entity"]["nroCliente"] : '-';

            //"14":"AR",  <--- problemas con este id
            $emarsys->send(
                'PUT',
                'contact/?create_if_not_exists=1',
                '{
                    "contact_list_id":"'.$emarsys_nro_lista.'",
                    "key_id": "3",
                    "contacts":[{
                        "3":"'.$objeto->email_original.'",
                        "12":"'.$objeto->provincia.'",
                        "13":"'.$objeto->cp.'",
                        "5802":"'. $sap_id .'",
                        "14":"7",
                        "31":true
                    }]
                }'
            );
        }

        //FALTA PROBAR EL WS, SE PONE LA CONDICION FORZADA.
        if (!isset($resJson["cod"]) || $resJson["cod"] != "0" ){
            $msg = (isset($resJson["msg"]))?$resJson["msg"]:"Error al intentar realizar la solicitud, intentelo en unos instantes.";
            $msg = str_replace("'","",$msg);
            $msg = str_replace('"',"",$msg);
            $datos_del_ws = json_encode($datosWS);
            $datos_del_ws = str_replace('"',"'",$datos_del_ws);
            $objCom->auditar($request,$userID, "created","datosAdicController\\set",'{"msg":"ERROR EN ALTA DE CLIENTE EN WS","description":"' . $msg . '","url":"'. $url .'","datasend":"' . $datos_del_ws . '"}');

            $res->mensaje = "NO_OK";
            $res->errors = $msg;
            return json_encode($res);
        } else {
            $entidad = null;
            if (isset($resJson["entity"]))
                $entidad = $resJson["entity"];

            $nroCliente = "";
            $nroSubCuenta = "";

            if (isset($entidad["nroCliente"]))
                $nroCliente	= $entidad["nroCliente"];
            else if (isset($entidad->nroCliente))
                $nroCliente	= $entidad->nroCliente;

            if (isset($entidad["nroSubCuenta"]))
                $nroSubCuenta	= $entidad["nroSubCuenta"];
            else if (isset($entidad->nroSubCuenta))
                $nroSubCuenta	= $entidad->nroSubCuenta;

            $usuario = User::find($userID);
            $usuario->cliente = $nroCliente;
            $usuario->nrocliente = $nroCliente;
            $usuario->save();

            $obs_agente = (isset($objeto->obs_agente))?$objeto->obs_agente:"";
            $datos = DB::table('DATOS_ADICIONALES')->where('USU_ID', '=', $userID)->get();

            $valores = '{"TIPO_DOCUMENTO":"' . $tipo_documento_codigo . '","APELLIDO":"'.$apellido.'","NOMBRE":"'.$nombre.'","TELEFONO":"'.$objeto->telefono.'","CONDICION_IMPOSITIVA":"'.$condicion_impositiva.'","DOCUMENTO":"'.$objeto->documento.'","OBS_AGENTE":"'.$obs_agente.'","CALLE":"'.$objeto->calle.'","ALTURA":"'.$objeto->altura.'","PISO":"'.$objeto->piso.'","DEPARTAMENTO":"'.$objeto->departamento.'","PROVINCIA":"'.$objeto->provincia.'","LOCALIDAD":"'.$objeto->localidad.'","CP":"'.$objeto->cp.'","EMAIL":"'."".'","EXENTOPERCEPCION":"'. $objeto->EXENTOPERCEPCION .'","TASAEXENCION":"'. $objeto->TASAEXENCION .'","FECHADESDEEXENTO":"'. $objeto->FECHADESDEEXENTO .'","NROCERTIFICADOEXENCION":"'. $objeto->NROCERTIFICADOEXENCION .'","FECHAHASTAEXENTO":"'. $objeto->FECHAHASTAEXENTO .'"}';

            if (COUNT($datos)>0){
                $res->mensaje = "OK";
                $res->errors = "Ya se agregaron los datos del cliente";
                return json_encode($res);
            }
            else {
                $insert[] = [
                    'USU_ID' => $userID,
                    'APELLIDO' => $objeto->apellido,
                    'NOMBRE' => $objeto->nombre,
                    'EMAIL' => $objeto->email,
                    'TELEFONO' => $objeto->telefono,
                    'CONDICION_IMPOSITIVA' => $condicion_impositiva,
                    'DOCUMENTO' => $objeto->documento,
                    'OBS_AGENTE' => $obs_agente,
                    'CALLE' => $objeto->calle,
                    'ALTURA' => $objeto->altura,
                    'PISO' => $objeto->piso,
                    'DEPARTAMENTO' => $objeto->departamento,
                    'PROVINCIA' => $procodigo,
                    'LOCALIDAD' => substr($objeto->localidadtxt,0,35),
                    'EXENTOPERCEPCION' => $objeto->EXENTOPERCEPCION,
                    'TASAEXENCION' => $objeto->TASAEXENCION,
                    'FECHADESDEEXENTO' => $objCom->treatStrDate($objeto->FECHADESDEEXENTO, "DD/MM/AAAA","AAAA-MM-DD") ,
                    'FECHAHASTAEXENTO' => $objCom->treatStrDate($objeto->FECHAHASTAEXENTO, "DD/MM/AAAA","AAAA-MM-DD") ,
                    'NROCERTIFICADOEXENCION' => $objeto->NROCERTIFICADOEXENCION,
                    'CP' => $objeto->cp,
                    'TIPO_DOCUMENTO' => $idtipodocumento,
                    'CLIENTE' => $nroCliente,
                    'SUBCUENTA' => $nroSubCuenta,
                    // add rubro
                    'ID_RUBRO' => $objeto->rubro_id,
                    'RUBRO_DESC' => $objeto->rubro_desc,
                    // add new field DNI
                    'DNI_ADIC' => $objeto->dni_adicional,
                    'CLI_GRUPO' => $objeto->cli_grupo
                ];

                DatosAdicionales::insert($insert);
                $objCom->auditar($request, $userID, "created","datosAdicController\\set",$valores);

                $res->mensaje = "OK";
                $res->errors = "";

                // save session data
                Session::put('registerUserDadComplete', true);

                return json_encode($res);
            }
        }
    }

    private static function registerSendEmail ($userID, $rememberToken = false, $resend = false) {
        $res = new \stdClass();
        $recreate = true;

        try {
            $user = DB::table('users')->where('id', '=', $userID)->get();

            if($resend)
                $recreate = false;

            \Mail::to($user[0]->email)->send(new ActivateUserEmailVerification($user[0], $rememberToken,"", $recreate));

            if(!$resend)
                $resUpd = DB::table('user_activations')->where('user_id', $userID)->update(['token' => $rememberToken]);

            $res->mensaje = "OK";
            $res->emailEnviado = "TRUE";
            $res->errors = null;
        } catch (Exception $e){
            $res->mensaje = "NO_OK";
            $res->emailEnviado = "FALSE";
            $res->errors = $e;
        }
        return json_encode($res);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected static function createUser(array $data) {

        $user = User::create([
            'name' => $data['name'],
            'lastname' => $data['lastname'],
            'email' => $data['email'],
            'celular' => $data['celular'],
            'password' => bcrypt($data['password'])
        ]);

        $role = Role::where([['name','=', 'company']] )->get();

        RoleUser::create([
            'user_id' => $user->id,
            'role_id' => $role[0]->id,
        ]);

        $emarsys_info = ParametroController::getParametro('EMARSYS_INFO');

        if($emarsys_info == 'SI'){
            $emarsys = new SuiteApiController();

            $emarsys->send(
                'PUT',
                'contact/?create_if_not_exists=1',
                '{
					"contact_list_id":"'.ParametroController::getParametro('EMARSYS_NRO_LISTA').'",
					"key_id": "3",
					"contacts":[{
						"3":"'.$user->email.'",
						"1":"'.$user->name.'",
						"2":"'.$user->lastname.'",
						"15":"'.$user->codigo_area_celular.$user->celular.'",
						"31":true
					}]
				}'
            );
        }
        return $user;
    }

    public function register(Request $request){
        $email = $request->email;
        $codigo_area_celular = $request->codigo_area_celular;
        $celular = $request->celular;
        $name = $request->name;
        $lastname = $request->lastname;
        $password = $request->password;
        $objCom = new comunesController();

        $encuestaDonde = $objCom->getEncuestaDondeNosConociste();


        $validator = $this->validator($request->all());

        if ($validator->fails()) {
            /*
            $this->throwValidationException(
                $request, $validator
            );*/
            $mensajes = $validator->errors()->all();
            $msg = "";
            for ($i=0;$i<COUNT($mensajes);$i++){
                $msg .= $mensajes[$i] . " ";
            }
            $msg =  str_replace("'","",$msg);
            $msg =  str_replace('"',"",$msg);

            return view('auth/register',[ 'nombre'=>$name,'apellido'=>$lastname,'email'=>$email,'codigo_area_celular'=>$codigo_area_celular,'celular'=>$celular, 'encuestaDonde' => $encuestaDonde ,'mensajeerror' => $msg, 'register_disabled' => false ]);

        } else 	{

            $ws = new WSController();
            $datos = array("mail" => $email,"name" =>$name , "lastname"=>$lastname, "pass" => $password);
            $json_user = $ws->addUser($datos);
            $userWS = json_decode($json_user);
            if (!isset($userWS->cod)){
                $objCom->auditar($request,"0", "created","RegisterController\\register",'{"email":"' . $email . '","msg":"atributo cod no seteado"}');
                $mensaje = 'Error al procesar la solicitud, intente por favor nuevamente en unos instantes.';
                // //return redirect('/register')->with('status', $mensaje);
                return view('welcome',[ 'mensajeerror' => $mensaje  ] );

            } else if ($userWS->cod != "0"){
                $mensaje = (isset($userWS->msg))?$userWS->msg:"Error al registrar el usuario, intente por favor nuevamente en unos instantes.";
                $mensaje = $objCom->treatStr($mensaje);
                $objCom->auditar($request,"0", "created","RegisterController\\register",'{"email":"' . $email . '","msg":"'. $mensaje . '"}');
                // //return redirect('/register')->with('status', $mensaje);
                return view('welcome',[ 'mensajeerror' => $mensaje  ] );

            } else {
                if (!isset($userWS->entity)){
                    $mensaje = 'Error al procesar la solicitud de registro, intente por favor nuevamente en unos instantes.';
                    $objCom->auditar($request,"0", "created","RegisterController\\register",'{"email":"' . $email . '","msg":"atributo entity no seteado"}');
                    // //return redirect('/register')->with('status', $mensaje);
                    return view('welcome',[ 'mensajeerror' => $mensaje  ] );
                } else {
                    $objeto = $userWS->entity;
                    $user = $this->create($request->all());
                    \Mail::to($user->email)->send(new ActivateUserEmailVerification($user,$objeto->remember_token));
                    $res = DB::table('user_activations')->where('user_id', $user->id)->update(['token'=>$objeto->remember_token]);
                    $objCom->auditar($request,"0", "created","RegisterController\\register",'{"email":"' . $email . '","new_user_id":"'. $user->id .'","msg":"registrado correctamente en WS addUser","token":"'.$objeto->remember_token.'"}');
                    return redirect('/registerwelcome')->with('status', 'Te enviamos un correo electrónico para que puedas activar tu cuenta.<br>Recordá revisar la carpeta de spam o correo no deseado.');
                }
            }
        }
    }

    protected function validatorToken($token)
    {
        return Validator::make($token, [
            'token' => 'required|string|max:100',
        ]);
    }

    public function activateUser($token)
    {


        //Escapa comillas simples y dobles
        $token = htmlspecialchars($token, ENT_QUOTES);

        //Retira las etiquetas HTML y PHP de un string
        $token = strip_tags($token);

        $ws = new WSController();
        $url = WSController::getWS('activeUser');
        $datos = array("remember_token" => $token);
        $json_user = $ws->activeUser($url, $datos);
        $userWS = json_decode($json_user["resultado"]);


        if ( (!isset($userWS->cod)) || ($userWS->cod != "0") ){
            $mensaje = (isset($userWS->msg))?$userWS->msg:"Error al activar el usuario, intente por favor nuevamente en unos instantes.";
            // //return redirect('/register')->with('status', $mensaje);
            return view('welcome',[ 'mensajeerror' => $mensaje  ] );

        } else {

            if ($user = $this->activationService->activateUser($token) ) {

                // parche candado
                                // parche candado
                $fecha_objetivo = "2024-04-10";

                $fecha_actual = new DateTime(); // Obtiene la fecha y hora actual
                
                // Crea un objeto DateTime para la fecha objetivo
                $fecha_objetivo_dt = DateTime::createFromFormat('Y-m-d', $fecha_objetivo);

                if($user->activar15 == 1 || $fecha_actual >= $fecha_objetivo_dt){
                    auth()->login($user);
                    WSController::setToken($json_user["token"]);
                    return redirect($this->redirectPath());
                }else{
                    return redirect('/');

                }


                //Auth::logout();
                //return redirect('/appwelcome')->with('status', 'Usuario creado correctamente, por favor inicie sesi&oacute;n.');
            }
            // // return redirect('/register')->with('status', 'La cuenta ya esta activa o la activación no fue correcta.');
            return view('welcome',[ 'mensajeerror' => 'La cuenta ya esta activa o la activación no fue correcta.'  ] );

        }

    }

    // add fn kb-142
    private static function getDisabledFormRegister () {
        try {
            $disabled_date = ParametroController::getParametro('REGISTRO_USUARIO_FORMULARIO_DISABLED_DATE');
            $disabled_date = explode(",", $disabled_date);

            if ( count($disabled_date) < 2 ) return false;

            $date_actual	= date('Y-m-d H:i:s');
            $date_inicio 	= $disabled_date[0];
            $date_fin 		= $disabled_date[1];
            $date_inicio 	= strtotime($date_inicio);
            $date_fin 		= strtotime($date_fin);
            $date_actual 	= strtotime($date_actual);

            if (($date_actual >= $date_inicio) && ($date_actual <= $date_fin))
                return true;

            return false;
        } catch( \Exception $e) {
            return false;
        }
    }
    // end fn

    public static function getDataAfip(Request $request) {

        $res = new \stdClass();
        $ws = new WSController();
        $objCom = new comunesController();
        $perror = "0";
        $pmsg = "";
        $cuit    = $request->cuit;
        $tipoDocSAP = "";
        $nroDocSAP = "";
        $razonSocialAfip = "";
        $nroDocumentoAfip = "";
        $tipoDocumentoAfip = "";
        $codPostalAfip = "";
        $direccionAfip = "";
        $codProvinciaAfip = "";
        $provinciaNombre = "";
        $localidadAfip = "";
        $codCatFiscalAfip = "";
        $codCatFiscalDesc = "";

        //Ingresa a la consulta
        $url = WSController::getWS('validarCliente');
        $datosWS = ["nroDocumento"=> $cuit, "tipoDocumento"=> "80"];
        $resultWS = $ws->clientMetodPost($url, $datosWS);
        $resultWS = json_decode($resultWS);

        if (!isset($resultWS->cod)){
            $perror = "1";
            $pmsg = "Hubo un error intentelo nuevamente.";
        }else {
            $perror = $resultWS->cod;
            if (!isset($resultWS->msg)){
                $perror = "1";
                $pmsg = "Hubo un error intentelo nuevamente.";
            } else {
                $pmsg = $resultWS->msg . "-";
            }
        }

        $res->error = $perror;

        if ($perror == "0") {
            if ( (!isset($resultWS->entity)) || (!isset($resultWS->entity->datosAfip)) ){
                $perror = "1";
                $pmsg = "Hubo un error intentelo nuevamente.";
            } else 	{
                $objEntidad = $resultWS->entity->datosAfip;
                $tipoDocSAP = ( (isset($objEntidad->tipoDocumento)) && (trim($objEntidad->tipoDocumento) != "") )?$objEntidad->tipoDocumento:"";
                $nroDocSAP = ( (isset($objEntidad->nroDocumento)) && (trim($objEntidad->nroDocumento) != "") )?$objEntidad->nroDocumento:"";
                $razonSocialAfip = ( (isset($objEntidad->razonSocial)) && (trim($objEntidad->razonSocial) != "") )?$objEntidad->razonSocial:"";
                $nroDocumentoAfip = ( (isset($objEntidad->nroDocumento)) && (trim($objEntidad->nroDocumento) != "") )?$objEntidad->nroDocumento:"";
                $tipoDocumentoAfip = ( (isset($objEntidad->tipoDocumento)) && (trim($objEntidad->tipoDocumento) != "") )?$objEntidad->tipoDocumento:"";
                $codPostalAfip = ( (isset($objEntidad->codigoPostal)) && (trim($objEntidad->codigoPostal) != "") )?$objEntidad->codigoPostal:"";
                $direccionAfip = ( (isset($objEntidad->direccion)) && (trim($objEntidad->direccion) != "") )?$objEntidad->direccion:"";
                $codProvinciaAfip = ( (isset($objEntidad->codigoProvincia)) && (trim($objEntidad->codigoProvincia) != "") )?$objEntidad->codigoProvincia:"";
                $localidadAfip = ( (isset($objEntidad->localidad)) && (trim($objEntidad->localidad) != "") )?$objEntidad->localidad:"";
                $codCatFiscalAfip = ( (isset($objEntidad->codigoCategoriaFiscal)) && (trim($objEntidad->codigoCategoriaFiscal) != "") )?$objEntidad->codigoCategoriaFiscal:"";
            }

            $datoCI = DB::table('CONDICION_IMPOSITIVA')->where('CATEGORIAFISCAL', '=', $objCom->treatStr($codCatFiscalAfip))->get();

            if (isset($datoCI[0]) && isset($datoCI[0]->DESCRIPCION))
                $codCatFiscalDesc = $objCom->treatStr($datoCI[0]->DESCRIPCION);
            else {
                $perror = "1";
                $pmsg = "Error no se puede procesar su categoria fiscal (c&oacute;digo -" . $objCom->treatStr($codCatFiscalAfip) . "- inexistente)";
            }

            $datoPrv = DB::table('TMP_PROVINCIA')->where('PRO_CODIGO', '=', $objCom->treatStr($codProvinciaAfip))->get();
            if (isset($datoPrv[0]) && isset($datoPrv[0]->PRO_NOMBRE))
                $provinciaNombre = $datoPrv[0]->PRO_NOMBRE;


            if ($nroDocSAP != ''){
              $res->error = 0;
              $res->msg = $objCom->treatStr($pmsg);
              $res->codCatFiscalAfip = $objCom->treatStr($codCatFiscalAfip);
              $res->codCatFiscalDesc = $codCatFiscalDesc;
              $res->tipoDocSAP = $objCom->treatStr($tipoDocSAP);
              $res->nroDocSAP = $objCom->treatStr($nroDocSAP);
              $res->razonSocialAfip = $objCom->treatStr($razonSocialAfip);
              $res->nroDocumentoAfip = $objCom->treatStr($nroDocumentoAfip);
              $res->tipoDocumentoAfip = $objCom->treatStr($tipoDocumentoAfip);
              $res->codPostalAfip = $objCom->treatStr($codPostalAfip);
              $res->direccionAfip = $objCom->treatStr($direccionAfip);
              $res->provinciaNombre = $objCom->treatStr($provinciaNombre);
              $res->codProvinciaAfip = $objCom->treatStr($codProvinciaAfip);
              $res->localidadAfip = $objCom->treatStr($localidadAfip);
            } else {
              $res->error = 2;
              $res->msg = 'Sujeto no habilitado para inscripción';
            }
        }else{
          $res->msg = 'Sujeto no habilitado para inscripción';
          $res->debug = $objCom->treatStr($pmsg);
        }

        return json_encode($res);
    }

    public static function getDocs() {
        try {
            $tipoDocumentos = DB::table('tipo_documento')->where('habilitado', '=', 1)->get();
        }catch (Exception $e){
            $tipoDocumentos = null;
        }

        return $tipoDocumentos;
    }

    public static function getProvincias() {
        try {
            $sucursalesController = new SucursalesController;
            $provincias = $sucursalesController->provincias();
        }catch (Exception $e){
            $provincias = null;
        }

        return $provincias;
    }

    public static function getRubros() {
        try {
            $sql = "exec dbo.[WEB_RUBROS_MC]";
            $result = DB::select($sql);

            for ($i = 0; $i < count($result); $i++)
                $rubros[$i] = array("id" => $result[$i]->id, "descripcion" => $result[$i]->desc_rubro);

        }catch (Exception $e){
            $rubros = null;
        }

        return $rubros;
    }

    public static function getUserDefaultToken($newUser = false) {
        $token = Session::get('ws-token');

        if($token == null){
            try {
                // called after register user
                if($newUser)
                    $datos = array("mail" => $newUser->uEmail, "pass" => $newUser->uPass);
                else {
                    // get the generic user
                    $user = DB::table('users')->where('email', '=', 'produccioncorreo47@gmail.com')->get();
                    $datos = array("mail" => $user[0]->email, "pass" => 'KLJGH5(/k#$');
                }

                $ws = new WSController();
                $r = $ws->login($datos);

                if ( (!isset($r->cod)) || ($r->cod != 0) )
                    $token = null;
                else
                    $token = Session::get('ws-token');

            }catch (Exception $e){
                $token = null;
            }
        }

        return $token;
    }

    protected static function validaPostalCode($prov, $postalCode) {
        try {
            $comb = $prov . "-" . $postalCode;
            $res_cache = Cache::tags('postalcode')->get($comb);
            if ($res_cache != null) {
                $salida = Cache::tags('postalcode')->get($comb);
                if ($res_cache == "VALID")
                    return array("cod" => "0","msg" => "OK","CE" => "1");
                else
                    return array("cod" => "1","msg" => "CP Invalido","CE" => "0");
            } else {
                $url = WSController::getWS('validaCodPostalProv');
                $clienteWS = new WSController();
                $datos = array("codProvincia"=>$prov, "codPostal"=>$postalCode);
                $json = $clienteWS->clientMetod($url, $datos, 'POST');
                $rJson = json_decode($json, true);
                if ($rJson["entity"]["code"]=="OK"){
                    $minutes = 60;
                    Cache::tags('postalcode')->put($comb, "VALID", $minutes);
                    return array("cod" => "0","msg" => "OK","CE" => "2");
                } else 	{
                    if ( (!isset($rJson["cod"])) ){
                        //SI NO ES UN ERROR DE NEGOCIO LO QUE ESTA SUCEDIENDO
                        return array("cod" => "1","msg" => "Error al validar CP, vuelva a intentarlo en unos instantes.","CE" => "0");
                    } else 	{
                        //$msg = "CP incorrecto.";
                        if (isset($rJson["entity"]["comment"]))
                            $msg = $rJson["entity"]["comment"];

                        return array("cod"=> "1" ,"msg" => $msg,"CE" => "0");
                    }
                }
            }
        } catch (Exception $e ){
            return array("cod" => "1","msg" => "Error al validar CP, vuelva a intentarlo en unos instantes. ".$e,"CE" => "0");
        }
    }

    public static function registerReSendEmail (Request $request) {
        $res = new \stdClass();
        $email = $request->userEmail;

        try {
            //get user
            $dbUser = DB::table('users')->where('email', $email)->get();

            // get token
            $dbToken = DB::table('user_activations')->where('user_id', $dbUser[0]->id)->get();

            return self::registerSendEmail($dbUser[0]->id, $dbToken[0]->token, true);
        } catch (Exception $e){
            $res->mensaje = "NO_OK";
            $res->emailEnviado = "FALSE";
            $res->errors = $e;
        }
        return json_encode($res);
    }
}
