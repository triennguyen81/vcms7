body { font-size: 16px; font-family: Roboto,Arial,'Helvetica Neue',Helvetica,sans-serif; line-height: 1.42857143; }
a { text-decoration: none; outline: none; color: #1e467a; }
h1, h2, h3, h4, h5, h6 { margin: 0; font-family: "Roboto",Arial,"Helvetica Neue",Helvetica,sans-serif; }
h1 { font-size: 32px; color: #1e467a; }
h4 { font-size: 24px; padding-bottom: 10px; }
p { margin: 0 0 10px; }
.container { padding: 0 15px; }
.clearfix { clear: both; }

nav { clear: both; }
#nav-menu-page {
    color: #FFF;
    background: #1C3E6F;
    margin-top: 10px;
    padding: 0 0 0 10px;
    height: 36px;
    line-height: 36px;
    background-position: 100% 50%;
    background-repeat: no-repeat no-repeat;
}
#nav-menu-page button {
    float: right;
    color: #fff;
    align-self:center;
    background:url({{ PUBLIC_ASSETS_URL }}img/iconbar.png) no-repeat left/32px 22px transparent;
    border:0;
    cursor:pointer;
    margin:0;
    padding:10px;
    text-indent: 20px;
}

#main-menu { width: 50%; }
#main-menu .logo { padding: 5px 0; text-align: center; }
#main-menu .close { text-align: center; }

#breadcrumb { background: #f3fafe; padding: 10px 15px; }
#breadcrumb ul { margin: 0; padding: 0; list-style: none; }
#breadcrumb ul li { display: inline-block; }
#breadcrumb li a { color: #a7a7a7; font-size: 14px; }
main h1 { text-align: center; display: block; margin-bottom: 20px; font-weight: 600; }
.paging { text-align: right; padding: 15px; }
.paging a { display: inline-block; padding: 5px 10px; border: 1px solid #dbdbdb; font-size: 16px; }
.paging a.active { color: #fff; background: #20abe2; }

.app-download { margin: 15px auto; list-style: none; }
.app-download .app-download-item { float: left; width: 48%; margin: 15px 1%; }

.home-content { background: #F6F6F6; padding: 45px 0; }
.home-content .home-content-detail { box-shadow: 0 2px 6px 0 rgba(0,0,0,.09); background: #FFF; padding: 20px 20px 40px 20px; }

article .btn-detail { font-size: 13px; color: #515151; font-weight: 400; display: inline-block; border: 1px solid #8a8a8a; border-radius: 8px; padding: 5px 20px; }
aside { margin: 30px 0; }
.home-aside h1 { margin-bottom: 15px; }
.related-article { margin: 15px 0; }
.related-article article { width: 400px; }
article .description time { color: #909090; font-size: 12px; padding: 5px 0; }
article .description h1 { text-align: left; font-size: 16px; margin-bottom: 5px; }
article .description p { color: #a9a9a9; font-size: 14px; white-space: normal; height: 56px; }

main#articles { margin: 30px 0; }
main#articles article { float: left; width: 48%; margin-right: 2%; margin-bottom: 30px; }

#article { margin: 30px 0; }
#article h1 { text-align: center; color: #626262; font-size: 28px; margin-bottom: 15px; }

footer .footer-links { background: #efefef; padding: 30px 15px 15px 30px; }
footer .footer-links .footer-links-list { float: left; width: 46%; margin-right: 4%; }
footer .footer-links h2 { font-size: 18px; margin-bottom: 10px; }
footer .footer-links ul { padding-left: 20px; }
footer .footer-links ul li { padding: 5px; }
footer .copyright { color: #FFF; background: #A1A1A1; padding: 10px 15px; }
footer .copyright p { margin: 0; }
footer .copyright a { color: #FFF; }

@media only screen and (max-width: 420px) {
    main#articles article { width: 100%; float: none; }
    footer .footer-links .footer-links-list { width: 100%; float: none; }
}
