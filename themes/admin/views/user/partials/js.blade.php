@if(App::getLocale() == 'vi')
<script src="{{ asset('public/vendor/bootstrapValidator/dist/js/language/vi_VN.js') }}"></script>
@endif
{{ Theme::asset()->container('footer')->usePath()->add('login', 'js/form/login.js')}}