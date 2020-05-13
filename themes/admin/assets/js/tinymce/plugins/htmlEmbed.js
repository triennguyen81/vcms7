tinymce.PluginManager.add('htmlEmbed', function(editor, url) {
    // Add a button that opens a window
    editor.addButton('htmlEmbed', {
      text: 'HTML',
      icon: false,
      onclick: function() {
        // Open window
        editor.windowManager.open({
          title: 'Embed HTML',
          width: 320,
          height: 250,
          body: [
            { type: 'textbox', name: 'html', multiline: true, minHeight: 200 }
          ],
          onsubmit: function(e) {
            // Insert content when the window form is submitted
            editor.insertContent(e.data.html);
          }
        });
      }
    });
  
    // Adds a menu item to the tools menu
    editor.addMenuItem('htmlEmbed', {
      text: 'Embed HTML',
      context: 'tools',
      onclick: function() {
        // Open window
        editor.windowManager.open({
          title: 'Embed HTML',
          width: 320,
          height: 250,
          body: [
            { type: 'textbox', name: 'html', multiline: true, minHeight: 200 }
          ],
          onsubmit: function(e) {
            // Insert content when the window form is submitted
            editor.insertContent(e.data.html);
          }
        });
      }
    });
  
    return {
      getMetadata: function () {
        return  {
          name: "Example plugin",
          url: "http://htmlEmbedplugindocsurl.com"
        };
      }
    };
  });