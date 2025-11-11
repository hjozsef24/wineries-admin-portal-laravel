import $ from "jquery";

const languagesModal = () => {
    const html = $("html");
    const modal = $(".js-languages-list-modal");
    const openModalButton = $(".js-open-languages-list-modal");
    const closeModalButton = modal.find(".js-close-modal");
    const otherLanguageInput = $(".js-other-language-input");

    openModalButton.on("click", function (e) {
        e.preventDefault();
        html.addClass("has-blur");
        modal.addClass("is-active");
    });

    closeModalButton.on("click", function (e) {
        e.preventDefault();

        html.removeClass("has-blur");
        modal.removeClass("is-active");
    });

    modal.on("change", 'input[type="checkbox"]', function () {
        if ($(this).val() === "other") {
            if ($(this).is(":checked")) {
                otherLanguageInput.removeClass("disabled");
            } else {
                otherLanguageInput.addClass("disabled").val("");
            }
        }
    });
};

languagesModal();
