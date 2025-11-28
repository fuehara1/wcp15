//V201806041053
var jsonfields = ["tn","nroPosicion","precioTotal"];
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