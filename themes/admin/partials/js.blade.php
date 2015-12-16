<script type="text/javascript">
	var baseURL			= '{{ URL::to('/') }}';
	var MAX_UPLOAD_IMG 	= {{ \Setting::get('MAX_UPLOAD_IMG') }};
	var MAX_IMG_SIZE   	= {{ \Setting::get('MAX_IMG_SIZE') }};
	var msgEzdz			= '{{ Lang::get('back_gallery_gallery.placeholder.image')}}';
	var msgDelete		= '{{ Lang::get('messages.delete')}}';
	var lang 			= '{{ \App::getLocale() }}';
	var user_id 		= {{ @\User::id() }};
</script>