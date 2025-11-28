<?php

namespace App\Http\Controllers\ECOM;

use App\comunes;
use App\CustomLogger;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EstadosPedidosController;
use App\Mail\ErrorMail;
use App\Mail\EmailPudoReporteExcel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Session;
use App\Http\Controllers\ParametroController;
use App\Http\Controllers\comunesController;
use App\Parametros;
use GuzzleHttp\Exception\RequestException;
use Excel;
use Illuminate\Support\Facades\Storage;

/*******************************************************
* Este script se deberia ejecutar todos los dias, a pri-
* mera hora, ejemplo 1AM, para que al ejecutarlo genere 
* el reporte excel del dia anterior.
*
* URL: /MiCorreo/public/ecom/pudo-reporte-excel-email
*
* Si se necesita generar un reporte para una fecha espe-
* cifica, agregar a la URL ?fecha=YYYYMMDD, ejemplo
* ?fecha=20200930 de esta forma va a generar el reporte 
* para la fecha indicada.
* Ademas se le puede pasar el email para que envie el
* reporte al mail indicado en la url, ejemplo
* ?fecha=20200930&email=pepe@correoargentino.com.ar
********************************************************/

class PudoReporteExcelEmailController extends Controller {
	
	private $_emails;
	private $_fecha;
	private $_nameFile;
	private $_extensionFile;
	private $_path;
	private $_titleReport;
	private $_displayColumnas;
	private $_email_exception;
	private $_routerExec = "/MiCorreo/public/ecom/pudo-reporte-excel-email";
	private $_errorSubject = "Error al enviar el reporte excel de pudo.";
	private $_emailSendReport = "";
	
	public function __construct() {
		try {		
			$this->_email_exception = ParametroController::getParametro('MAIL_ERROR');	
			$this->setEmailSendReport();
			$this->_fecha = $this->getFecha();
			$this->_extensionFile = "xls";
			$this->_nameFile = "pudo-reporte-" . $this->_fecha . "-GENERADO-" . date("Y-m-d-H-i");
			$this->_path = storage_path('excel-folder') . "/" . $this->_nameFile . "." . $this->_extensionFile;
			$this->_titleReport = 'Pudo Reporte ' . $this->_fecha;
			$this->setEmails();
			$this->_errorSubject = "Error al enviar el reporte excel de pudo (".$this->_routerExec.")";
			$this->_displayColumnas = ParametroController::getParametro('REPORTE_PUDO_EXCEL_COLUMNAS');
		}catch( \Exception $e ) {
			$this->_email_exception = ParametroController::getParametro('MAIL_ERROR');
			CustomLogger::logError(90, "Error al enviar el reporte excel");
			//\Mail::to($this->_email_exception)->send(new ErrorMail([], $e->getMessage(), $this->_errorSubject));
			echo $e->getMessage();
		}
	}

	public function enviar() {
		try {
			$excelStorePath = "";
			$this->insertDataTableTemp($this->_fecha);
			$excel = $this->generateExcel();
			$excelStorePath = $excel->storagePath . "/" . $this->_nameFile ."." . $this->_extensionFile;
			\Mail::bcc($this->_emails)->send(new EmailPudoReporteExcel($this->_path));
			$this->clearData($excelStorePath);
		} catch( \Exception $e ) {
			$this->clearData($excelStorePath);	
			CustomLogger::logError(91, $e->getMessage());	
			//\Mail::to($this->_email_exception)->send(new ErrorMail([], $e->getMessage(), $this->_errorSubject));
			echo $e->getMessage();
		}
	}
	
	private function clearData($excelStorePath) {
		try {
			// $this->deleteDataTableTemp($this->_fecha); - NO SE USA
			if ( $excelStorePath != "" ) unlink($excelStorePath);
		} catch( \Exception $e ) { 
			CustomLogger::logError(92, $e->getMessage());	
			//\Mail::to($this->_email_exception)->send(new ErrorMail([], $e->getMessage(), $this->_errorSubject));
			echo $e->getMessage();		
		}
	}
	
	private function generateExcel($nameFile = null) {
		try {
			$nameFile = ($nameFile == null) ? $this->_nameFile : $nameFile;
			$excelGenerate = Excel::create($nameFile, function($excel) {
				$excel->setTitle($this->_titleReport);
				$dataConvert = $this->getDataReporte($this->_fecha);
				$excel->sheet('Sheet 1', function ($sheet) use ($dataConvert) {
					$sheet->setOrientation('landscape');
					$sheet->fromArray($dataConvert, NULL, 'A1');
				});
			})->store($this->_extensionFile, storage_path('excel-folder'));
			return $excelGenerate;
		} catch( \Exception $e ) {
			throw new \Exception($e);
		}
	}
	
