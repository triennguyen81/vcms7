<form id="login" name="login" class="form-signin" method="post">
    <div class="container vcenter" style="width:100%">
        <div class="panel panel-default" style="margin:auto;">
            <div class="panel-heading"><strong>{{ Lang::get('back_user_user.administration')}}</strong></div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="input-group" style="margin-bottom:5px;">
                        <input type="text" class="form-control" placeholder="{{ Lang::get('back_user_user.email')}}" autofocus="" id="email" name="email">
                        <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-group">
                        <input type="password" class="form-control" placeholder="{{ Lang::get('back_user_user.password')}}" id="password" name="password">
                        <span class="input-group-addon"><i class="fa fa-lock fa-fw"></i></span>
                    </div>
                </div>
                <label class="checkbox"><input type="checkbox" id="remember" name="remember" value="rememberMe"> {{ Lang::get('back_user_user.remember')}}</label>
                <button type="submit" class="btn btn-success btn-md btn-block">{{ Lang::get('back_user_user.signin')}}</button>
            </div>
        </div>
    </div>
    {{Form::token()}}
</form>
@include('Admin::views.user.partials.js')