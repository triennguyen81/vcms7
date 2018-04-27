<footer class="container">
    <div class="footer-links">
        <div class="footer-links-list">
            <h2>Game bắn cá đổi thẻ cào</h2>
            {{ MENU.render('footer','Menu/footer') }}
        </div>
        <div class="footer-links-list">
            <h2>Game bắn cá siêu thị</h2>
            {{ MENU.render('footer2','Menu/footer') }}
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="copyright">
        <p>Copyright © {{ now|date('Y') }} <a href="{{ ROOT_URL }}" title="Trang chủ Game Bắn Cá Đổi Thưởng, Bắn Cá Siêu Thị">Bắn cá đổi thưởng</a></p>
    </div>
</footer><!-- #footer -->
