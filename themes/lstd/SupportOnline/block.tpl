<script type="text/javascript" src="http://www.skypeassets.com/i/scom/js/skype-uri.js"></script>
<div class="support-online">
    <h3>HỖ TRỢ TRỰC TUYẾN</h3>
    <div class="support-content">
    {% for dep in listSupportonline %}
        <h4>{{ dep.getTitle }}</h4>
        {% if dep.hasItem %}
            {% for item in dep.getItems %}
            {% if item.hasSkype %}
            <div class="supporter-skype" id="SkypeButton_Call_{{ item.getSkype }}_{{ item.getId }}0">
            <script type="text/javascript">
                Skype.ui({
                  "name": "dropdown",
                  "element": "SkypeButton_Call_{{ item.getSkype }}_{{ item.getId }}0",
                  "participants": ["{{ item.getSkype }}"],
                  "imageSize": 24
                });
            </script>
			</div>
            {% endif %}
            {% if item.hasYahoo %}
            <p class="supporter-yahoo">
                <a title="{% lang noedit supportonline_yahoo = "Gửi tin nhắn thông qua Yahoo" %}" href="ymsgr:sendim?{{ item.getYahoo }}">
                    <img src="http://opi.yahoo.com/online?u={{ item.getYahoo }}&m=g&t=1" alt="{% lang noedit supportonline_yahoo = "Gửi tin nhắn thông qua Yahoo" %}" />
                </a>
            </p>
            {% endif %}
            <span class="mobile">{{ item.getMobile }}</span>
            {% endfor %}
        {% endif %}
    {% endfor %}
    </div>
</div>
