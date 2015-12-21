<?php

/* login.tpl */
class __TwigTemplate_f9b6c251cbfe31e226c88e420b0d9e2d8d2bf4b9007a018e90c41fc6a232c1e9 extends Twig_Template
{
    public function __construct(Twig_Environment $env)
    {
        parent::__construct($env);

        $this->parent = false;

        $this->blocks = array(
        );
    }

    protected function doDisplay(array $context, array $blocks = array())
    {
        // line 1
        echo "<!DOCTYPE html>
<html>
<head>
  <meta charset=\"utf-8\">
  <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">
  <title>AdminLTE 2 | Log in</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content=\"width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no\" name=\"viewport\">
  <!-- Bootstrap 3.3.5 -->
  <link rel=\"stylesheet\" href=\"/themes/vendor/AdminLTE/bootstrap/css/bootstrap.min.css\">
  <!-- Font Awesome -->
  <link rel=\"stylesheet\" href=\"https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css\">
  <!-- Ionicons -->
  <link rel=\"stylesheet\" href=\"https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css\">
  <!-- Theme style -->
  <link rel=\"stylesheet\" href=\"/themes/vendor/AdminLTE/dist/css/AdminLTE.min.css\">
  <!-- iCheck -->
  <link rel=\"stylesheet\" href=\"/themes/vendor/AdminLTE/plugins/iCheck/square/blue.css\">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src=\"https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js\"></script>
  <script src=\"https://oss.maxcdn.com/respond/1.4.2/respond.min.js\"></script>
  <![endif]-->
</head>
<body class=\"hold-transition login-page\">
<div class=\"login-box\">
  <div class=\"login-logo\">
    <a href=\"/themes/vendor/AdminLTE/index2.html\"><b>Admin</b>LTE</a>
  </div>
  <!-- /.login-logo -->
  <div class=\"login-box-body\">
    <p class=\"login-box-msg\">Sign in to start your session</p>

    <form action=\"/themes/vendor/AdminLTE/index2.html\" method=\"post\">
      <div class=\"form-group has-feedback\">
        <input type=\"email\" class=\"form-control\" placeholder=\"Email\">
        <span class=\"glyphicon glyphicon-envelope form-control-feedback\"></span>
      </div>
      <div class=\"form-group has-feedback\">
        <input type=\"password\" class=\"form-control\" placeholder=\"Password\">
        <span class=\"glyphicon glyphicon-lock form-control-feedback\"></span>
      </div>
      <div class=\"row\">
        <div class=\"col-xs-8\">
          <div class=\"checkbox icheck\">
            <label>
              <input type=\"checkbox\"> Remember Me
            </label>
          </div>
        </div>
        <!-- /.col -->
        <div class=\"col-xs-4\">
          <button type=\"submit\" class=\"btn btn-primary btn-block btn-flat\">Sign In</button>
        </div>
        <!-- /.col -->
      </div>
    </form>

    <div class=\"social-auth-links text-center\">
      <p>- OR -</p>
      <a href=\"#\" class=\"btn btn-block btn-social btn-facebook btn-flat\"><i class=\"fa fa-facebook\"></i> Sign in using
        Facebook</a>
      <a href=\"#\" class=\"btn btn-block btn-social btn-google btn-flat\"><i class=\"fa fa-google-plus\"></i> Sign in using
        Google+</a>
    </div>
    <!-- /.social-auth-links -->

    <a href=\"#\">I forgot my password</a><br>
    <a href=\"register.html\" class=\"text-center\">Register a new membership</a>

  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

<!-- jQuery 2.1.4 -->
<script src=\"/themes/vendor/AdminLTE/plugins/jQuery/jQuery-2.1.4.min.js\"></script>
<!-- Bootstrap 3.3.5 -->
<script src=\"/themes/vendor/AdminLTE/bootstrap/js/bootstrap.min.js\"></script>
<!-- iCheck -->
<script src=\"/themes/vendor/AdminLTE/plugins/iCheck/icheck.min.js\"></script>
<script>
  \$(function () {
    \$('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
</script>
</body>
</html>
";
    }

    public function getTemplateName()
    {
        return "login.tpl";
    }

    public function getDebugInfo()
    {
        return array (  19 => 1,);
    }
}
/* <!DOCTYPE html>*/
/* <html>*/
/* <head>*/
/*   <meta charset="utf-8">*/
/*   <meta http-equiv="X-UA-Compatible" content="IE=edge">*/
/*   <title>AdminLTE 2 | Log in</title>*/
/*   <!-- Tell the browser to be responsive to screen width -->*/
/*   <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">*/
/*   <!-- Bootstrap 3.3.5 -->*/
/*   <link rel="stylesheet" href="/themes/vendor/AdminLTE/bootstrap/css/bootstrap.min.css">*/
/*   <!-- Font Awesome -->*/
/*   <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">*/
/*   <!-- Ionicons -->*/
/*   <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">*/
/*   <!-- Theme style -->*/
/*   <link rel="stylesheet" href="/themes/vendor/AdminLTE/dist/css/AdminLTE.min.css">*/
/*   <!-- iCheck -->*/
/*   <link rel="stylesheet" href="/themes/vendor/AdminLTE/plugins/iCheck/square/blue.css">*/
/* */
/*   <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->*/
/*   <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->*/
/*   <!--[if lt IE 9]>*/
/*   <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>*/
/*   <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>*/
/*   <![endif]-->*/
/* </head>*/
/* <body class="hold-transition login-page">*/
/* <div class="login-box">*/
/*   <div class="login-logo">*/
/*     <a href="/themes/vendor/AdminLTE/index2.html"><b>Admin</b>LTE</a>*/
/*   </div>*/
/*   <!-- /.login-logo -->*/
/*   <div class="login-box-body">*/
/*     <p class="login-box-msg">Sign in to start your session</p>*/
/* */
/*     <form action="/themes/vendor/AdminLTE/index2.html" method="post">*/
/*       <div class="form-group has-feedback">*/
/*         <input type="email" class="form-control" placeholder="Email">*/
/*         <span class="glyphicon glyphicon-envelope form-control-feedback"></span>*/
/*       </div>*/
/*       <div class="form-group has-feedback">*/
/*         <input type="password" class="form-control" placeholder="Password">*/
/*         <span class="glyphicon glyphicon-lock form-control-feedback"></span>*/
/*       </div>*/
/*       <div class="row">*/
/*         <div class="col-xs-8">*/
/*           <div class="checkbox icheck">*/
/*             <label>*/
/*               <input type="checkbox"> Remember Me*/
/*             </label>*/
/*           </div>*/
/*         </div>*/
/*         <!-- /.col -->*/
/*         <div class="col-xs-4">*/
/*           <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>*/
/*         </div>*/
/*         <!-- /.col -->*/
/*       </div>*/
/*     </form>*/
/* */
/*     <div class="social-auth-links text-center">*/
/*       <p>- OR -</p>*/
/*       <a href="#" class="btn btn-block btn-social btn-facebook btn-flat"><i class="fa fa-facebook"></i> Sign in using*/
/*         Facebook</a>*/
/*       <a href="#" class="btn btn-block btn-social btn-google btn-flat"><i class="fa fa-google-plus"></i> Sign in using*/
/*         Google+</a>*/
/*     </div>*/
/*     <!-- /.social-auth-links -->*/
/* */
/*     <a href="#">I forgot my password</a><br>*/
/*     <a href="register.html" class="text-center">Register a new membership</a>*/
/* */
/*   </div>*/
/*   <!-- /.login-box-body -->*/
/* </div>*/
/* <!-- /.login-box -->*/
/* */
/* <!-- jQuery 2.1.4 -->*/
/* <script src="/themes/vendor/AdminLTE/plugins/jQuery/jQuery-2.1.4.min.js"></script>*/
/* <!-- Bootstrap 3.3.5 -->*/
/* <script src="/themes/vendor/AdminLTE/bootstrap/js/bootstrap.min.js"></script>*/
/* <!-- iCheck -->*/
/* <script src="/themes/vendor/AdminLTE/plugins/iCheck/icheck.min.js"></script>*/
/* <script>*/
/*   $(function () {*/
/*     $('input').iCheck({*/
/*       checkboxClass: 'icheckbox_square-blue',*/
/*       radioClass: 'iradio_square-blue',*/
/*       increaseArea: '20%' // optional*/
/*     });*/
/*   });*/
/* </script>*/
/* </body>*/
/* </html>*/
/* */
