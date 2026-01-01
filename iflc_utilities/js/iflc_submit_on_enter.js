/**
 * Drupal AJAX forms are submitted by the mousedown event instead of the click
 * event to make these forms work with form fields like autocomplete. The
 * downside is that forms are not submitted on an enter keypress. See
 * drupal.org/node/634616, drupal.org/node/216059 and drupal.org/node/1403614
 * for more information.
 *
 * This jQuery v1.7+ solution uses .on() to bind the keypress event to *all*
 * input fields that are in the DOM right now or inserted later and as long as
 * they do not have the following CSS classes:
 *  - .prevent-submit-on-enter
 *  - .form-autocomplete
 *
 * When the enter key is pressed on one of these fields, this script searches
 * for a submit button with the .submit-on-enter class to trigger the mousedown
 * event on, otherwise the first submit button is used.
 *
 * Based on drupal.org/node/1403614#comment-8718725.
 */

(function (Drupal, $, once) {
    Drupal.behaviors.iflcSubmitOnEnter = {
      attach: function (context, settings) {
        once('iflcSubmitOnEnter', $(settings.iflc?.submitOnEnterFormID, context)).forEach((formElement) => {
          $(formElement).on('keypress', 'input:not(.prevent-submit-on-enter, .form-autocomplete), button:not(.prevent-submit-on-enter, .form-autocomplete)', function (e) {
             // If keypress enter.
            if (e.keyCode === 13) {
                //Get form a jQuery object.
              var $form = $(this.form);
  
              //If form has a button with the submit-on-enter class.
              var $submitButton = $form.find('.submit-on-enter:first');
              if (!$submitButton.length) {
                $submitButton = $form.find('[type="submit"]:first');
              }
  
              //Trigger mousedown event on the firt submit button in the form.
              $submitButton.trigger('mousedown');
            }
          });
        });
      }
    };
  })(Drupal, jQuery, once);
  