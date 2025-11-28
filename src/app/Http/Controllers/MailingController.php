<?php
namespace App\Http\Controllers;

use App\comunes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Audits;
use Route;
use App\User;
use App\RoleUser;
//use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Session;
use Validator;
use Illuminate\Support\Facades\Input;


class MailingController extends Controller
{

	private static $cenviados; 
	private static $cerrores ; 
	private static $cmalformados ;
	private static $celiminados;
	private static $email_notificacion = 'Jdelguercio@correoargentino.com.ar';
	
	public static function almacenar(Request $r){
		
		$validacion = Validator::make(['email' => $r->email],[ 'email' => 'required|email']);
		if ($validacion->fails()){
			return "Error: el email que ingresaste no lo escribiste de manera correcta.";
		}
		
		$idcliente='';
		if (Auth::check()){
			$idcliente=Auth::id();
		} else {
			$idcliente = 'NULL';
		}
		$hash=hash('sha256','CA_' . $r->email );
		
		$sql="exec dbo.[WEB_ALTA_EMAILING] @email = '". $r->email ."' , @id_cliente = $idcliente ,  @sha = '$hash' ";
		
		$email_notificacion = 'skol@correoargentino.com.ar';
		
		$res = DB::select($sql);
		if (isset($res)) {
			if ($res[0]->MSG == '1') {
				$email = $r->email;
				$link_desuscripcion = url('/desuscribirmemailing?c=') .  $hash;
				\Mail::send('emails.inscr_newsletter', ['email' => $email, 'link_desuscripcion' => $link_desuscripcion  ], function($m) use($email) {
						
						$m->from('no_reply@correoargentino.com.ar','Suscripción a las novedades del CWP');
						$m->to($email);
				});
				\Mail::send('emails.notificacionsuscripcion', ['email' => $email], function($m) use($email_notificacion) {
						$m->from('no_reply@correoargentino.com.ar','Notificación nuevo suscriptor newsletter CWP');
						$m->to($email_notificacion);
				});
				return "Recibirás en tu email nuestra revista electrónica con todas las novedades del CWP. Revisá tu carpeta de «no deseados».<br><b>¡Gracias por elegirnos!</b>";
			} elseif ($res[0]->MSG == '2') {
				return "El email ingresado ya existe en nuestra lista de newsletter. Gracias por elegirnos.";
			}
		}

 

		//dd($res);
	} 
	
	public static function dibujaListaEmails($mensaje=''){
		if (Auth::user()){
			$result = DB::table('mailing as m')->select('m.*','u.name','u.lastname','u.email','u.activated')->
						leftJoin('users as u','m.id_cliente','=','u.id')->
						orderBy('m.fechaenvio','DESC','m.fechaalta','DESC')->get();
			/*foreach ($result as $registro){
				
			}*/ 
			//dump($result);
			
			$objCom = new comunesController();
			
			return view('mailing',['emails' => $result , 'celiminados' => self::$celiminados, 'mensaje' => $mensaje, 'cenviados' => self::$cenviados, 'cerrores' => self::$cerrores , 'cmalformados' => self::$cmalformados,   'modals' => $objCom->getModals("0")]);
		} else {
			return redirect('/app');
		}
	}
	
	public function envioMasivo(Request $r){
		if (! Auth::user() ) return redirect('/app');

		$validacion = $this->validate($r,['adjunto' => 'max:2048|mimes:jpg,jpeg,png,pdf,PDF,doc, xls, docx, ppt, swf, svg,gif']);
		
		self::$cenviados = 0; self::$cerrores = 0; self::$cmalformados=0;
		if ($validacion){
			$msg="El archivo adjunto es incorrecto. Debe ser de tipo PDF, JPG, DOC, SVG, PPT, GIF, PPT, XLS, y tener un tamaño inferior a 2Mb.";
		} else {

			$f=  Array();
			$tiene_archivo = false;
			$ruta_y_archivo = '';
			$tipomime = '';
			$display_name = '';
			if ($r->adjunto) {
				$f = Self::upload();
				if (count($f)>0 ) {
					$tiene_archivo = true;
					$ruta_y_archivo= base_path() . '/' . $f['archivo'];
					$tipomime = $f['mime'];
					$display_name = 'Gacetilla_del_CWP_' . date('d-m-Y') . '.' . pathinfo($r->adjunto->getClientOriginalName(), PATHINFO_EXTENSION);
				}
			}
			$asunto = $r->asunto;
			
			$html = $r->html;
						
			foreach ($r->emails as $email ) {
				if ($email) {
					$v = validator::make(['email' => $email ], [ 'email' => 'email' ]);
					if (! $v->fails()) {
						$html = str_replace('#@email@#',$email,$html);
						if ( strpos($html,'#@desuscribirme@#') != false ) {
							$registro =  DB::table('mailing')->select('hash')->where('mail' ,$email)->get();							
							$link_desuscripcion = url('/desuscribirmemailing?c=') .  $registro[0]->hash;
							$html = str_replace('#@desuscribirme@#',$link_desuscripcion,$html);
						}
						\Mail::send('emails.newsletter', ['email' => $email , 'asunto' => $asunto , 'html' => $html ], function($m) use($display_name, $ruta_y_archivo,$tipomime,$asunto,$email,$tiene_archivo) {								
								$m->from('no_reply@correoargentino.com.ar','CWP Customer Web Portal');
								$m->to($email);
								$m->subject($asunto);
								if ($tiene_archivo) $m->attach($ruta_y_archivo, ['as' => $display_name , 'mime' => $tipomime ]);
						}); 
						if ( count(\Mail::failures()) > 0) {
							self::$cerrores++; 
						} else {
							self::$cenviados++;
							$result =  DB::table('mailing')->where('mail', $email)->update(['fechaenvio' => date('d/m/Y H:i:s') ]);
						}
				
					} else {
						self::$cmalformados++;
					}
				}
			}
			if (self::$cenviados) {
				$msg="Se enviaron gacetillas para los emails seleccionados";
			} else {
				$msg ="Error: No se logró enviar, revisá los datos ingresados";
			}
		}
		return $this->dibujaListaEmails($msg);
		
	}


