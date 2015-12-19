<?php

/* login.php */
class __TwigTemplate_836ef5f646bcfe124b86f79916c951e6731115d60c6971419f455e1ad574a107 extends Twig_Template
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
        echo "
<link href=\"<?php echo VSSystem::getUrl();?>bootstrap/sbnoblesse/css/login.css\" rel=\"stylesheet\">

<form action=\"\" method=\"post\" enctype=\"multipart/form-data\">
<div class=\"container\">
\t<div class=\"row\" style=\"margin-top:100px;\">
    \t<div class=\"col-lg-8 col-lg-offset-2\">

    \t<!-- row -->
    \t<div class=\"row\" style=\"margin-top:10px;\">
    \t\t<div class=\"col-lg-12\">
    \t\t\t<!-- panel -->
\t\t\t\t<div class=\"panel panel-default\">
\t\t\t\t  <div class=\"panel-body\">
\t\t\t\t  \t<div class=\"row\">
\t\t\t\t  \t\t<div class=\"col-lg-6 col-md-6 col-sm-6 \">
\t\t\t\t  \t\t<?php echo \$alert;?>
\t\t\t\t\t\t    <p>
\t\t\t\t\t\t    \t<strong>Username:</strong>
\t\t\t\t\t\t    </p>
\t\t\t\t\t\t    <p>
\t\t\t\t\t\t    \t<input type=\"text\" class=\"form-control\" placeholder=\"Username...\" name=\"send[username]\" id=\"txtUsername\" required />
\t\t\t\t\t\t    </p>
\t\t\t\t\t\t    <p>
\t\t\t\t\t\t    \t<strong>Password:</strong>
\t\t\t\t\t\t    </p>
\t\t\t\t\t\t    <p>
\t\t\t\t\t\t    \t<input type=\"password\" class=\"form-control\" placeholder=\"Password...\" name=\"send[password]\" id=\"txtPassword\" required />
\t\t\t\t\t\t    </p>
\t\t\t\t  \t\t</div>
\t\t\t\t  \t</div>

\t\t\t\t  \t<div class=\"row\">
\t\t\t\t  \t\t<div class=\"col-lg-6 col-md-6 col-sm-6 \">
\t\t\t\t\t\t    <p>
\t\t\t\t\t\t    \t<button type=\"submit\" class=\"btn btn-primary\" name=\"btnLogin\">Login</button>

\t\t\t\t\t\t    \t<?php if (VSSystem::\$setting['register_user_status'] == 'enable') {?>
\t\t\t\t\t\t    \t<a href=\"<?php echo VSSystem::getAdminUrl();?>register\" class=\"btn btn-danger pull-right\">Register</a>
\t\t\t\t\t\t    \t<?php } else {?>
\t\t\t\t\t\t    \t<a href=\"<?php echo VSSystem::getAdminUrl();?>forgotpass\" class=\" pull-right\">Forgot Password ?</a>
\t\t\t\t\t\t    \t<?php }
?>
\t\t\t\t\t\t    </p>
\t\t\t\t  \t\t</div>
\t\t\t\t  \t</div>



\t\t\t\t  </div>
\t\t\t\t</div>
\t\t\t\t<!-- panel -->
\t\t\t\t<?php if (VSSystem::\$setting['register_user_status'] == 'enable') {?>
\t\t\t\t<a href=\"<?php echo VSSystem::getAdminUrl();?>forgotpass\">Forgot Password ?</a>
\t\t\t\t<?php }
?>

    \t\t</div>
    \t</div>
    \t<!-- row -->


    \t</div>
\t</div>

</div>
</form>";
    }

    public function getTemplateName()
    {
        return "login.php";
    }

    public function getDebugInfo()
    {
        return array (  19 => 1,);
    }
}
/* */
/* <link href="<?php echo VSSystem::getUrl();?>bootstrap/sbnoblesse/css/login.css" rel="stylesheet">*/
/* */
/* <form action="" method="post" enctype="multipart/form-data">*/
/* <div class="container">*/
/* 	<div class="row" style="margin-top:100px;">*/
/*     	<div class="col-lg-8 col-lg-offset-2">*/
/* */
/*     	<!-- row -->*/
/*     	<div class="row" style="margin-top:10px;">*/
/*     		<div class="col-lg-12">*/
/*     			<!-- panel -->*/
/* 				<div class="panel panel-default">*/
/* 				  <div class="panel-body">*/
/* 				  	<div class="row">*/
/* 				  		<div class="col-lg-6 col-md-6 col-sm-6 ">*/
/* 				  		<?php echo $alert;?>*/
/* 						    <p>*/
/* 						    	<strong>Username:</strong>*/
/* 						    </p>*/
/* 						    <p>*/
/* 						    	<input type="text" class="form-control" placeholder="Username..." name="send[username]" id="txtUsername" required />*/
/* 						    </p>*/
/* 						    <p>*/
/* 						    	<strong>Password:</strong>*/
/* 						    </p>*/
/* 						    <p>*/
/* 						    	<input type="password" class="form-control" placeholder="Password..." name="send[password]" id="txtPassword" required />*/
/* 						    </p>*/
/* 				  		</div>*/
/* 				  	</div>*/
/* */
/* 				  	<div class="row">*/
/* 				  		<div class="col-lg-6 col-md-6 col-sm-6 ">*/
/* 						    <p>*/
/* 						    	<button type="submit" class="btn btn-primary" name="btnLogin">Login</button>*/
/* */
/* 						    	<?php if (VSSystem::$setting['register_user_status'] == 'enable') {?>*/
/* 						    	<a href="<?php echo VSSystem::getAdminUrl();?>register" class="btn btn-danger pull-right">Register</a>*/
/* 						    	<?php } else {?>*/
/* 						    	<a href="<?php echo VSSystem::getAdminUrl();?>forgotpass" class=" pull-right">Forgot Password ?</a>*/
/* 						    	<?php }*/
/* ?>*/
/* 						    </p>*/
/* 				  		</div>*/
/* 				  	</div>*/
/* */
/* */
/* */
/* 				  </div>*/
/* 				</div>*/
/* 				<!-- panel -->*/
/* 				<?php if (VSSystem::$setting['register_user_status'] == 'enable') {?>*/
/* 				<a href="<?php echo VSSystem::getAdminUrl();?>forgotpass">Forgot Password ?</a>*/
/* 				<?php }*/
/* ?>*/
/* */
/*     		</div>*/
/*     	</div>*/
/*     	<!-- row -->*/
/* */
/* */
/*     	</div>*/
/* 	</div>*/
/* */
/* </div>*/
/* </form>*/
