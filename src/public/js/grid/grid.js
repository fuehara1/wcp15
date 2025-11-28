//V201806041053
var jsonfields = ["fechaEntrada","fechaEntradareal","importe","importereal","tipoMovimiento","nroLegalFactura","nroDocSAP","fechaHoraDocumento","fechaHoraDocumentoreal","horaDocumento","tipoDocumento","monto","montoreal","ID","ORIGEN_CALLE","PROV_ORIGEN_NOMBRE","ORIGEN_SUCURSAL_NIS","ORIGEN_SUCURSAL_NOMBRE","PROV_DESTINO_NOMBRE","DESTINO_SUCURSAL_NIS","DESTINO_SUCURSAL_NOMBRE","DESTINO_CALLE","ESTADO_REPOSITORIO","ESTADO_REPO","TN","FECHA_CREACION","FECHA_CREACION_DDMMAAAA","ORIGEN","DESTINO", "TIPO_ENTREGA","ESTADO_NOMBRE","ESTADO_CODIGO","NRODOCSAP","NROLEGALFACTURA","LARGO","ANCHO","ALTURA","PESO","USUARIO","ORIGEN_PROV_SUCU_NOMBRE","DESTINO_PROV_SUC_CALLE_NOMBRE","FECHA_CREACION_YYYYMMDDHHMMSS","FECHA_CREACION_YYYYMMDD","ESTADO_CODIGO_DISABLE","CLI_GRUPO","IDPEDIDOPAQUETECLIENTE","ESTADO_ROTULO_DISABLE","ESTADO_SEGUIMIENTO_DISABLE"];
function fsortTable(pcol){
	var stylearrow = "";
	var elorden = document.getElementById("th"+pcol).getAttribute("order");
	if (elorden == "" || elorden == "DESC"){
		pdir = "ASC";
		stylearrow = "_ArrowUp";
	}	else	{
				pdir = "DESC";
				stylearrow = "_ArrowDown";
				}
	$(".arrows_grilla").hide();
	$(".thCab").attr("order","");
	document.getElementById("th"+pcol).setAttribute("order",pdir);
	$("#" + pcol + stylearrow).show();
	
	var pArr = new Array();
	var ordena = pcol + "_" + pdir;
	
	if ( (pcol == "ID") || (pcol == "LARGO") || (pcol == "ANCHO") || (pcol == "ALTURA") || (pcol == "PESO") || (pcol == "importereal") || (pcol == "montoreal")  ){
	
		if (pdir == "ASC"){
			eval('jsondatos.sort(function(obj1, obj2) { return obj1.' + pcol + ' - obj2.' + pcol + '; });');
		} else 	{
					eval('jsondatos.sort(function(obj1, obj2) { return obj2.' + pcol + ' - obj1.' + pcol + '; });');
				}
	
	} else 	{

				if (pdir == "ASC"){
					eval('jsondatos.sort(function(obj1, obj2) { var nameA=obj1.' + pcol + '.toLowerCase(); var nameB=obj2.' + pcol + '.toLowerCase(); if (nameA < nameB) { return -1; } if (nameA > nameB){ return 1; } return 0; });');
				} else 	{
							eval('jsondatos.sort(function(obj1, obj2) { var nameA=obj2.' + pcol + '.toLowerCase(); var nameB=obj1.' + pcol + '.toLowerCase(); if (nameA < nameB) { return -1; } if (nameA > nameB){ return 1; } return 0; });');
						}

			}
	fprintTable(jsondatos,"tableBody");
}
function fprintTable(pArr,pId){
	var salida = "";
	var rowBase = modelGrid;
	for (var i=0;i<pArr.length;i++){
		var rowBaseTmp = rowBase;
		for (var x=0;x<jsonfields.length;x++){
			if (pArr[i][jsonfields[x]] != undefined){				
				rowBaseTmp = rowBaseTmp.replace('[|||%' + jsonfields[x] + '%|||]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[||%' + jsonfields[x] + '%||]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[|%' + jsonfields[x] + '%|]',pArr[i][jsonfields[x]]);
				
				rowBaseTmp = rowBaseTmp.replace('[{{{%' + jsonfields[x] + '%}}}]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[{{%' + jsonfields[x] + '%}}]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[{%' + jsonfields[x] + '%}]',pArr[i][jsonfields[x]]);
				rowBaseTmp = rowBaseTmp.replace('[%' + jsonfields[x] + '%]',pArr[i][jsonfields[x]]);
				
				rowBaseTmp = rowBaseTmp.replace('[{{{%eltoken%}}}]',eltoken);
				rowBaseTmp = rowBaseTmp.replace('[{{%eltoken%}}]',eltoken);
				rowBaseTmp = rowBaseTmp.replace('[{%eltoken%}]',eltoken);
				rowBaseTmp = rowBaseTmp.replace('[%eltoken%]',eltoken);
				
				rowBaseTmp = rowBaseTmp.replace('[{{{%laurl%}}}]',laurl);
				rowBaseTmp = rowBaseTmp.replace('[{{%laurl%}}]',laurl);
				rowBaseTmp = rowBaseTmp.replace('[{%laurl%}]',laurl);
				rowBaseTmp = rowBaseTmp.replace('[%laurl%]',laurl);
				
			}
		}
		salida += '<tr>' + rowBaseTmp + '</tr>';
	}
	document.getElementById(pId).innerHTML = salida;
}