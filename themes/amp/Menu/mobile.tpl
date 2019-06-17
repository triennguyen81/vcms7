<amp-sidebar id="main-menu" layout="nodisplay" side="left" on="sidebarClose:AMP.setState({mainMenuOpen: false})">
    <div class="social">
        <a href="{{ SETTING.S('social_facebook', '') }}"><i class="fa fa-facebook"></i></a>
        <a href="{{ SETTING.S('social_twitter', '') }}"><i class="fa fa-twitter"></i></a>
        <a href="{{ SETTING.S('social_youtube', '') }}"><i class="fa fa-youtube"></i></a>
        <a href="{{ SETTING.S('social_pinterest', 'https://www.pinterest.com/tinthitruong68/') }}"><i class="fa fa-pinterest"></i></a>
        <a href="{{ SETTING.S('social_linkedin', 'https://www.linkedin.com/company/tin-thi-truong/') }}"><i class="fa fa-linkedin"></i></a>
        <a href="{{ SETTING.S('social_reddit', 'https://www.reddit.com/user/tinthitruong') }}"><i class="fa fa-reddit"></i></a>
        <a href="{{ SETTING.S('social_medium', 'https://medium.com/@thitruong.today') }}"><i class="fa fa-medium"></i></a>
    </div>
    {{ MENU.render('main') }}
    <div class="close">
        <button class="btn-close ampstart-btn caps m2" on="tap:main-menu.close"><i class="fa fa-close"></i></button>
    </div>
</amp-sidebar>
