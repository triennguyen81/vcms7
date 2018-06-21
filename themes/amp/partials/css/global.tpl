/** Font import **/
@font-face { font-family: Roboto; src: url({{ PUBLIC_ASSETS_URL }}fonts/Roboto-Regular.ttf); }
@font-face { font-family: RobotoCondensed; src: url({{ PUBLIC_ASSETS_URL }}fonts/RobotoCondensed-Regular.ttf); }
@font-face { font-family: Roboto-Light; src: url({{ PUBLIC_ASSETS_URL }}fonts/Roboto-Light.ttf); }
@font-face { font-family: Oswald-Light; src: url({{ PUBLIC_ASSETS_URL }}fonts/Oswald-Light.ttf); }
/** Default tag style **/
body { line-height: 1.4; padding: 120px 0 0; font-family: "Roboto", Arial, "Helvetica Neue", Helvetica, sans-serif; font-size: 16px; height: 100%; margin: 0; color: #555; }
a { color: #24abe2; outline: none; text-decoration: none; }
a:hover, a:active, a:focus { color: #ea2629; text-decoration: none; }
ul { margin: 0px; padding: 0px; }
ul ul { list-style-type: circle; margin: 0px 0px 10px 35px; }
h1, h2, h3, h4, h5, h6 { color: #20abe2; margin: 0px; font-family: "Roboto", Arial, "Helvetica Neue", Helvetica, sans-serif; }
h1 { font-size: 28px; }
h2 { font-size: 24px; }
h3 { font-size: 22px; }
h4 { font-size: 20px; padding-bottom: 10px; }
h5 { font-size: 18px; }
h6 { font-size: 17px; }
p { text-align: justify; }
main, section { padding: 40px 0 0 0; }

/** Some global style **/
.container { padding: 0 15px; }
.clearfix { clear: both; }
.clear { clear: both; }
.blue{color:#1067b6}
.margin-left-12 { margin-left: 12%; }
.col-42 { width: 42%; float: left; }
.col-58 { width: 58%; float: left; }
.col-25 { width: 25%; float: left; }
.col-75 { width: 74%; float: left; }
.text-left { text-align: left; }
.text-right { text-align: right; }
/** Header **/
header { z-index: 1000; width: 100%; background: #fff; position: fixed; top: 0; padding-top: 10px; }
header #logo { width: 60%; float: left; }
header address { width: 40%; float: left; }
header address p {
    font-style: normal; color: #4984c5; font-size: 11px; margin-bottom: 10px; font-weight: 700;
    background-image: url({{ PUBLIC_ASSETS_URL }}img/h_phone.png); display: inline-block; clear: both;
    width: auto; text-indent: 35px; background-position: 0% 50%; background-repeat: no-repeat no-repeat;
    margin: 15px 0 0 20px; height: 30px; line-height: 15px;
}

header address p span { display: block; }
/** Menu & sidebar **/
nav { clear: both; }
#nav-menu-page {
    background: #1591e4 url({{ PUBLIC_ASSETS_URL }}img/bg-menu.jpg);
    margin-top: 10px;
    height: 36px;
    background-position: 100% 50%;
    background-repeat: no-repeat no-repeat;
}
#nav-menu-page button {
    color: #fff;
    align-self:center;
    background:url({{ PUBLIC_ASSETS_URL }}img/iconbar.png) no-repeat left/32px 22px transparent;
    border:0;
    cursor:pointer;
    margin:0;
    padding:10px;
    text-indent: 20px;
}
#main-menu { width: 60%; }
#main-menu #main-menu-logo {
    display: block;
    background-color: rgb(238,238,238);
    border-bottom-width: 1px;
    border-bottom-style: solid;
    border-bottom-color: rgb(204,204,204);
    padding: 10px 10px 5px 40px;
    font-size: 16px;
    color: rgb(51,122,183);
    background: #eee;
}
#main-menu ul { list-style: none; margin: 0; padding: 0; }
#main-menu ul li a { color: #4984c5; text-decoration: none; }
#main-menu ul.lv1>li { display: block; border-bottom: 1px dotted #c3c3c3; position: relative; }
#main-menu ul.lv1>li>a { padding: 10px; display: inline-block; font-size: 16px; }
#main-menu ul ul { margin: 0 0 10px 35px; }
#main-menu ul.lv2>li { display: block; position: relative; }
#main-menu ul.lv2>li>a { position: relative; display: block; padding: 5px; }
#main-menu ul.lv2>li>a:first-child::before {
    content: '\f101';
    font-family: FontAwesome;
    font-style: normal;
    font-weight: 400;
    text-decoration: inherit;
    font-size: 14px;
    padding-right: .5em;
    position: absolute;
    top: 5px;
    left: -15px;
}
#main-menu ul.lv3 { margin: 0 0 10px 15px; }
#main-menu ul.lv3>li { padding: 5px 0; }
#main-menu ul.lv3>li>a { position: relative; }
#main-menu ul.lv3>li>a:first-child::before {
    content: '-';
    font-style: normal;
    font-weight: 400;
    text-decoration: inherit;
    font-size: 18px;
    padding-right: .5em;
    position: absolute;
    top: 3px;
    left: -15px;
}
#main-menu .close { text-align: center; padding: 15px; }
#breadcrumb { background: #f3fafe; padding: 10px 15px; }
#breadcrumb ul { margin: 0; padding: 0; list-style: none; }
#breadcrumb ul li { display: inline-block; }
#breadcrumb li a { color: #a7a7a7; font-size: 14px; }
main h1 { text-align: center; display: block; margin-bottom: 20px; font-weight: 600; }
main ul { margin: 0 0 0 20px; }
.paging { text-align: right; padding: 15px; }
.paging a { display: inline-block; padding: 5px 10px; border: 1px solid #dbdbdb; font-size: 16px; }
.paging a.active { color: #fff; background: #20abe2; }

#partner .item img { padding: 10px 15px; height: auto; }
#footer-info { background: #24abe2; padding-top: 30px; color: #fff; }
#footer-info address, #footer-info .news { font-style: normal; padding: 0 0 30px 0; }
#footer-info h4 { margin: 0; color: #fff; }
#footer-info a { color: #fff; }
#footer-info ul { margin: 0 0 0 5px; padding: 0; list-style: inside; }
#footer-info ul li { padding: 5px 0; border-bottom: 1px solid #66b0d5; line-height: 30px; height: 30px; overflow-y: hidden; }
#copyright { padding: 15px; }


@media only screen and (max-width: 380px) {
    body { padding-top: 112px; }
}

@media only screen and (max-width: 320px) {
    body { padding-top: 100px; }
    header #logo { width: 55%; float: left; }
    header address { width: 45%; float: right; }
    header address p { margin: 5px 0 0 15px; }
}
