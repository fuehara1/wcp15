<?php
namespace App\Http\Controllers;

class SuiteApiController extends Controller
{
    public
        $_username,
        $_secret,
        $_suiteApiUrl,
        $_emarsysInfo,
        $_emarsysNroLista;

    public function __construct()
    {
        $this->_username = ParametroController::getParametro('EMARSYS_API_USER');
        $this->_secret = ParametroController::getParametro('EMARSYS_API_PASSWORD');
        $this->_suiteApiUrl = ParametroController::getParametro('EMARSYS_API_URL');
        $this->_emarsysInfo = ParametroController::getParametro('EMARSYS_INFO');
        $this->_emarsysNroLista = ParametroController::getParametro('EMARSYS_NRO_LISTA');
    }

    public function envioDatos($nombre, $apellido, $email){

        $this->send('PUT', 'contact/?create_if_not_exists=1','{"contact_list_id":"1862912517","key_id": "3","contacts":[{"3": "'.$email.'","2": "'.$apellido.'","1": "'.$nombre.'","31":true, "5802":23123}]}');
    }

    public function send($requestType, $endPoint, $requestBody = '')
    {       
        if (!in_array($requestType, array('GET', 'POST', 'PUT', 'DELETE'))) {
            $message = 'Send first parameter must be "GET", "POST", "PUT" or "DELETE"';
            return $message;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        switch ($requestType)
        {
            case 'GET':
                curl_setopt($ch, CURLOPT_HTTPGET, 1);
                break;
            case 'POST':
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $requestBody);
                break;
            case 'PUT':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
                curl_setopt($ch, CURLOPT_POSTFIELDS, $requestBody);
                break;
            case 'DELETE':
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
                curl_setopt($ch, CURLOPT_POSTFIELDS, $requestBody);
                break;
        }
        curl_setopt($ch, CURLOPT_HEADER, true);

        $requestUri = $this->_suiteApiUrl . $endPoint;
        curl_setopt($ch, CURLOPT_URL, $requestUri);
        
        /**
         * We add X-WSSE header for authentication.
         * Always use random 'nonce' for increased security.
         * timestamp: the current date/time in UTC format encoded as
         *   an ISO 8601 date string like '2010-12-31T15:30:59+00:00' or '2010-12-31T15:30:59Z'
         * passwordDigest looks sg like 'MDBhOTMwZGE0OTMxMjJlODAyNmE1ZWJhNTdmOTkxOWU4YzNjNWZkMw=='
         */
        $nonce = 'd36e316282959a9ed4c89851497a717f';
        $timestamp = gmdate("c");
        $passwordDigest = base64_encode(sha1($nonce . $timestamp . $this->_secret, false));
        // dd($requestType, $endPoint,$requestBody, $nonce, $timestamp, $passwordDigest);

        $header = array(
            'X-WSSE:UsernameToken Username="correo_argentino001", PasswordDigest="'.$passwordDigest.'", Nonce="'.$nonce.'", Created="'.$timestamp.'"',
            'Content-type: application/json',
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header );

        $output = curl_exec($ch);
        curl_close($ch);    

        //Busco la posicion donde se encuentra la respuesta
        $pos = strripos($output,'"replyText"');
        //obtengo el codigo de respuesta. (OK o error)
        $respuesta = substr($output, $pos, 50);
        // dd($respuesta);
        return $respuesta;
    
    }

    public function userRegisterStepOne($email, $name, $lastname, $phone, $rubro , $custom_rubro)
    {
        if($this->_emarsysInfo == 'SI'){
            
            $this->send(
                'PUT',
                'contact/?create_if_not_exists=1',
                '{
                    "contact_list_id":"'.$this->_emarsysNroLista.'",
                    "key_id": "3",
                    "contacts":[{
                        "3":"'.$email.'",
                        "1":"'.$name.'",
                        "2":"'.$lastname.'",
                        "15":"'.$phone.'",
                        "14039":"'.$rubro.'",
                        "14038":"'.$custom_rubro.'",
                        "31":true
                    }]
                }'
            );
        }
    }

    public function userRegisterStepTwo($email, $provincia, $cp, $sap_id)
    {
        if($this->_emarsysInfo == 'SI'){

            $this->send(
                'PUT',
                'contact/?create_if_not_exists=1',
                '{
                    "contact_list_id":"'.$this->_emarsysNroLista.'",
                    "key_id": "3",
                    "contacts":[{
                        "3":"'.$email.'",
                        "12":"'.$provincia.'",
                        "13":"'.$cp.'",
                        "5802":"'.$sap_id.'",
                        "14":"7",
                        "31":true
                    }]
                }'
            );
        }
    }
}
?>