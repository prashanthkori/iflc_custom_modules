/**
 * @file
 * Handles AJAX fetching of views, including filter submission and response.
 */
(function (Drupal, $, once) {
    Drupal.AjaxCommands.prototype.iflcScroll = function (ajax, response, status) {
      var offset;
      var selector;
      if (Array.isArray(response.selector)) {
        selector = $(response.selector[0]);
        var arrayLength = response.selector.length;
        for (var i = 1; i < arrayLength; i++) {
          selector = selector.parent(response.selector[i]);
        }
      } else {
        // Scroll to the top of the view. This will allow users
      // to browse newly loaded content after e.g. clicking a pager
      // link.
        selector = $(response.selector);
      }
  
      offset = selector.offset();
  
    // We can't guarantee that the scrollable object should be
    // the body, as the view could be embedded in something
    // more complex such as a modal popup. Recurse up the DOM
    // and scroll the first element that has a non-zero top.
      var scrollTarget = selector;
      while (scrollTarget.scrollTop() === 0 && scrollTarget.parent()) {
        scrollTarget = scrollTarget.parent();
      }
  
      if (!scrollTarget.scrollTop()) {
        scrollTarget = $('body, html');
      }
  
      scrollTarget.animate({ scrollTop: offset.top - 10 }, 500);
    };
  })(Drupal, jQuery, once);
  