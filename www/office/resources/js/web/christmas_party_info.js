window.onload = function() {
	var loading = document.querySelector('.loading');
	loading.className += ' finished';
	setTimeout(function() {
		loading.parentNode.removeChild(loading);
	}, 2000);
};
function toggleImg() {
    var t = document.body.className;
    document.body.className = (t == '') ? 'fullscr' : '';
}
