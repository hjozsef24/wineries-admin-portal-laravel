import $ from "jquery";

const customAccordion = () => {
    const accordion = $(".js-accordion-toggle");
    const accordionHeader = $(".js-accordion-header");

    accordionHeader.on("click", function () {
        const currentAccordion = $(this).parent();

        currentAccordion.toggleClass("is-active");

        accordion.not(currentAccordion).removeClass("is-active");
    });
};

customAccordion();
