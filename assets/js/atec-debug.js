function parseXDebug()
{
	const xdebug=jQuery("#xdebug"); 
	let html=xdebug.html();
	html = html.replaceAll('&lt;', '<'); 
	html = html.replaceAll('&gt;', '>');
	html = html.replaceAll('&quot;', '"');
	html = html.replaceAll('&#039;', "'");
	html = html.replaceAll('&amp;', "&");
	html = html.replaceAll('<th>Docs</th>', ''); 
	xdebug.html(html).show();
};

function parseDebugOptimized() {
	const debug = jQuery("#debug");
	if (debug.length) {
		let html = debug.html();
		// Highlight line numbers
		html = html.replace(/on\sline\s(\d+)/gi, "<span class='atec-red atec-bold'>LINE $1</span>");
		// Use <span> instead of <font>, which is deprecated
		html = html.replace(/\b(PHP\sDeprecated|Undefined|Uncaught|syntax\serror)\b/gi, match => `<span class='atec-blue'>${match}</span>`);
		debug.html(html);
		if (html !== '') debug.show();
	}
}
