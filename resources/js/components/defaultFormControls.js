import $ from "jquery";

const defaultFormControls = () => {
    const inputGroup = $(".js-input-group");

    if (!inputGroup.length) return;

    inputGroup.each(function () {
        const $this = $(this);

        $this.find("input").on("change input", function () {
            if (!$this.hasClass("has-error")) return;

            $this
                .removeClass("has-error")
                .find(".helper-text:first-of-type")
                .hide();
        });
    });
};

export default defaultFormControls;
