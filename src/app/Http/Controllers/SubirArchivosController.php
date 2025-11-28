<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubirArchivosController{
    
    public function subirArchivos(Request $request){
        if(Auth::user()){
            $file = $request->file('archivo_nombre');
            $fileCF = $request->file('archivo_nombreCF');
            
            $pathDestino = "MiCorreo/public/files";
            
            if(file_exists("../public/files/lista-de-precios-PY-MiCorreo.pdf")){
                $fechaActual = date('Ymd');
    
                // cambiarle el nombre a los archivos originales
                rename("../public/files/lista-de-precios-PY-MiCorreo.pdf","../public/files/lista-de-precios-PY-MiCorreo-".$fechaActual.".pdf");
    
                $file->storeAs($pathDestino, "lista-de-precios-PY-MiCorreo.pdf");//GUARDA EL ARCHIVO EN STORAGE
                chmod("/var/www/html/MiCorreod/MiCorreo/storage/app/MiCorreo/public/files/lista-de-precios-PY-MiCorreo.pdf", 0777);//LE ASIGNO PERMISOS
                copy("../storage/app/MiCorreo/public/files/lista-de-precios-PY-MiCorreo.pdf","../public/files/lista-de-precios-PY-MiCorreo.pdf");//MUEVO EL ARCHIVO DE STORAGE A PUBLIC/FILES
                
            }else{
                $file->storeAs($pathDestino, "lista-de-precios-PY-MiCorreo.pdf");
                chmod("/var/www/html/MiCorreod/MiCorreo/storage/app/MiCorreo/public/files/lista-de-precios-PY-MiCorreo.pdf", 0777);
                copy("../storage/app/MiCorreo/public/files/lista-de-precios-PY-MiCorreo.pdf","../public/files/lista-de-precios-PY-MiCorreo.pdf");
            }
    
            //ARCHIVO PARA CONSUMIDOR FINAL Y MONOTRIBUTISTA
            if(file_exists("../public/files/lista-de-precios-CF-MiCorreo.pdf")){
                $fechaActual = date('Ymd');
                // cambiarle el nombre a los archivos originales
                rename("../public/files/lista-de-precios-CF-MiCorreo.pdf","../public/files/lista-de-precios-CF-MiCorreo-".$fechaActual.".pdf");
    
                $fileCF->storeAs($pathDestino, "lista-de-precios-CF-MiCorreo.pdf");//GUARDA EL ARCHIVO EN STORAGE
                chmod("/var/www/html/MiCorreod/MiCorreo/storage/app/MiCorreo/public/files/lista-de-precios-CF-MiCorreo.pdf", 0777);//LE ASIGNO PERMISOS
                copy("../storage/app/MiCorreo/public/files/lista-de-precios-CF-MiCorreo.pdf","../public/files/lista-de-precios-CF-MiCorreo.pdf");//MUEVO EL ARCHIVO DE STORAGE A PUBLIC/FILES			
            }else{
                $fileCF->storeAs($pathDestino, "lista-de-precios-CF-MiCorreo.pdf");
                chmod("/var/www/html/MiCorreod/MiCorreo/storage/app/MiCorreo/public/files/lista-de-precios-CF-MiCorreo.pdf", 0777);
                copy("../storage/app/MiCorreo/public/files/lista-de-precios-CF-MiCorreo.pdf","../public/files/lista-de-precios-CF-MiCorreo.pdf");
            }
            return redirect('/subirarchivos')->with('status', 'Se han subido ambos archivos correctamente!');;
        }else{
            return redirect('/');
        }
    }
}

?>