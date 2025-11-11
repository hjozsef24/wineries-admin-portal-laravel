import $ from "jquery";

const passwordInputControls = () => {
    const passwordInput = $(".js-password-input");
    const showPasswordButton = $(".js-show-password");
    const hidePasswordButton = $(".js-hide-password");

    const rules = [
        { regex: /.{8,}/, wrapper: $(".js-minimum-length") },
        { regex: /[a-z]/, wrapper: $(".js-has-lowercase") },
        { regex: /[A-Z]/, wrapper: $(".js-has-uppercase") },
        { regex: /[0-9]/, wrapper: $(".js-has-number") },
    ];

    passwordInput.on("input", function () {
        const value = $(this).val();

        rules.forEach((rule) => {
            if (rule.regex.test(value)) {
                rule.wrapper.removeClass("missing").addClass("checked");
            }
        });
    });

    passwordInput.on("blur", function () {
        const value = $(this).val();

        rules.forEach((rule) => {
            if (!rule.regex.test(value)) {
                rule.wrapper.removeClass("checked").addClass("missing");
            }
        });
    });

    showPasswordButton.on("click", function () {
        const $this = $(this);
        const input = $this.siblings("input");

        input.attr("type", "text");
        $this.addClass("d-none");
        $this.next().removeClass("d-none");
    });

    hidePasswordButton.on("click", function () {
        const $this = $(this);
        const input = $(this).siblings("input");

        input.attr("type", "password");
        $this.addClass("d-none");
        $this.prev().removeClass("d-none");
    });
};

passwordInputControls();
