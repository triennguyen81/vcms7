{% for item in menuitems %}
<div class="item"><!--item-->
                <div class="clip-wrap">
                    <div class="clip-each border-style-thin bg">
                    </div>
                    <div class="clip-each border-style-thin bgorange">
                    </div>
                    <div class="clip-each img">
                        <img src="http://www.vinarem.com/public/uploads/vscms/shop/category/3/image/pro-1.jpg">
                    </div>
                    <a href="{{ BASE_URL }}{{ item.getPath }}">
                        <img class="add" src="http://vstatic.net/vinarem/img/add.png">
                    </a>
                </div>
                <svg class="clip-svg">
                    <defs>
                        <clipPath id="octagon-clip" clipPathUnits="objectBoundingBox">
                            <polygon points="0.15 0.15, 0.5 0, 0.85 0.15, 1 0.5, 0.85 0.85, 0.5 1, 0.15 0.85, 0 0.5"></polygon>
                        </clipPath>
                    </defs>
                </svg>
                <h3 class="itemintro">
                    <a class="aitem" href="{{ BASE_URL }}{{ item.getPath }}">{{ item.getTitle }}</a>
                </h3>
</div><!--end item-->
{% endfor %}