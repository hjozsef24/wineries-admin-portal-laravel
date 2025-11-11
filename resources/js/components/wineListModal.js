import $ from "jquery";

const wineListModal = () => {
    const html = $("html");
    const modal = $(".js-wines-list-modal");
    const openModalButton = $(".js-open-wines-list-modal");
    const closeModalButton = modal.find(".js-close-modal");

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
};

wineListModal();