	private function getDataReporte($fecha) {
		try{
			$data = DB::select("exec dbo.WEB_PUDO_REPORTE_EXCEL @p_fecha_filtro = '".$fecha."' ");
			$dataConvert = array();
			$columnsName = explode("|", $this->_displayColumnas);
			for($indexData = 0; $indexData < count($data); $indexData++) {
				$rowData = array();
				for($indexColumn=0; $indexColumn < count($columnsName); $indexColumn++) {
					$column = explode(",",$columnsName[$indexColumn]);
					$columnHeader = $column[0];
					$columnName = $column[1];
					$rowData[$columnHeader] = $data[$indexData]->$columnName;
				}
				$dataConvert[] = $rowData;
			}
			return $dataConvert;
		} catch( \Exception $e ) {
			throw new \Exception($e);
		}
	}
	
	private function setEmails() {
		try {
			$this->_emails = array();
			if ( $this->_emailSendReport == "" ) {
				$emails = ParametroController::getParametro('REPORTE_PUDO_EXCEL_EMAILS');
				$emails_array = explode(";", $emails);
				for($index = 0; $index < count($emails_array); $index++ ) {
					$email = $emails_array[$index];
					$emailName = explode("@", $email);
					$emailName = ( count($emailName) > 1 ) ? $emailName[0] : "";
					$this->_emails[] = array(
						'email' => $email,
						'name' => $emailName
					);
				}
			} else {
				$this->_emails[] = array(
					'email' => $this->_emailSendReport,
					'name' => $this->_emailSendReport
				);
			}
		} catch( \Exception $e ) {
			throw new \Exception($e);
		}
	}	
	
	private function insertDataTableTemp($fecha) {
		try {
			$data = DB::connection('ecom')->select("exec dbo.PUDO_SP_REPORTE @vfecha = '".$fecha."' ");
			//var_dump($fecha, "<br/>", $data);
			for($i=0;$i<count($data);$i++) {
				$dataRow = array(
					"TN" => $data[$i]->pie_tn,
					"ESTADO" => $data[$i]->epi_codigo,
					"TIPO_IMPOSICION" => $data[$i]->pie_tipo_impo,
					"SUC_IMPOSICION" => $data[$i]->SUC_IMPO_REAL,
					"FECHA" => $data[$i]->SPI_FECHA,
				);
				$insertParametros = "";
				$insertParametros .= " @p_fecha_filtro = '".$this->_fecha."',";
				$insertParametros .= " @p_pie_tn = '".$dataRow["TN"]."',";
				$insertParametros .= " @p_epi_codigo = '".$dataRow["ESTADO"]."',";
				$insertParametros .= " @p_pie_tipo_impo = '".$dataRow["TIPO_IMPOSICION"]."',";
				$insertParametros .= " @p_SUC_IMPO_REAL = '".$dataRow["SUC_IMPOSICION"]."',";
				$insertParametros .= " @p_SPI_FECHA = '".$dataRow["FECHA"]."'";
				$insert = DB::select( "exec dbo.WEB_TMP_ECOM_PUDO_SP_REPORTE_FECHA_INSERT " . $insertParametros);
			}
		} catch( \Exception $e ) {
			throw new \Exception($e);
		}
	}
	
	private function deleteDataTableTemp($fecha) {
		try {		
			$deleteParametros = "";
			$deleteParametros .= " @p_fecha_filtro = '".$fecha."'";
			$delete = DB::select( "exec dbo.WEB_TMP_ECOM_PUDO_SP_REPORTE_FECHA_DELETE " . $deleteParametros);
		} catch( \Exception $e ) {
			throw new \Exception($e);
		}			
	}
	
	private function getFecha() {
		$fecha = date('Ymd', strtotime('-1 day'));
		if (isset($_GET["fecha"])) {
			$fecha = $_GET["fecha"];
		}
		return $fecha;
	}
	
	private function setEmailSendReport(){
		$this->_emailSendReport = "";
		if (isset($_GET["email"])) {
			$this->_emailSendReport = $_GET["email"];
		}
	}
}