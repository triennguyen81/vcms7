<div class="partner">
    <section class="container">
        <div class="list-partner">
            <ul id="scroller">
                {% for Partner in listPartner %}
                    <li>
                        <a target="_blank" href="{{Partner.getData('url')}}"><img src="{{ Partner.getImageUrl }}" alt=""></a>
                    </li>
                {% endfor %}

            </ul>
        </div>
    </section>
</div>