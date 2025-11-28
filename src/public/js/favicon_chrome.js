//padding zeros before number

//ask about web agent
var isChromium = window.chrome,
    winNav = window.navigator,
    vendorName = winNav.vendor,
    isOpera = winNav.userAgent.indexOf("OPR") > -1,
    isIEedge = winNav.userAgent.indexOf("Edge") > -1,
    isIOSChrome = winNav.userAgent.match("CriOS");
var isPorqueriaCapitalista = navigator.userAgent.search(/trident/i) >= 0;
/*
if(isIOSChrome){
   // is Google Chrome on IOS
} else if(isChromium !== null && isChromium !== undefined && vendorName === "Google Inc." && isOpera == false && isIEedge == false) {



//remove and create "link rel shortut icon" html tag each every 200ms.
	var image_counter = 53; // To keep track of the current image
	setInterval(function() {
		$("link[rel='icon']").remove();
		$("link[rel='shortcut icon']").remove();
		$("head").append('<link rel="icon" href="/inicio/favicon/' + zeroPad(image_counter,3) + '.png" type="image/png">');
		
		// If last image then goto first image
		// Else go to next image    
		if(image_counter == 0) // count of frames : 53
			image_counter = 53;
		else
			image_counter--;
	}, 300);


} else { 
   // not Google Chrome 
}

if (isPorqueriaCapitalista){
	function removeFavicon()
	{
		var links=document.getElementsByTagName('link');
		var head=document.getElementsByTagName('head')[0];
		for(var i=0; i<links.length; i++)
		{
			if(links[i].getAttribute('rel')==='icon')
			{
				head.removeChild(links[i])
			}         
		}      
	}

	// Chrome allows you to simply tweak the HREF of the LINK tag.
	// Firefox appears to require that you remove it and readd it.
	function setFavicon(url)
	{
		removeFavicon();
		var link=document.createElement('link');
		link.type='image/x-icon';
		link.rel='icon';
		link.href=url;
		document.getElementsByTagName('head')[0].appendChild(link);
		
	 }

	function getFavicon()
	{
		var links=document.getElementsByTagName('link');
		for(var i=0; i<links.length; i++)
		{
			if (links[i].getAttribute('rel')==='icon')
			{
				return links[i];
			}       
		}
		return undefined;
	}

	var image_counter_ico = 0; // To keep track of the current image
	setInterval(function() {
		$("link[rel='icon']").remove();
		$("link[rel='shortcut icon']").remove();
		//$("head").append('<link rel="icon" href="/inicio/favicon/' + zeroPad(image_counter,3) + '.png" type="image/png">');
		setFavicon('/inicio/favicon/' + image_counter_ico + '.ico');
		// If last image then goto first image
		// Else go to next image    
		if(image_counter_ico == 10) // count of frames : 53
			image_counter_ico = 0;
		else
			image_counter_ico++;
	}, 200);


}



function zeroPad(num, places) {
  var zero = places - num.toString().length + 1;
  return Array(+(zero > 0 && zero)).join("0") + num;
}
*/
