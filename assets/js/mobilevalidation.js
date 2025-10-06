jQuery(function ($) {
  jQuery.validator.addMethod(
    "country",
    function (value, element) {
      return this.optional(element) || /^[^+]/.test(value);
    },
    "Enter Number Without Country Code"
  );
  jQuery.validator.addMethod(
    "number",
    function (value, element) {
      return this.optional(element) || value.match(/^[1-9][0-9]*$/);
    },
    "Please enter the number without beginning with '0'"
  );

  jQuery.validator.addMethod(
    "mobile",
    function (value, element) {
      return this.optional(element) || $(element).intlTelInput("isValidNumber");
    },
    "Please enter a valid mobile number"
  );

  jQuery.validator.addMethod(
    "alphabets",
    function (value, element) {
      return this.optional(element) || /^[a-zA-Z ]*$/.test(value);
    },
    "Please enter Alphabets only"
  );

  jQuery.validator.addMethod(
    "email",
    function (value, element) {
      return (
        this.optional(element) ||
        /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/.test(
          value
        )
      );
    },
    "Please enter a valid email address."
  );

  jQuery.validator.addMethod(
    "valueNotEquals",
    function (value, element, arg) {
      return arg !== value;
    },
    "Value must not equal arg."
  );

  jQuery.validator.addMethod(
    "checkJunk",
    function (value, element) {
      return (
        this.optional(element) ||
        value.match(/^[A-Za-z][a-z\s]*( [A-Z][a-z]*)?$/)
      );
    },
    "Enter the name without uppercase character in between"
  );

  if ($("#reg-form").length > 0) {
    $("#reg-form").validate({
      rules: {
        fname: {
          required: true,
          maxlength: 100,
          checkJunk: true,
        },
        mobile: {
          required: true,
          minlength: 7,
          maxlength: 14,
        },
        email: {
          required: true,
          email: true,
        },
      },
      messages: {
        fname: {
          required: "Enter Your Name",
        },
        mobile: {
          required: "Enter Your Number",
        },
        email: {
          required: "Enter Your Email",
        },
      },
    });
  }

  if ($("#contact-form").length > 0) {
    $("#contact-form").validate({
      rules: {
        fname: {
          required: true,
          maxlength: 100,
          checkJunk: true,
        },
        mobile: {
          required: true,
          minlength: 7,
          maxlength: 14,
        },
        email: {
          required: true,
          email: true,
        },
      },
      messages: {
        fname: {
          required: "Enter Your Name",
        },
        mobile: {
          required: "Enter Your Number",
        },
        email: {
          required: "Enter Your Email",
        },
      },
    });
  }
  if ($("#enq-form").length > 0) {
    $("#enq-form").validate({
      rules: {
        fname: {
          required: true,
          maxlength: 100,
          checkJunk: true,
        },
        mobile: {
          required: true,
          minlength: 7,
          maxlength: 14,
        },
        email: {
          required: true,
          email: true,
        },
      },
      messages: {
        fname: {
          required: "Enter Your Name",
        },
        mobile: {
          required: "Enter Your Number",
        },
        email: {
          required: "Enter Your Email",
        },
      },
    });
  }
  if ($("#floor-form").length > 0) {
    $("#floor-form").validate({
      rules: {
        fname: {
          required: true,
          maxlength: 100,
          checkJunk: true,
        },
        mobile: {
          required: true,
          minlength: 7,
          maxlength: 14,
        },
        email: {
          required: true,
        },
      },
    });
  }

  if ($("#brochure-form").length > 0) {
    $("#brochure-form").validate({
      rules: {
        fname: {
          required: true,
          maxlength: 100,
          checkJunk: true,
        },
        mobile: {
          required: true,
          minlength: 7,
          maxlength: 14,
        },
        email: {
          required: true,
        },
      },
    });
  }

  if ($("#price-form").length > 0) {
    $("#price-form").validate({
      rules: {
        fname: {
          required: true,
          maxlength: 100,
          checkJunk: true,
        },
        mobile: {
          required: true,
          minlength: 7,
          maxlength: 14,
        },
         email: {
          required: true,
        },
      },
    });
  }
});
