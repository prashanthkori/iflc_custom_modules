(function($) {
  $.fn.trackPixelEvent = function(nid) {
    fbq('trackCustom', 'SignUp', { nid: nid });
  };
})(jQuery);