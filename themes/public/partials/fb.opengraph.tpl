{% if OPEN_GRAPH is not empty %}
<meta property="og:url" content="{{ OPEN_GRAPH.URL }}" />
<meta property="og:type" content="{{ OPEN_GRAPH.type }}" />
<meta property="og:title" content="{{ OPEN_GRAPH.title }}" />
<meta property="og:description" content="{{ OPEN_GRAPH.description }}" />
<meta property="og:image" content="{{ ROOT_URL }}{{ OPEN_GRAPH.image|trim('./') }}" />
<meta property="fb:app_id" content="{{ OPEN_GRAPH.appId }}" />
{% endif %}