	public static function desuscribir(Request $r){
		$id = $r->c;
		$afectados = DB::table('mailing')->where('hash','=', $id)->delete();
		if ($afectados > 0) {
			$m ="Te desuscribiste a nuestro newsletter. Si la desuscripción fue accidental podés volver a hacerlo al final de esta página." ;
			$t = "Desuscripción";
		} else {
			$m = "Ocurrió un error y no pudimos procesar la solicitud de desuscripción al newsletter, por favor intentalo más tarde.";
			$t = "Error en desuscripción";
		}
		return view('respuestanologueado',['titulo' => $t, 'mensaje' => $m]);
	}
	
	public static function eliminar(Request $r){
		if (! Auth::user() ) return redirect('/app');
		if (! isset($r->emails) ) return redirect('/mailing'); 
		self::$celiminados = 0;
		foreach ($r->emails as $email){
			if ($email) {
				DB::table('mailing')->where('mail','=', $email)->delete();
				self::$celiminados++;
			}
		}
		$elim=self::$celiminados;
		$msg="Se eliminaron $elim emails de la lista de inscriptos al newsletter.";
		return self::dibujaListaEmails($msg);
	}

	private function upload(){	

		if (! Auth::user() ) return false;
		
		if(Input::hasFile('adjunto')){
			
			$file = Input::file('adjunto');
			$mime = $file->getMimeType() ;
			$nuevo = hash('sha256',time() ) . $file->getClientOriginalName();
			$rutanueva = 'newsletter';
			$ruta_y_archivo = 'public/' . $rutanueva . '/' . $nuevo;
			
			$file->move($rutanueva , $nuevo  );
			
			//dd(Input::file('adjunto'));
			//echo '<img src="newsletter/' . $file->getClientOriginalName().'"/>';
			/*dump('$nuevo',$nuevo,'$rutanueva',$rutanueva,'$mime',$mime ,'$ruta_y_archivo' ,$ruta_y_archivo); */
			$valor = ['archivo' => $ruta_y_archivo , 'mime' =>  $mime ];
			return $valor;
		}

		else {
			return [];
		}
	}
	
	public static function ck_subirimagen(){
		$funcNum = Input::get('CKEditorFuncNum');

		if (! Auth::user() ) return "<script type='text/javascript'> window.parent.CKEDITOR.tools.callFunction($funcNum, '', 'No tenés autorización, volvé a ingresar al sistema')</script>";
				
		if (Input::hasFile('upload')) {
			$v = validator::make(Input::all(), [ 'upload' => 'image|Max:2048' ] );
			if ($v->fails()) return "<script type='text/javascript'> window.parent.CKEDITOR.tools.callFunction($funcNum, '', 'El archivo es incorrecto, debe ser alguna imagen JPG, PNG, GIF o SVG, menor a 2Mb, o puede ser que el archivo que intentaste subir esté corrupto')</script>";
			$file = Input::file('upload');
			$rutanueva = 'newsletter';
			$nombre = hash('sha256', time() ) . $file->getClientOriginalName();
			$ruta_y_archivo = 'public/' . $rutanueva . '/'. $nombre;
			$retorno = $file->move($rutanueva, $nombre   );
			if (! $retorno) 
				$mensaje = "Ocurrió un error, no se logró cargar la imagen en el servidor";
			else
				$mensaje = "Imagen cargada con éxito";


			$url = url( '/' . $rutanueva . '/' . $nombre );
			echo "<script type='text/javascript'> window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', '$mensaje')</script>";	
		} else {
			echo "<script type='text/javascript'> window.parent.CKEDITOR.tools.callFunction($funcNum, '', 'No se subieron archivos, comprobá tu conexión, el tamaño de la imagen que no supere los 2Mb y los formatos permitidos (PNG,GIF,JPG,SVG) ')</script>";
		}
	}


}
 
?>
