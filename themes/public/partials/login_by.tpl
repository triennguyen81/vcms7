<div class="login-diff">
    <div class="title">
        <h4>{% lang user_login_by = 'Đăng nhập bằng' %}</h4>
    </div>
    <ul>
        <li>
            <a href="https://www.facebook.com/dialog/oauth?scope=email,user_birthday&client_id=135518853531864&redirect_uri={{ BASE_URL }}user/loginFacebook" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i> <span>Facebook</span></a>
        </li>
        <li>
            <a href="{{ BASE_URL }}user/loginGoogle" target="_blank"><i class="fa fa-google" aria-hidden="true"></i> <span>Google</span></a>
        </li>
    </ul>
</div>