<!-- jQuery.filer -->
<script src="{{ VENDOR_THEME_URL }}jQuery.filer/js/jquery.filer.min.js"></script>
<script type="text/javascript">
	if(typeof filerLimit === 'undefined') { var filerLimit = 1; }
	$('.vcms-filer').filer({
	    limit: filerLimit,
	    maxSize: 8,
	    extensions: ['jpg', 'jpeg', 'png', 'gif'],
	    changeInput: true,
	    showThumbs: true,
	    captions: {
	    	button: "Chọn Hình ảnh",
		    feedback: "Vui lòng chọn Hình ảnh",
		    feedback2: "hình ảnh đã được chọn",
		    drop: "Kéo tập tin thả vào đây!",
		    removeConfirmation: "Are you sure you want to remove this file?",
		    errors: {
		        filesLimit: "Bạn không được tải lên thêm nữa!",
		        filesType: "Bạn chỉ được tải lên hình ảnh!",
		        filesSize: "Kích thước tập tin quá lớn!",
		        filesSizeAll: "Kích thước tập tin quá lớn!"
		    }
	    }
	});
</script>