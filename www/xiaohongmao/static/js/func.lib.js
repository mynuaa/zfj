jQuery(function($){
	// header比例调整
	function resize_hd()
	{
		var c_w = $(window).width();
		var h_w = 960;
		
		if( c_w < 960)
		{
			h_pic_left = -(1366- h_w )/2;
		}
		else if(c_w < 1366)
		{
			h_w=c_w;
			h_pic_left = -(1366-c_w)/2;
		}else{
			h_pic_left = 0;
			h_w=1366;
		}
		$('#hd').css( 'width' ,  h_w );
		$('#web_name').css( {'margin-left' : h_pic_left });
	}
	function show_grade( star_selecter)
	{
		var sDOM = $( star_selecter);
		if( undefined == sDOM) return false;
		
		var integral = sDOM.text();
		var inte_img = new Image();
		var grade = 0;

		integral = parseInt( integral);
		if( isNaN( integral)) return false;
		if( integral > 300 )
		{
			grade = 5;
		}else if( integral > 200){
			grade = 4;
		}else if( integral > 100){
			grade = 3;
		}else if( integral > 60 ){
			grade = 2;
		}else if( integral > 30){
			grade = 1;
		}
		inte_img.src = './static/img/stars/' + grade + '.png';;

		sDOM.empty();
		if(0 == grade)
			sDOM.append('你的当前积分为[ '+integral+' ];还不是星级用户');
		else
			sDOM.append( inte_img);
	}
	show_grade('#star_bar_area');
	resize_hd();
	$(window).resize( resize_hd );
});

// 编辑器元素设置
var EDITOR_ITEMS = [
	'source', '|', 'undo', 'redo', '|',
	'preview', 'fullscreen', 'subscript','superscript', 'bold','italic', 'underline','|',
	'image', 'flash', 'media', 'insertfile', 'table', 'hr', 'emoticons','link', 'unlink','/',
	'justifyleft', 'justifycenter', 'justifyright',	'justifyfull', 'insertorderedlist', 'insertunorderedlist','formatblock', 'fontname', 'fontsize', '|',
	'forecolor','strikethrough', 'lineheight', 'removeformat'
];

function gotoPage()
{
	var urlBase = $('#baseUrl').val();
	var totalPage = parseInt( $('#totalPageNum').val());
	if( isNaN(totalPage))
	{
		totalPage = 99999;
	}
	var pageNum = parseInt($('#gotoPage').val());
	if( isNaN(pageNum)){
		alert("页码应该输入为数字。");
	}else if( pageNum > totalPage ){
		alert("超过了总页数。");
	}else if( pageNum < 1){
		alert("页码应该大于1。");
	}else{
		window.location.href=urlBase + pageNum ;
		return true;
	}
	return false;
}