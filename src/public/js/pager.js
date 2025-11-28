function goPage(_pag,_sortc,_sortr, extradata){
	if (_pag == undefined) _pag = $("#pag").val();
	if (_sortc == undefined) _sortc = $("#sortc").val();
	if (_sortr != undefined) {
		if (_sortr == "0") _sortr = "1"; else _sortr = "0";
	} else {
			_sortr = $("#sortr").val();
	}
	
	if (_pag == undefined)
	_pag = pag;

	if (_sortc == undefined)
	_sortc = sortc;

	if (_sortr == undefined)
	_sortr = sortr;
		
	consultar(_pag,_sortc,_sortr, extradata);
}